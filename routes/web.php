<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers as Web;

Route::get('/', [Web\PublicSiteController::class, 'home'])->name('home');
Route::redirect('/demo', '/demo/index.html')->name('demo');
Route::get('/up', fn () => response('OK'))->name('health');
Route::get('/about-us', [Web\PublicSiteController::class, 'about'])->name('about');
foreach (['services', 'portfolio', 'pricing', 'blog'] as $collection) {
    Route::get('/'.$collection, [Web\PublicSiteController::class, 'collection'])->name($collection);
}
Route::get('/contact', [Web\PublicSiteController::class, 'contact'])->name('contact');
Route::post('/contact', [Web\PublicSiteController::class, 'sendContact'])->middleware('throttle:5,1')->name('contactPost');
Route::get('/changelanguage/{lang}', [Web\PublicSiteController::class, 'language'])->name('changeLanguage');
Route::get('/images/media/{filename}', Web\SiteImageController::class)
    ->where('filename', '[A-Za-z0-9]{40}\.(jpg|jpeg|png|webp|gif)')->name('site.image');
Route::get('/setup', [Web\WorkspaceSetupController::class, 'show'])->name('workspace.setup');
Route::post('/setup', [Web\WorkspaceSetupController::class, 'store'])->middleware('throttle:5,1')->name('workspace.setup.store');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [Web\DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/admin', fn () => redirect()->route('dashboard.index'));
    Route::view('/account', 'auth.account')->name('workspace.account');
});

Route::middleware(['auth', 'staff'])->prefix('mon-espace')->name('staff.')->group(function () {
    Route::get('/', [Web\StaffController::class, 'index'])->name('index');
    Route::post('/conges', [Web\StaffController::class, 'leave'])->name('leave');
    Route::patch('/conges/{leaveRequest}/cancel', [Web\StaffController::class, 'cancelLeave'])->name('leave.cancel');
    Route::get('/documents/{employeeFile}', [Web\EmployeeFileController::class, 'download'])->name('files.download');
});

Route::middleware(['auth', 'author'])->group(function () {
    Route::resource('admin/media', Web\AdminMediasController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::resource('admin/category', Web\CategoryController::class)->except(['show', 'create']);
    Route::delete('/delete/category', [Web\CategoryController::class, 'delete_category'])->name('delete.category');

    foreach (['page', 'post'] as $section) {
        Route::prefix('admin/'.$section)->name($section.'.')->group(function () use ($section) {
            Route::get('/', [Web\EditorialController::class, 'index'])->defaults('section', $section)->name('index');
            Route::get('/create', [Web\EditorialController::class, 'create'])->defaults('section', $section)->name('create');
            Route::post('/', [Web\EditorialController::class, 'store'])->defaults('section', $section)->name('store');
            Route::get('/{entry}/edit', [Web\EditorialController::class, 'edit'])->defaults('section', $section)->name('edit');
            Route::get('/{entry}/preview', [Web\EditorialController::class, 'preview'])->defaults('section', $section)->name('preview');
            Route::put('/{entry}', [Web\EditorialController::class, 'update'])->defaults('section', $section)->name('update');
            Route::delete('/{entry}', [Web\EditorialController::class, 'destroy'])->defaults('section', $section)->name('destroy');
        });
    }
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('admin/users', Web\UserController::class)->except('show');
    Route::get('/admin/messages', [Web\ContactInboxController::class, 'index'])->name('messages.index');
    Route::patch('/admin/messages/{message}/read', [Web\ContactInboxController::class, 'read'])->name('messages.read');

    Route::resources([
        'admin/menu' => Web\MenuController::class,
        'admin/slider' => Web\SliderController::class,
        'admin/service' => Web\ServiceController::class,
        'admin/testimonial' => Web\TestimonialController::class,
        'admin/client' => Web\ClientController::class,
        'admin/member' => Web\MemberController::class,
        'admin/pricing' => Web\PricingController::class,
        'admin/project' => Web\ProjectController::class,
        'admin/language' => Web\LanguageController::class,
        'admin/project-category' => Web\ProjectCategoryController::class,
        'admin/employees' => Web\EmployeeController::class,
        'admin/employee-files' => Web\EmployeeFileController::class,
        'admin/leave-requests' => Web\LeaveRequestController::class,
        'admin/incomes' => Web\IncomeController::class,
        'admin/expenses' => Web\ExpenseController::class,
        'admin/faqs' => Web\FaqsController::class,
    ], ['except' => ['show']]);

    foreach ([
        'slider' => [Web\SliderController::class, 'delete_slider'],
        'service' => [Web\ServiceController::class, 'delete_service'],
        'testimonial' => [Web\TestimonialController::class, 'delete_testimonial'],
        'client' => [Web\ClientController::class, 'delete_client'],
        'member' => [Web\MemberController::class, 'delete_member'],
        'pricing' => [Web\PricingController::class, 'delete_pricing'],
        'project' => [Web\ProjectController::class, 'delete_project'],
        'language' => [Web\LanguageController::class, 'delete_language'],
        'project-category' => [Web\ProjectCategoryController::class, 'delete_project_category'],
    ] as $resource => $handler) {
        Route::delete('/delete/'.$resource, $handler)->name('delete.'.$resource);
    }

    Route::get('/admin/custom-page', [Web\PageController::class, 'index_custom'])->name('index-custom');
    foreach ([
        'home' => Web\HomeSettingController::class,
        'about' => Web\AboutSettingController::class,
        'portfolio' => Web\PortfolioSettingController::class,
        'pricing' => Web\PricingSettingController::class,
        'blog' => Web\BlogSettingController::class,
        'contact' => Web\ContactSettingController::class,
        'header-footer' => Web\HeaderFooterSettingController::class,
    ] as $section => $controller) {
        $name = str_replace('-', '', $section).'-setting';
        Route::get('admin/'.$section.'-settings', [$controller, 'edit'])->name($name.'.edit');
        Route::put('admin/'.$section.'-settings/{langid}/update', [$controller, 'update'])->name($name.'.update');
    }
    Route::get('admin/settings', [Web\SitePreferencesController::class, 'edit'])->name('setting.edit');
    Route::put('admin/settings', [Web\SitePreferencesController::class, 'update'])->name('setting.update');

    Route::get('admin/employees/{employee}', [Web\EmployeeController::class, 'show'])->name('employees.show');
    Route::get('admin/employees/export/{id}', [Web\EmployeeController::class, 'exportSinglePDF'])->name('employees.export-single');
    Route::get('admin/employee-files/{employeeFile}', [Web\EmployeeFileController::class, 'show'])->name('employee-files.show');
    Route::get('employee-files/{employeeFile}/download', [Web\EmployeeFileController::class, 'download'])->name('employee-files.download');
    Route::get('admin/leave-requests/{leaveRequest}', [Web\LeaveRequestController::class, 'show'])->name('leave-requests.show');
    Route::patch('admin/leave-requests/{leaveRequest}/decision', [Web\LeaveRequestController::class, 'decide'])->name('leave-requests.decide');
});

Route::get('/post/{slug}', [Web\PublicSiteController::class, 'post'])->name('site.post');
Route::get('/project/{slug}', [Web\PublicSiteController::class, 'project'])->name('site.project');
Route::get('/{slug}', [Web\PublicSiteController::class, 'page'])->name('site.page');
