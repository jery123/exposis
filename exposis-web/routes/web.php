<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\PublicProjectController as AdminPublicProjectController;
use App\Http\Controllers\Admin\RoleController as AdminRoleController;
use App\Http\Controllers\Admin\UserRoleController as AdminUserRoleController;
use App\Http\Controllers\CommunityProjectController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectFileController;
use App\Http\Controllers\ProjectMessageController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\SitemapController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::post('/locale', function (Request $request) {
    $validated = $request->validate([
        'locale' => ['required', 'in:en,fr'],
    ]);

    $request->session()->put('locale', $validated['locale']);

    return redirect()->back();
})->name('locale.update');

Route::get('/robots.txt', fn () => response(
    "User-agent: *\nDisallow:\nSitemap: ".rtrim(config('seo.site_url'), '/')."/sitemap.xml\n",
    200,
    ['Content-Type' => 'text/plain; charset=UTF-8'],
))->name('robots');

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/a-propos', [PublicController::class, 'about'])->name('about');
Route::get('/services', [PublicController::class, 'services'])->name('services');
Route::get('/projets', [PublicController::class, 'projects'])->name('public.projects.index');
Route::get('/projets/{project:slug}', [PublicController::class, 'project'])->name('public.projects.show');
Route::get('/projets/{project:slug}/rapport', [PublicController::class, 'projectReport'])
    ->middleware(['auth', 'verified'])
    ->name('public.projects.report.download');
Route::get('/projets/{project:slug}/rapport/apercu', [PublicController::class, 'reportPreview'])
    ->middleware('throttle:20,1')
    ->name('public.projects.report.preview');
Route::get('/projets/{project:slug}/rapport/apercu/page', [PublicController::class, 'reportPreviewPage'])
    ->middleware('throttle:30,1')
    ->name('public.projects.report.preview.page');
Route::get('/projets/{project:slug}/rapport/visualiser', [PublicController::class, 'reportViewer'])
    ->middleware(['auth', 'verified', 'throttle:20,1'])
    ->name('public.projects.report.viewer');
Route::get('/api/public/projects/{project:slug}/report', [PublicController::class, 'projectReport'])
    ->middleware(['auth', 'verified'])
    ->name('api.public.projects.report.download');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::get('/mentions-legales', [PublicController::class, 'legal'])->name('legal');

Route::get('/soumettre', [ProjectController::class, 'publicCreate'])->name('public.submissions.create');
Route::post('/soumettre', [ProjectController::class, 'store'])->middleware('throttle:5,10')->name('public.submissions.store');
Route::get('/soumission-recue', fn () => session()->has('submission_reference')
    ? view('public.submission-received', ['reference' => session('submission_reference')])
    : redirect()->route('home'))->name('public.submissions.received');

Route::get('/dashboard', function (Request $request) {
    $destination = $request->user()->hasPermissionTo('admin.access')
        ? route('admin.dashboard', absolute: false)
        : route('projects.index', absolute: false);

    if ($request->expectsJson()) {
        return response()->json(['redirectTo' => $destination]);
    }

    return redirect()->route(
        $request->user()->hasPermissionTo('admin.access') ? 'admin.dashboard' : 'projects.index'
    );
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/api/community/session', fn (Request $request) => response()->json([
        'user' => ['name' => $request->user()->name],
    ]))->name('community.session');
    Route::get('/communaute/projets', [CommunityProjectController::class, 'index'])->name('community.projects.index');
    Route::get('/communaute/projets/nouveau', [CommunityProjectController::class, 'create'])->name('community.projects.create');
    Route::post('/communaute/projets', [CommunityProjectController::class, 'store'])->middleware('throttle:10,10')->name('community.projects.store');
    Route::get('/communaute/projets/{project:slug}', [CommunityProjectController::class, 'show'])->name('community.projects.show');
    Route::get('/communaute/projets/{project:slug}/rapport', [CommunityProjectController::class, 'downloadReport'])->name('community.projects.report.download');
    Route::get('/communaute/projets/{project:slug}/images/{image}', [CommunityProjectController::class, 'image'])->name('community.projects.images.show');
    Route::post('/communaute/projets/{project:slug}/rapport', [CommunityProjectController::class, 'storeReport'])
        ->middleware('throttle:10,10')
        ->name('community.projects.report.store');
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects', [ProjectController::class, 'store'])->middleware('throttle:5,10')->name('projects.store');
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
    Route::post('/projects/{project}/messages', [ProjectMessageController::class, 'store'])->middleware('throttle:20,1')->name('projects.messages.store');
    Route::post('/projects/{project}/files', [ProjectFileController::class, 'store'])->middleware('throttle:10,1')->name('projects.files.store');
    Route::get('/files/{file}', [ProjectFileController::class, 'download'])->name('files.download');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->middleware('permission:dashboard.view')->name('dashboard');
    Route::middleware('permission:projects.manage')->group(function () {
        Route::get('/projects/export', ExportController::class)->name('projects.export');
        Route::get('/projects', [AdminProjectController::class, 'index'])->name('projects.index');
        Route::get('/projects/{project}', [AdminProjectController::class, 'show'])->name('projects.show');
        Route::patch('/projects/{project}', [AdminProjectController::class, 'update'])->name('projects.update');
        Route::put('/projects/{project}/evaluation', [AdminProjectController::class, 'evaluate'])->name('projects.evaluate');
    });
    Route::middleware('permission:community_projects.manage')->group(function () {
        Route::get('/public-projects/{public_project}/images/{image}', [AdminPublicProjectController::class, 'image'])->name('public-projects.images.show');
        Route::get('/public-projects/{public_project}/reports/{report}', [AdminPublicProjectController::class, 'report'])->name('public-projects.reports.show');
        Route::resource('public-projects', AdminPublicProjectController::class)->except('show');
    });
    Route::get('/users/export', [AdminUserRoleController::class, 'export'])->middleware('permission:users.manage')->name('users.export');
    Route::get('/users', [AdminUserRoleController::class, 'index'])->middleware('permission:users.manage')->name('users.index');
    Route::patch('/users/{user}/role', [AdminUserRoleController::class, 'update'])->middleware('permission:users.manage')->name('users.role.update');
    Route::resource('roles', AdminRoleController::class)->except('show')->middleware('permission:roles.manage');
});

require __DIR__.'/auth.php';
