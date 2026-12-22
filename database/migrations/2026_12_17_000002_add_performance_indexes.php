<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $indexes = [
            ['blogs', 'published_at', 'idx_blogs_published_at'],
            ['reviews', 'is_approved', 'idx_reviews_approved'],
            ['branches', 'is_active', 'idx_branches_active'],
            ['catering_inquiries', 'status', 'idx_catering_status'],
            ['contact_messages', 'is_read', 'idx_messages_read'],
        ];

        foreach ($indexes as [$tableName, $column, $indexName]) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, $column) && !Schema::hasIndex($tableName, $indexName)) {
                Schema::table($tableName, function (Blueprint $table) use ($column, $indexName) {
                    $table->index($column, $indexName);
                });
            }
        }
    }

    public function down(): void
    {
        // Non-destructive
    }
};
