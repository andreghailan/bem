<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nim', 50)->nullable()->unique()->after('email');
            $table->string('prodi', 120)->nullable()->after('nim');
            $table->string('angkatan', 20)->nullable()->after('prodi');
            $table->text('alamat')->nullable()->after('angkatan');
            $table->string('google_id')->nullable()->unique()->after('avatar');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['nim']);
            $table->dropUnique(['google_id']);
            $table->dropColumn(['nim', 'prodi', 'angkatan', 'alamat', 'google_id']);
        });
    }
};
