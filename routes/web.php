<?php

use App\Http\Controllers\Admin\AdminAcademicCalendarController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminGalleryController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CommentController;
use App\Http\Controllers\Admin\NavigationMenuController;
use App\Http\Controllers\Admin\SystemSettingController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Editor\EditorArticleController;
use App\Http\Controllers\Editor\EditorCommentController;
use App\Http\Controllers\Editor\EditorDashboardController;
use App\Http\Controllers\HomePage\AcademicCalendarController;
use App\Http\Controllers\HomePage\GalleryController;
use App\Http\Controllers\HomePage\HomePageController;
use App\Http\Controllers\HomePage\LayananController;
use App\Http\Controllers\Writer\WriterArticleController;
use App\Http\Controllers\Writer\WriterDashboardController;
use Illuminate\Support\Facades\Route;

// Beranda & Warta Publikasi
Route::get('/', [HomePageController::class, 'home'])->name('home');
Route::get('/berita-artikel/{slug}', [HomePageController::class, 'detailBerita'])->name('berita.show');
Route::post('/berita/{slug}/komentar', [HomePageController::class, 'storeComment'])->name('berita.comment.store');
Route::get('/kalender-akademik', [AcademicCalendarController::class, 'index'])->name('kalender.index');
Route::get('/kalender-akademik/grid', [AcademicCalendarController::class, 'grid'])->name('kalender.grid');

// Profil
Route::get('/profil', [HomePageController::class, 'profile'])->name('profil');
Route::get('/profil/visi-misi', [HomePageController::class, 'visiMisi'])->name('profil.visi-misi');
Route::get('/profil/logo-identitas', [HomePageController::class, 'logoIdentitas'])->name('profil.logo-identitas');
Route::get('/profil/peraturan-akademik', [HomePageController::class, 'peraturanAkademik'])->name('profil.peraturan-akademik');

Route::get('/galeri', [GalleryController::class, 'index'])->name('galleries.index');
Route::get('/galeri/{gallery:slug}', [GalleryController::class, 'show'])->name('galleries.show');

// layanan
Route::get('/layanan-sman-1-pare', [LayananController::class, 'index'])->name('layanan.index');
Route::post('/layanan-sman-1-pare/pengaduan', [LayananController::class, 'storeFeedback'])
    ->name('layanan.feedback.store');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes (Protected by auth middleware)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('/kalender', AdminAcademicCalendarController::class)->except(['show']);

    // Manajemen User
    Route::resource('users', AdminUserController::class)->except(['show']);

    // Profile
    Route::get('/profile', [AdminProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');

    // Manajemen Artikel
    Route::resource('articles', ArticleController::class);
    Route::post('/articles/upload-image', [ArticleController::class, 'uploadInlineImage'])->name('articles.upload-image');
    Route::post('/articles/upload-images', [ArticleController::class, 'uploadInlineImages'])->name('articles.upload-images');
    Route::post('/articles/link-preview', [ArticleController::class, 'fetchLinkPreview'])->name('articles.link-preview');

    // Manajemen Kategori & Tag
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'storeCategory'])->name('categories.store');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroyCategory'])->name('categories.destroy');

    Route::post('/tags', [CategoryController::class, 'storeTag'])->name('tags.store');
    Route::delete('/tags/{tag}', [CategoryController::class, 'destroyTag'])->name('tags.destroy');

    // comment
    Route::get('/comments', [CommentController::class, 'index'])->name('comments.index');
    Route::put('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    // Pengaturan & Pemeliharaan Sistem
    Route::get('/settings', [SystemSettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SystemSettingController::class, 'update'])->name('settings.update');
    Route::post('/settings/backup', [SystemSettingController::class, 'backupDatabase'])->name('settings.backup');

    // Manajemen Menu Navigasi
    Route::get('/menus', [NavigationMenuController::class, 'index'])->name('menus.index');
    Route::post('/menus', [NavigationMenuController::class, 'store'])->name('menus.store');
    Route::put('/menus/{menu}', [NavigationMenuController::class, 'update'])->name('menus.update');
    Route::patch('/menus/{menu}/toggle', [NavigationMenuController::class, 'toggleStatus'])->name('menus.toggle');
    Route::delete('/menus/{menu}', [NavigationMenuController::class, 'destroy'])->name('menus.destroy');

    // Manajemen Galeri Foto
    Route::get('/galleries', [AdminGalleryController::class, 'index'])->name('galleries.index');
    Route::get('/galleries/create', [AdminGalleryController::class, 'create'])->name('galleries.create');
    Route::post('/galleries', [AdminGalleryController::class, 'store'])->name('galleries.store');
    Route::get('/galleries/{gallery}/edit', [AdminGalleryController::class, 'edit'])->name('galleries.edit');
    Route::put('/galleries/{gallery}', [AdminGalleryController::class, 'update'])->name('galleries.update');
    Route::delete('/galleries/{gallery}', [AdminGalleryController::class, 'destroy'])->name('galleries.destroy');
});

Route::prefix('writer')->name('writer.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [WriterDashboardController::class, 'index'])->name('dashboard');

    // Manajemen Artikel Milik Writer
    // Route::get('/articles', [WriterArticleController::class, 'index'])->name('articles.index');
    Route::get('/articles/create', [WriterArticleController::class, 'create'])->name('articles.create');
    Route::post('/articles', [WriterArticleController::class, 'store'])->name('articles.store');
    Route::get('/articles/{article}/edit', [WriterArticleController::class, 'edit'])->name('articles.edit');
    Route::put('/articles/{article}', [WriterArticleController::class, 'update'])->name('articles.update');
    Route::delete('/articles/{article}', [WriterArticleController::class, 'destroy'])->name('articles.destroy');

    Route::post('/articles/upload-image', [WriterArticleController::class, 'uploadInlineImage'])->name('articles.upload-image');
    Route::post('/articles/upload-images', [WriterArticleController::class, 'uploadInlineImages'])->name('articles.upload-images');
});

Route::prefix('editor')->name('editor.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [EditorDashboardController::class, 'index'])->name('dashboard');

    // Tinjau, Sunting, Approve, Revisi, dan Toggle Headline/Breaking
    Route::get('/articles/{article}/review', [EditorArticleController::class, 'review'])->name('articles.review');
    Route::put('/articles/{article}/review', [EditorArticleController::class, 'processReview'])->name('articles.process');
    Route::patch('/articles/{article}/flags', [EditorArticleController::class, 'toggleFlags'])->name('articles.flags');

    // Moderasi Komentar Pembaca
    Route::patch('/comments/{comment}/approve', [EditorCommentController::class, 'approve'])->name('comments.approve');
    Route::delete('/comments/{comment}', [EditorCommentController::class, 'destroy'])->name('comments.destroy');
});
