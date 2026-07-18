<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departemen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kementerian_id')->constrained('kementerian')->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->integer('max_members')->default(5);
            $table->timestamps();
        });

        // Add FK on users now that both kementerian and departemen exist
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('kementerian_id')->references('id')->on('kementerian')->nullOnDelete();
            $table->foreign('departemen_id')->references('id')->on('departemen')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['kementerian_id']);
            $table->dropForeign(['departemen_id']);
        });
        Schema::dropIfExists('departemen');
    }
};
