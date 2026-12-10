<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProfileController;

// ─────────────────────────────────────────
// Idioma
// ─────────────────────────────────────────
// El idioma sale de la dirección: /en/... en inglés, todo lo demás en español (ver SetLocale).
// Los enlaces viejos del selector (/lang/en, /lang/es) llevan a la portada de cada idioma.
Route::get('/lang/{locale}', fn (string $locale) => redirect($locale === 'en' ? '/en' : '/', 301))->name('lang.switch');

// Versión en inglés, primera etapa. Cada nombre es "en." + el nombre de su par en español:
// así lroute() y las etiquetas hreflang del layout encuentran el par sin otra tabla.
Route::prefix('en')->name('en.')->group(function () {
    Route::get('/', fn () => view('en.home'))->name('home');
    Route::get('/doing-business-in-bolivia', fn () => view('doing-business'))->name('doing-business');
    Route::get('/advisory', fn () => view('services.advisory'))->name('services.advisory');
    Route::get('/international-support', fn () => view('international-support'))->name('international-support');
    Route::get('/company-formation-bolivia', fn () => view('services.constitucion-empresas'))->name('services.constitucion-empresas');
    Route::get('/freelancers-remote-workers-bolivia', fn () => view('services.global-professionals'))->name('services.global-professionals');
});

// ─────────────────────────────────────────
// Rutas públicas
// ─────────────────────────────────────────
Route::get('/', fn () => view('welcome'))->name('home');
// Versiones de prueba del inicio que ya no existen
Route::redirect('/inicio-v2', '/', 301);
Route::redirect('/inicio-v3', '/', 301);
Route::get('/servicios', fn () => view('services.index'))->name('services.index');
Route::get('/servicios/outsourcing-contable', fn () => view('services.outsourcing'))->name('services.outsourcing');
Route::get('/servicios/gestion-tributaria', fn () => view('services.gestion-tributaria'))->name('services.gestion-tributaria');
Route::get('/servicios/quickbooks-contabilidad', fn () => view('services.quickbooks'))->name('services.quickbooks');
Route::get('/servicios/auditoria', fn () => view('services.audit'))->name('services.audit');
Route::get('/servicios/reportes-power-bi', fn () => view('services.reportes-power-bi'))->name('services.reportes-power-bi');
Route::get('/servicios/sharepoint', fn () => view('services.sharepoint-documental'))->name('services.sharepoint-documental');
Route::get('/servicios/outsourcing-laboral', fn () => view('services.outsourcing-laboral'))->name('services.outsourcing-laboral');
Route::get('/servicios/consultoria-empresarial', fn () => view('services.consultoria'))->name('services.consultoria');
Route::get('/servicios/revaluo-activos-fijos', fn () => view('services.revaluo-activos'))->name('services.revaluo-activos');
Route::get('/servicios/constitucion-empresas', fn () => view('services.constitucion-empresas'))->name('services.constitucion-empresas');
Route::get('/servicios/consultorio', fn () => view('services.consultorio-otium'))->name('services.consultorio');
Route::get('/servicios/advisory', fn () => view('services.advisory'))->name('services.advisory');
Route::get('/servicios/global-professionals', fn () => view('services.global-professionals'))->name('services.global-professionals');
// Legacy redirects
Route::redirect('/servicios/sharepoint-documental', '/servicios/sharepoint', 301);
Route::redirect('/servicios/consultoria', '/servicios/consultoria-empresarial', 301);
Route::redirect('/servicios/revaluo-activos', '/servicios/revaluo-activos-fijos', 301);
Route::redirect('/servicios/operaciones-financieras', '/servicios/consultoria-empresarial', 301);
Route::redirect('/servicios/auditoria-integral', '/servicios/auditoria', 301);
Route::redirect('/servicios/transformacion-digital', '/servicios/reportes-power-bi', 301);
Route::get('/nosotros', fn () => view('about'))->name('about');
Route::get('/doing-business', fn () => view('doing-business'))->name('doing-business');
Route::get('/international', fn () => view('international'))->name('international');
Route::get('/international-support', fn () => view('international-support'))->name('international-support');

// Contacto: reunión sin costo (antes "diagnóstico gratuito")
Route::get('/agendar-reunion', fn () => view('contact'))->name('contact');
Route::redirect('/diagnostico-gratuito', '/agendar-reunion', 301);
// Máximo 5 envíos cada 10 minutos por IP (protección contra spam).
Route::post('/agendar-reunion', [ContactController::class, 'store'])
    ->middleware('throttle:5,10')
    ->name('contact.store');

// Blog público
// Sitemap: páginas fijas + servicios del catálogo + artículos publicados (se actualiza solo)
Route::get('/sitemap.xml', function () {
    $pages = collect(['home', 'services.index'])
        ->merge(array_column(config('services_catalog'), 'route'))
        ->merge(['about', 'international', 'doing-business', 'international-support', 'contact', 'blog.index'])
        ->merge(collect(Route::getRoutes()->getRoutesByName())->keys()->filter(fn ($name) => str_starts_with($name, 'en.')))
        ->map(fn ($name) => route($name));

    return response()
        ->view('sitemap', ['pages' => $pages, 'posts' => \App\Models\Post::published()->latest('published_at')->get(['slug', 'updated_at'])])
        ->header('Content-Type', 'application/xml');
})->name('sitemap');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/blog/{post:slug}/documento', [DocumentController::class, 'show'])->name('documents.show');

// ─────────────────────────────────────────
// Autenticación
// ─────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// ─────────────────────────────────────────
// Panel Admin (requiere autenticación)
// ─────────────────────────────────────────
Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth')
    ->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Contactos
    Route::get('/contactos', [AdminContactController::class, 'index'])->name('contacts.index');
    Route::get('/contactos/{contact}', [AdminContactController::class, 'show'])->name('contacts.show');
    Route::patch('/contactos/{contact}/leer', [AdminContactController::class, 'markRead'])->name('contacts.mark-read');
    Route::delete('/contactos/{contact}', [AdminContactController::class, 'destroy'])
        ->name('contacts.destroy')
        ->middleware('role:super_admin,admin');

    // Blog — Posts
    Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts/from-document', [PostController::class, 'fromDocument'])->name('posts.from-document');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::patch('/posts/{post}/publicar', [PostController::class, 'togglePublish'])->name('posts.toggle-publish');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])
        ->name('posts.destroy')
        ->middleware('role:super_admin,admin');

    // Blog — Categorías y Tags (solo admin+)
    Route::resource('categorias', CategoryController::class)
        ->names('categories')
        ->only(['index', 'store', 'update', 'destroy'])
        ->middleware('role:super_admin,admin');

    Route::resource('tags', TagController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->middleware('role:super_admin,admin');

    // Usuarios — solo super_admin
    Route::resource('usuarios', UserController::class)
        ->names('users')
        ->middleware('role:super_admin');

    // Perfil propio
    Route::get('/perfil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/perfil', [ProfileController::class, 'update'])->name('profile.update');
});
