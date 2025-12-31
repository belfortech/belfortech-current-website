<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\JobApplicationController as DashboardJobApplicationController;
use App\Http\Controllers\Dashboard\JobController as DashboardJobController;
use App\Http\Controllers\Dashboard\PortfolioProjectController as DashboardPortfolioProjectController;
use App\Http\Controllers\Dashboard\PostController as DashboardPostController;
use App\Http\Controllers\Dashboard\UserController as DashboardUserController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\RobotsController;
use App\Models\Post;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $latestPosts = Cache::remember('home.latest_posts', now()->addMinutes(10), function () {
        return Post::published()
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();
    });

    return view('home', [
        'latestPosts' => $latestPosts,
        'pricingPlans' => collect(config('pricing.plans')),
    ]);
})->name('home');

Route::view('/about', 'about')->middleware('cache.headers:public;max_age=600;etag')->name('about');
Route::view('/history', 'history')->middleware('cache.headers:public;max_age=600;etag')->name('history');
Route::view('/pricing', 'pricing', [
    'pricingPlans' => collect(config('pricing.plans')),
])->middleware('cache.headers:public;max_age=600;etag')->name('pricing');
Route::get('/portfolio', [PortfolioController::class, 'index'])
    ->middleware('cache.headers:public;max_age=600;etag')
    ->name('portfolio');
Route::view('/terms', 'terms-and-conditions')->middleware('cache.headers:public;max_age=3600;etag')->name('terms');
Route::view('/privacy', 'privacy-policy')->middleware('cache.headers:public;max_age=3600;etag')->name('privacy');
Route::view('/cookies', 'cookies-policy')->middleware('cache.headers:public;max_age=3600;etag')->name('cookies');
Route::view('/faq', 'faq')->middleware('cache.headers:public;max_age=3600;etag')->name('faq');
Route::get('/careers', [CareerController::class, 'index'])
    ->middleware('cache.headers:public;max_age=300;etag')
    ->name('careers.index');
Route::post('/careers/apply', [JobApplicationController::class, 'store'])->name('careers.apply');
Route::get('/sitemap.xml', SitemapController::class)->middleware('cache.headers:public;max_age=3600;etag')->name('sitemap');
Route::get('/robots.txt', RobotsController::class)->middleware('cache.headers:public;max_age=3600;etag');
Route::post('/newsletter', [\App\Http\Controllers\NewsletterController::class, 'store'])->name('newsletter.subscribe');
Route::post('/chatbot/message', [ChatbotController::class, 'respond'])
    ->middleware('throttle:30,1')
    ->name('chatbot.message');
Route::post('/chatbot/contact', [ChatbotController::class, 'storeContact'])
    ->middleware('throttle:10,1')
    ->name('chatbot.contact');

Route::get('/blogs', [PostController::class, 'index'])->name('blog.index');
Route::get('/blogs/{post:slug}', [PostController::class, 'show'])->name('blog.show');
Route::get('/contact', [ContactController::class, 'show'])->name('contact.show');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.perform');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::prefix('dashboard')->name('dashboard.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('overview');

    Route::middleware('role:admin,blog_contributor')->group(function () {
        Route::resource('posts', DashboardPostController::class)->except(['show']);
    });

    Route::middleware('role:admin,hr')->group(function () {
        Route::resource('jobs', DashboardJobController::class)->except(['show']);
        Route::resource('applications', DashboardJobApplicationController::class)->only(['index', 'update']);
    });

    Route::middleware('role:admin,project_manager')->group(function () {
        Route::resource('projects', DashboardPortfolioProjectController::class)->except(['show']);
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('users', DashboardUserController::class)->except(['show']);
    });
});
