<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('registration_otps', function (Blueprint $table) {
            $table->unsignedTinyInteger('attempts_left')->default(5)->after('otp_code');
            $table->timestamp('last_sent_at')->nullable()->after('attempts_left');
        });

        DB::table('registration_otps')->update([
            'attempts_left' => 5,
            'last_sent_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::table('registration_otps', function (Blueprint $table) {
            $table->dropColumn(['attempts_left', 'last_sent_at']);
        });
    }
};
