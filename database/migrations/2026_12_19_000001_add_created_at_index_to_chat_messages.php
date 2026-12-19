<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('chat_messages') && Schema::hasColumn('chat_messages', 'created_at')) {
            Schema::table('chat_messages', function (Blueprint $table): void {
                $table->index('created_at');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('chat_messages') && Schema::hasColumn('chat_messages', 'created_at')) {
            Schema::table('chat_messages', function (Blueprint $table): void {
                $table->dropIndex('chat_messages_created_at_index');
            });
        }
    }
};
