<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('role', ['admin', 'editor', 'writer'])->default('writer');
            $table->string('avatar')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('color_code', 7)->default('#0055A5'); // Format Hex Warna
            $table->timestamps();
        });

        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('content');
            $table->string('thumbnail')->nullable();
            $table->enum('status', ['draft', 'pending', 'revision_needed', 'published'])->default('draft');
            $table->text('revision_note')->nullable(); // Catatan revisi dari Editor jika ditolak
            $table->boolean('is_headline')->default(false);
            $table->boolean('is_breaking')->default(false);
            $table->unsignedBigInteger('views_count')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            // Indexing untuk mempercepat query Headline, Breaking News, dan Terpopuler
            $table->index(['status', 'published_at']);
            $table->index(['is_headline', 'is_breaking']);
            $table->index('views_count');
        });

        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        Schema::create('article_tag', function (Blueprint $table) {
            $table->foreignId('article_id')->constrained('articles')->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained('tags')->cascadeOnDelete();

            $table->primary(['article_id', 'tag_id']);
        });

        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('article_id')->constrained('articles')->cascadeOnDelete();
            $table->string('author_name');
            $table->text('content');
            $table->boolean('is_approved')->default(false);
            $table->timestamps();

            $table->index(['article_id', 'is_approved']);
        });

        Schema::create('navigation_menus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('navigation_menus')->cascadeOnDelete();
            $table->string('label'); // Contoh: "SIMS SMANSA", "PPDB", "Akademik"
            $table->string('url')->nullable();   // Contoh: "https://sims.sman1pare.sch.id" atau "/kategori/prestasi"
            $table->boolean('open_in_new_tab')->default(false);
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('academic_calendars', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Contoh: "Penilaian Sumatif Akhir Semester (PSAS)"
            $table->text('description')->nullable();
            $table->date('start_date');
            $table->date('end_date')->nullable(); // Kosongkan jika hanya 1 hari
            $table->string('academic_year', 20)->default('2026/2027'); // Contoh: "2026/2027"
            $table->enum('semester', ['Ganjil', 'Genap'])->default('Ganjil');
            $table->enum('category', ['ujian', 'libur', 'kegiatan', 'ppdb', 'rapor'])->default('kegiatan');
            $table->string('color_code', 7)->default('#0055A5');
            $table->boolean('is_highlight')->default(false); // Tampil di widget beranda
            $table->timestamps();

            $table->index(['academic_year', 'semester', 'start_date']);
        });

        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('title'); // Nama folder/album, misal: "Class Meeting Semester Ganjil 2026"
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('cover_image')->nullable(); // Foto sampul folder
            $table->date('event_date')->nullable(); // Tanggal pelaksanaan kegiatan
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['is_published', 'event_date']);
        });

        Schema::create('gallery_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gallery_id')->constrained('galleries')->cascadeOnDelete();
            $table->string('image_path'); // Lokasi penyimpanan file gambar (WebP/JPG)
            $table->string('caption')->nullable(); // Keterangan masing-masing foto
            $table->unsignedInteger('sort_order')->default(0); // Untuk mengatur urutan foto
            $table->timestamps();

            $table->index(['gallery_id', 'sort_order']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('articles');
        Schema::dropIfExists('tags');
        Schema::dropIfExists('article_tag');
        Schema::dropIfExists('comments');
        Schema::dropIfExists('navigation_menus');
        Schema::dropIfExists('academic_calendars');
        Schema::dropIfExists('galleries');
        Schema::dropIfExists('gallery_photos');
    }
};
