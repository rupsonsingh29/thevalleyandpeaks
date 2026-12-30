<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
        ALTER TABLE articles
        MODIFY status ENUM('draft', 'published', 'scheduled')
        NOT NULL DEFAULT 'draft'
    ");
    }

    public function down(): void
    {
        DB::statement("
        ALTER TABLE articles
        MODIFY status ENUM('draft', 'published')
        NOT NULL DEFAULT 'draft'
    ");
    }
};
