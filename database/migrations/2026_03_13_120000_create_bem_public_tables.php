<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bem_settings', function (Blueprint $table) {
            $table->id();
            $table->string('nama_bem');
            $table->string('universitas')->nullable();
            $table->string('fakultas')->nullable();
            $table->string('periode')->nullable();
            $table->text('visi')->nullable();
            $table->text('misi')->nullable();
            $table->string('logo')->nullable();
            $table->string('foto_presma')->nullable();
            $table->string('nama_presma')->nullable();
            $table->string('nim_presma')->nullable();
            $table->string('foto_wapresma')->nullable();
            $table->string('nama_wapresma')->nullable();
            $table->string('nim_wapresma')->nullable();
            $table->string('link_youtube_profile')->nullable();
            $table->string('instagram_username')->nullable();
            $table->string('warna_primer', 20)->default('#0f766e');
            $table->string('warna_sekunder', 20)->default('#f59e0b');
            $table->timestamps();
        });

        Schema::create('nilai_utama', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->string('icon', 255)->nullable();
            $table->unsignedInteger('urutan')->default(0)->index();
            $table->timestamps();
        });

        Schema::create('program_kerja', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('deskripsi_singkat', 500)->nullable();
            $table->longText('konten')->nullable();
            $table->string('gambar')->nullable();
            $table->string('departemen')->nullable()->index();
            $table->enum('status', ['aktif', 'selesai', 'rencana'])->default('rencana')->index();
            $table->unsignedInteger('urutan')->default(0)->index();
            $table->timestamps();
        });

        Schema::create('anggota', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nim')->nullable();
            $table->string('jabatan');
            $table->string('departemen')->nullable()->index();
            $table->string('foto')->nullable();
            $table->unsignedInteger('urutan')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('layanan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_layanan');
            $table->text('deskripsi')->nullable();
            $table->string('icon')->nullable();
            $table->string('link_form')->nullable();
            $table->unsignedInteger('urutan')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('artikel', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('ringkasan', 600)->nullable();
            $table->longText('konten')->nullable();
            $table->string('gambar_cover')->nullable();
            $table->string('penulis')->nullable();
            $table->enum('kategori', ['artikel', 'berita', 'pengumuman'])->default('artikel')->index();
            $table->boolean('is_published')->default(false)->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('galeri', function (Blueprint $table) {
            $table->id();
            $table->string('judul_kegiatan');
            $table->string('foto');
            $table->text('keterangan')->nullable();
            $table->date('tanggal_kegiatan')->nullable()->index();
            $table->unsignedInteger('urutan')->default(0)->index();
            $table->timestamps();
        });

        Schema::create('instagram_posts', function (Blueprint $table) {
            $table->id();
            $table->string('link_post');
            $table->string('thumbnail_url')->nullable();
            $table->string('caption', 700)->nullable();
            $table->string('author_name')->nullable();
            $table->text('oembed_html')->nullable();
            $table->unsignedInteger('urutan')->default(0)->index();
            $table->timestamp('last_fetched_at')->nullable();
            $table->timestamps();
        });

        Schema::create('kalender_kegiatan', function (Blueprint $table) {
            $table->id();
            $table->string('judul_event');
            $table->text('deskripsi')->nullable();
            $table->date('tanggal_mulai')->index();
            $table->date('tanggal_selesai')->nullable()->index();
            $table->string('warna', 20)->default('#0f766e');
            $table->enum('tipe', ['proker', 'hari_libur', 'pengumuman', 'internal'])->default('proker')->index();
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kalender_kegiatan');
        Schema::dropIfExists('instagram_posts');
        Schema::dropIfExists('galeri');
        Schema::dropIfExists('artikel');
        Schema::dropIfExists('layanan');
        Schema::dropIfExists('anggota');
        Schema::dropIfExists('program_kerja');
        Schema::dropIfExists('nilai_utama');
        Schema::dropIfExists('bem_settings');
    }
};
