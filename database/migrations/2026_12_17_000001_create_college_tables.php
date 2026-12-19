<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('editor')->after('password'); // admin | editor
        });

        // Information pages (about, admission, facilities, class routine PDF ...)
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('menu', 30)->nullable()->index();
            $table->string('title');
            $table->string('title_en')->nullable();
            $table->longText('body')->nullable();
            $table->boolean('is_file')->default(false);      // true = page shows an uploaded PDF
            $table->string('file_path')->nullable();
            $table->string('image_path')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        // Governing body, teachers, staff
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('category', 20)->index();          // committee | teacher | staff
            $table->string('name');
            $table->string('designation');
            $table->string('subject')->nullable();            // teaching subject / profession
            $table->string('qualification')->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 30)->nullable();
            $table->text('bio')->nullable();
            $table->string('photo_path')->nullable();
            $table->unsignedSmallInteger('rank')->default(100);
            $table->timestamps();
        });

        Schema::create('notices', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('body')->nullable();
            $table->date('notice_date')->index();
            $table->string('file_path')->nullable();
            $table->timestamps();
        });

        // Gallery photos; is_slide = shown in the home page carousel
        Schema::create('pictures', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('image_path');
            $table->boolean('is_slide')->default(false);
            $table->timestamps();
        });

        Schema::create('academic_years', function (Blueprint $table) {
            $table->id();
            $table->string('name', 20)->unique();
        });

        Schema::create('results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->unsignedTinyInteger('class_level');
            $table->unsignedTinyInteger('term');
            $table->string('file_path')->nullable();
            $table->timestamps();
            $table->unique(['academic_year_id', 'class_level', 'term']);
        });

        Schema::create('attendance_reports', function (Blueprint $table) {
            $table->id();
            $table->date('report_date')->unique();
            $table->string('file_path');
            $table->timestamps();
        });

        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('father_name')->nullable();
            $table->string('mother_name')->nullable();
            $table->string('gender', 10)->default('male');
            $table->string('religion', 30)->nullable();
            $table->date('dob')->nullable();
            $table->foreignId('academic_year_id')->nullable()->constrained('academic_years')->nullOnDelete();
            $table->unsignedTinyInteger('class_level')->default(11);
            $table->string('study_group', 20)->nullable();
            $table->decimal('gpa', 3, 2)->nullable();          // SSC GPA
            $table->string('village')->nullable();
            $table->string('post_office')->nullable();
            $table->string('upazila')->nullable();
            $table->string('district')->nullable();
            $table->string('mobile', 20)->nullable();
            $table->string('photo_path')->nullable();
            $table->string('status', 10)->default('current')->index(); // current | former
            $table->timestamps();
        });

        // Public chatbot history (one visitor session = one thread)
        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();
            $table->string('session_id', 64)->index();
            $table->string('role', 12);                       // user | assistant
            $table->text('content');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['chat_messages', 'students', 'attendance_reports', 'results', 'academic_years',
            'pictures', 'notices', 'members', 'pages'] as $t) {
            Schema::dropIfExists($t);
        }
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('role'));
    }
};
