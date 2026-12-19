<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;


/**
 * Tiny generic CRUD base so each admin screen is only a few lines of configuration.
 * Child classes describe the model, the list columns, the form fields and validation rules.
 */
abstract class ResourceController extends Controller
{
    protected string $model;

    protected string $routeName;

    protected string $title;

    protected array $files = [];

    protected bool $canCreate = true;

    /** @return array<string,string|callable> label => attribute or closure(Model): string */
    abstract protected function columns(): array;

    /** @return array<int,array<string,mixed>> name,label,type,required,options,help */
    abstract protected function fields(): array;

    abstract protected function rules(?Model $record = null): array;

    protected function query()
    {
        $modelClass = $this->model;

        return $modelClass::query()->latest('id');
    }

    /** Extra view shown beside the form (e.g. AI helper). */
    protected function aside(): ?string
    {
        return null;
    }

    public function index()
    {
        return view('admin.resource.index', [
            'items' => $this->query()->paginate(25),
            'columns' => $this->columns(),
            'routeName' => $this->routeName,
            'title' => $this->title,
            'canCreate' => $this->canCreate,
        ]);
    }

    public function create()
    {
        return $this->form(new $this->model);
    }

    public function edit(string $id)
    {
        $modelClass = $this->model;

        $record = $modelClass::query()->findOrFail($id);

        return $this->form($record);
    }

    protected function form(Model $record)
    {
        return view('admin.resource.form', [
            'record' => $record,
            'fields' => $this->fields(),
            'routeName' => $this->routeName,
            'title' => $this->title,
            'aside' => $this->aside(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->payload($request, null);
        $modelClass = $this->model;
        try {
            $record = $modelClass::query()->create($data);
        } catch (\Throwable $exception) {
            $this->removeUploadedFiles($data);

            throw $exception;
        }
        $this->auditChange($request, 'created', $record);

        return redirect()->route("{$this->routeName}.index")->with('success', 'তথ্য সংরক্ষণ করা হয়েছে।');
    }

    public function update(Request $request, string $id)
    {
        $modelClass = $this->model;
        $record = $modelClass::findOrFail($id);
        $data = $this->payload($request, $record);

        $oldFiles = [];
        foreach (array_keys($this->files) as $field) {
            if (isset($data[$field]) && $record->{$field}) {
                $oldFiles[] = $record->{$field};
            }
        }
        try {
            $record->update($data);
        } catch (\Throwable $exception) {
            $this->removeUploadedFiles($data);

            throw $exception;
        }
        foreach ($oldFiles as $oldFile) {
            Storage::disk('public')->delete($oldFile);
        }
        $this->auditChange($request, 'updated', $record);

        return redirect()->route("{$this->routeName}.index")->with('success', 'তথ্য হালনাগাদ করা হয়েছে।');
    }

    public function destroy(string $id)
    {
        $modelClass = $this->model;

        $record = $modelClass::findOrFail($id);

        foreach (array_keys($this->files) as $field) {
            if ($record->{$field}) {
                Storage::disk('public')->delete($record->{$field});
            }
        }
        $record->delete();
        $this->auditChange(request(), 'deleted', $record);

        return back()->with('success', 'তথ্য মুছে ফেলা হয়েছে।');
    }

    private function auditChange(Request $request, string $action, Model $record): void
    {
        Log::channel('security')->info("admin.resource.{$action}", [
            'event' => "admin.resource.{$action}",
            'source_ip' => $request->ip(),
            'user_id' => $request->user()?->getAuthIdentifier(),
            'resource' => class_basename($record),
            'record_id' => $record->getKey(),
        ]);
    }

    /** Validate, then replace uploaded-file inputs by their stored path. */


    protected function payload(Request $request, ?Model $record): array
    {
        $data = $request->validate($this->rules($record));
        $storedFiles = [];

        try {
            foreach ($this->files as $field => $folder) {
                unset($data[$field]);

                $file = $request->file($field);

                if (! $file instanceof UploadedFile) {
                    continue;
                }

                // নতুন ফাইল নির্বাচন না করলে পুরোনো ফাইল থাকবে
                if ($file->getError() === UPLOAD_ERR_NO_FILE) {
                    continue;
                }

                if (! $file->isValid()) {
                    throw ValidationException::withMessages([
                        $field => 'ফাইল আপলোড ব্যর্থ হয়েছে: '.$file->getErrorMessage(),
                    ]);
                }

                $path = $this->storeUpload($file, "uploads/{$folder}");

                if (! $path) {
                    throw ValidationException::withMessages([
                        $field => 'ফাইল আপলোড করা সম্ভব হয়নি।',
                    ]);
                }

                $storedFiles[] = $path;
                $data[$field] = $path;
            }

            // গুরুত্বপূর্ণ: validated data ফেরত দিতে হবে
            return $this->beforeSave($data, $request, $record);

        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($storedFiles);

            throw $exception;
        }
    }



    /**
     * Save an uploaded file on the public disk.
     *
     * Storage::putFile() relies on UploadedFile::getRealPath(), which returns false on some
     * Windows/Laragon setups (temp dir given as a short or symlinked path). That produced
     * "ValueError: Path cannot be empty" and nothing was saved. getPathname() is always the
     * raw tmp_name PHP gave us, so we stream from it instead.
     */
    private function storeUpload(UploadedFile $file, string $directory): string|false
    {
        $source = $file->getRealPath() ?: $file->getPathname();

        if (! $source || ! is_file($source)) {
            return false;
        }

        $extension = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'bin');
        $path = trim($directory, '/').'/'.Str::random(40).'.'.$extension;

        $stream = fopen($source, 'rb');

        if ($stream === false) {
            return false;
        }

        try {
            $saved = Storage::disk('public')->put($path, $stream);
        } finally {
            if (is_resource($stream)) {
                fclose($stream);
            }
        }

        return $saved ? $path : false;
    }

    private function removeUploadedFiles(array $data): void
    {
        foreach (array_keys($this->files) as $field) {
            if (isset($data[$field]) && is_string($data[$field])) {
                Storage::disk('public')->delete($data[$field]);
            }
        }
    }

    protected function beforeSave(array $data, Request $request, ?Model $record): array
    {
        return $data;
    }
}
