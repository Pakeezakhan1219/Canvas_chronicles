
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaintingController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\LiveViewerController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\CustomerChatController;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\Admin\AdminChatController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\PaintingController as AdminPaintingController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;

/*
|--------------------------------------------------------------------------
| Public Storefront
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/paintings', [PaintingController::class, 'index'])
    ->name('paintings.index');

Route::get('/paintings/{painting}', [PaintingController::class, 'show'])
    ->name('paintings.show');

Route::post('/paintings/{painting}/reviews', [ReviewController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('reviews.store');

Route::post('/paintings/{painting}/live-viewers', [LiveViewerController::class, 'update'])
    ->middleware('throttle:30,1')
    ->name('paintings.live-viewers');

Route::post('/newsletter/subscribe', [NewsletterController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('newsletter.subscribe');


/*
|--------------------------------------------------------------------------
| Cart and Wishlist
|--------------------------------------------------------------------------
*/
// Customer Chat Routes
Route::get('/chat', [CustomerChatController::class, 'index'])
    ->name('chat.index');

Route::get('/chat/messages', [CustomerChatController::class, 'messages'])
    ->name('chat.messages');

Route::post('/chat/send', [CustomerChatController::class, 'send'])
    ->name('chat.send');

Route::delete('/chat/messages/{messageId}', [CustomerChatController::class, 'destroyMessage'])
    ->name('chat.messages.destroy');

Route::view('/about', 'pages.about')->name('about');
Route::get('/cart', [CartController::class, 'index'])
    ->name('cart.index');

Route::post('/cart/add/{painting}', [CartController::class, 'add'])
    ->name('cart.add');

Route::patch('/cart/items/{item}', [CartController::class, 'update'])
    ->name('cart.update');

Route::delete('/cart/items/{item}', [CartController::class, 'remove'])
    ->name('cart.remove');

Route::get('/wishlist', [WishlistController::class, 'index'])
    ->name('wishlist.index');

Route::post('/wishlist/toggle/{painting}', [WishlistController::class, 'toggle'])
    ->name('wishlist.toggle');

/*
|--------------------------------------------------------------------------
| Authenticated Customer Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');

    Route::get('/my-orders', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::get('/my-orders/{order}', [OrderController::class, 'show'])
        ->name('orders.show');
});

/*
|--------------------------------------------------------------------------
| Admin Panel
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('categories', AdminCategoryController::class)
            ->except(['show']);

        Route::resource('paintings', AdminPaintingController::class)
            ->except(['show']);


        Route::post(
            '/paintings/{painting}/images/{image}/primary',
            [AdminPaintingController::class, 'setPrimaryImage']
        )
            ->name('paintings.images.primary');

        Route::delete(
            '/paintings/{painting}/images/{image}',
            [AdminPaintingController::class, 'destroyImage']
        )
            ->name('paintings.images.destroy');

        Route::patch('/paintings/{painting}/availability', [
            AdminPaintingController::class,
            'updateAvailability'
        ])->name('paintings.availability');

        Route::get('/paintings/{painting}', [
            AdminPaintingController::class,
            'show'
        ])->name('paintings.show');

        Route::get('/reviews', [AdminReviewController::class, 'index'])
            ->name('reviews.index');

        Route::patch('/reviews/{review}', [AdminReviewController::class, 'update'])
            ->name('reviews.update');

        Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])
            ->name('reviews.destroy');

        Route::get('/orders', [AdminOrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])
            ->name('orders.show');

        Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])
            ->name('orders.status');

        Route::patch('/orders/{order}/payment', [AdminOrderController::class, 'updatePayment'])
            ->name('orders.payment');

        Route::get('/customers', [AdminCustomerController::class, 'index'])
            ->name('customers.index');

        Route::get('/customers/{customer}', [AdminCustomerController::class, 'show'])
            ->name('customers.show');

        Route::get('/settings', [AdminSettingController::class, 'index'])
            ->name('settings.index');

        Route::put('/settings', [AdminSettingController::class, 'update'])
            ->name('settings.update');

        Route::resource('faqs', AdminFaqController::class)
            ->except(['show']);
      Route::post('/reviews/{review}/reply', [
    AdminReviewController::class,
    'reply'
])->name('reviews.reply');
        // Admin Chat Routes
        Route::get('/chat', [AdminChatController::class, 'index'])
            ->name('chat.index');

        Route::get('/chat/{id}', [AdminChatController::class, 'show'])
            ->name('chat.show');

        Route::post('/chat/{id}/reply', [AdminChatController::class, 'reply'])
            ->name('chat.reply');

        Route::post('/chat/{id}/close', [AdminChatController::class, 'close'])
            ->name('chat.close');

        Route::post('/chat/{id}/reopen', [AdminChatController::class, 'reopen'])
            ->name('chat.reopen');

        Route::get('/chat/{id}/messages', [AdminChatController::class, 'messages'])
            ->name('chat.messages');

        Route::delete('/chat/{id}', [AdminChatController::class, 'destroy'])
            ->name('chat.destroy');

        Route::delete(
            '/chat/{conversationId}/messages/{messageId}',
            [AdminChatController::class, 'destroyMessage']
        )
            ->name('chat.messages.destroy');
    });

/*
|--------------------------------------------------------------------------
| Breeze Authentication Routes
|--------------------------------------------------------------------------
*/

Route::view('/dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__ . '/auth.php';
