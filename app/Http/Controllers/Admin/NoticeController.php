<?php

namespace App\Http\Controllers\Admin;

use App\Ai\Agents\NoticeWriter;
use App\Ai\AiConfig;
use App\Models\Notice;
use App\Support\Bn;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NoticeController extends ResourceController
{
protected string $model = Notice::class;

protected string $routeName = 'admin.notices';

protected string $title = 'নোটিশ';

protected array $files = [
'file_path' => 'notices',
];

    protected function query()
    {
        return Notice::query()
            ->orderByDesc('notice_date')
            ->orderByDesc('id');
    }

    protected function columns(): array
    {
        return [
            'তারিখ' => fn (Notice $n) => Bn::date($n->notice_date),

            'বিষয়' => 'title',

            'ফাইল' => fn (Notice $n) => $n->file_path
        ? strtoupper(pathinfo($n->file_path, PATHINFO_EXTENSION)) . ' আছে'
        : '—',
        ];
    }

    protected function fields(): array
    {
        return [
            [
                'name' => 'notice_date',
                'label' => 'তারিখ',
                'type' => 'date',
                'required' => true,
            ],

            [
                'name' => 'title',
                'label' => 'বিষয়',
                'type' => 'text',
                'required' => true,
            ],

            [
                'name' => 'body',
                'label' => 'বিস্তারিত (ঐচ্ছিক)',
                'type' => 'textarea',
            ],

            [
                'name' => 'file_path',
                'label' => 'নোটিশ ফাইল (ঐচ্ছিক)',
                'type' => 'file',
                'accept' => '.pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png',
                'help' => 'PDF, MS Word, Excel, JPG বা PNG; সর্বোচ্চ ১০ MB।',
            ],
        ];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'notice_date' => 'required|date',

            'title' => 'required|string|max:255',

            'body' => 'nullable|string|max:5000',

            'file_path' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:10240',
        ];
    }

    protected function aside(): ?string
    {
        return AiConfig::enabled()
            ? 'admin.partials.notice-ai'
            : null;
    }

    /**
     * AI: Rough notes -> formal bilingual notice.
     */
    public function generate(Request $request): JsonResponse
    {
        abort_unless(AiConfig::enabled(), 404);

        $data = $request->validate([
            'notes' => 'required|string|min:5|max:1000',
        ]);

        try {
            $response = (new NoticeWriter)->prompt(
                "Staff notes:\n" . $data['notes'],
                ...AiConfig::options()
            );

        } catch (\Throwable $e) {

            report($e);

            Log::channel('security')->warning(
                'ai.notice_generation.failed',
                [
                    'event' => 'ai.notice_generation.failed',
                    'source_ip' => $request->ip(),
                    'user_id' => $request->user()?->getAuthIdentifier(),
                ]
            );

            return response()->json([
                'error' => 'AI সেবা এই মুহূর্তে পাওয়া যাচ্ছে না। পরে আবার চেষ্টা করুন।',
            ], 503)->header(
                'Cache-Control',
                'private, no-store, max-age=0'
            );
        }

        return response()->json([
            'title_bn' => $response['title_bn'],
            'title_en' => $response['title_en'],
            'body_bn' => $response['body_bn'],
            'body_en' => $response['body_en'],
        ])->header(
            'Cache-Control',
            'private, no-store, max-age=0'
        );
    }
}
