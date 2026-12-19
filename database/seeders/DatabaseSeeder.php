<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Member;
use App\Models\Notice;
use App\Models\Page;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;

/**
 * Seeds public starter content and creates an administrator only from explicit bootstrap credentials.
 * Run:  php artisan migrate --seed
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(file_get_contents(__DIR__.'/data/seed.json'), true, flags: JSON_THROW_ON_ERROR);

        $admin = config('college.admin_bootstrap', []);
        $adminEmail = $admin['email'] ?? null;
        $adminPassword = $admin['password'] ?? null;

        if (filled($adminEmail) || filled($adminPassword)) {
            if (! filter_var($adminEmail, FILTER_VALIDATE_EMAIL) || ! is_string($adminPassword) || mb_strlen($adminPassword) < 16) {
                throw new InvalidArgumentException('Set COLLEGE_ADMIN_EMAIL and a unique COLLEGE_ADMIN_PASSWORD of at least 16 characters before seeding an administrator.');
            }

            User::firstOrCreate(
                ['email' => $adminEmail],
                [
                    'name' => filled($admin['name'] ?? null) ? $admin['name'] : 'College Administrator',
                    'role' => 'admin',
                    'password' => Hash::make($adminPassword),
                ],
            );
        }

        foreach ($data['pages'] as $page) {
            Page::firstOrCreate(['slug' => $page['slug']], $page);
        }

        if (Member::count() === 0) {
            foreach ($data['members'] as $m) {
                Member::create($m);
            }
        }

        if (Notice::count() === 0) {
            foreach ($data['notices'] as $n) {
                Notice::create($n);
            }
        }

        foreach ($data['academic_years'] as $name) {
            AcademicYear::firstOrCreate(['name' => $name]);
        }
    }
}
