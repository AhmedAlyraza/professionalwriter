<?php

use App\Livewire\Auth\ForgotPasswordPage;
use App\Livewire\Auth\LoginPage;
use App\Livewire\Auth\RegisterPage;
use App\Livewire\Auth\ResetPasswordPage;
use App\Livewire\PostCategoryPage;
use App\Livewire\PostDetailPage;
use App\Livewire\PostPage;
use App\Livewire\CancelPage;
use App\Livewire\CheckoutPage;
use App\Livewire\ContactPage;
use App\Livewire\HomePage;
use App\Livewire\MyOrderDetailPage;
use App\Livewire\MyOrdersPage;
use App\Livewire\ServiceCategoryPage;
use App\Livewire\ServiceDetailPage;
use App\Livewire\ServicesPage;
use App\Livewire\SuccessPage;
use Illuminate\Support\Facades\Route;



// Route::get('/', HomePage::class);

Route::get('/services', ServicesPage::class)->name('service');
Route::get('/services/{category_slug}/{slug}', ServiceDetailPage::class)->name('service.detail');
Route::get('/services/{slug}', ServiceCategoryPage::class)->name('service.category');

Route::get('/blog', PostPage::class)->name('blog');
Route::get('/blog/{slug}', PostDetailPage::class)->name('blog.detail');
Route::get('/blog-category/{slug}', PostCategoryPage::class)->name('blog.category');


Route::get('/order', CheckoutPage::class)->name('order');
Route::get('/success', SuccessPage::class)->name('success');
Route::get('/cancel', CancelPage::class)->name('cancel');

Route::get('/contact', ContactPage::class)->name('contact');


Route::middleware('guest')->group(function () {
    Route::get('/login', LoginPage::class)->name('login');
    Route::get('/register', RegisterPage::class)->name('register');
    Route::get('/forgot', ForgotPasswordPage::class)->name('password.request');
    Route::get('/reset/{token}', ResetPasswordPage::class)->name('password.reset');
});

Route::middleware('auth')->group(function () {
    Route::get('/logout', function () {
        auth()->logout();
        return redirect('/');
    });
    Route::get('/my-orders', MyOrdersPage::class)->name('my-orders');
    Route::get('/my-orders/{order_id}', MyOrderDetailPage::class)->name('my-orders.show');
});