<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('instagram_posts', function (Blueprint $table) {
            // Change thumbnail_url to text to allow long URLs without query parameters truncation
            $table->longText('thumbnail_url')->nullable()->change();
            
            // Add description field to store full caption text
            $table->text('description')->nullable()->after('caption');
        });
    }

    public function down(): void
    {
        Schema::table('instagram_posts', function (Blueprint $table) {
            // Revert thumbnail_url to string
            $table->string('thumbnail_url')->nullable()->change();
            
            // Drop description field
            $table->dropColumn('description');
        });
    }
};
