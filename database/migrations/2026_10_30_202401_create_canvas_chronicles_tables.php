
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. CATEGORIES
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. PAINTINGS
        Schema::create('paintings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()
                ->constrained()->nullOnDelete();

            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('description')->nullable();

            $table->decimal('price', 12, 2);
            $table->decimal('discount_price', 12, 2)->nullable();

            $table->string('dimensions')->nullable();
            $table->decimal('weight', 8, 2)->nullable();
            $table->string('weight_unit')->default('kg');

            $table->string('material')->nullable();
            $table->string('technique')->nullable();
            $table->string('framing')->nullable();

            $table->unsignedInteger('stock')->default(1);
            $table->boolean('is_available')->default(true);
            $table->boolean('is_featured')->default(false);

            $table->enum('status', ['draft', 'published', 'archived'])
                ->default('draft');

            $table->unsignedBigInteger('views_count')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'is_featured']);
        });

        // 3. PAINTING IMAGES
        Schema::create('painting_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('painting_id')
                ->constrained()->cascadeOnDelete();

            $table->string('image_path');
            $table->string('alt_text')->nullable();
            $table->boolean('is_primary')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['painting_id', 'sort_order']);
        });

        // 4. REVIEWS (CUSTOMERS AND GUESTS)
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('painting_id')
                ->constrained()->cascadeOnDelete();

            $table->foreignId('user_id')->nullable()
                ->constrained()->nullOnDelete();

            $table->string('guest_name')->nullable();
            $table->string('email')->nullable();

            $table->unsignedTinyInteger('rating');
            $table->text('comment')->nullable();

            $table->enum('status', ['pending', 'approved', 'rejected'])
                ->default('pending');

            $table->string('ip_hash')->nullable();
            $table->timestamps();

            $table->index(['painting_id', 'status']);
        });

        // 5. PAINTING VIEWS (UNIQUE VISITORS)
        Schema::create('painting_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('painting_id')
                ->constrained()->cascadeOnDelete();

            $table->foreignId('user_id')->nullable()
                ->constrained()->nullOnDelete();

            $table->string('visitor_hash');
            $table->timestamp('viewed_at')->useCurrent();

            $table->unique(['painting_id', 'visitor_hash']);
        });

        // 6. LIVE VIEWERS
        Schema::create('live_viewers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('painting_id')
                ->constrained()->cascadeOnDelete();

            $table->string('visitor_hash');
            $table->timestamp('last_seen')->useCurrent();

            $table->unique(['painting_id', 'visitor_hash']);
            $table->index('last_seen');
        });

        // 7. WISHLISTS (LOGGED-IN AND GUEST)
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->nullable()
                ->constrained()->cascadeOnDelete();

            $table->string('session_id')->nullable();

            $table->foreignId('painting_id')
                ->constrained()->cascadeOnDelete();

            $table->timestamps();

            $table->unique(['user_id', 'painting_id']);
            $table->unique(['session_id', 'painting_id']);
        });

        // 8. CARTS
        Schema::create('carts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->nullable()
                ->constrained()->nullOnDelete();

            $table->string('session_id')->nullable()->index();

            $table->enum('status', ['active', 'converted', 'abandoned'])
                ->default('active');

            $table->timestamps();
        });

        // 9. CART ITEMS
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cart_id')
                ->constrained()->cascadeOnDelete();

            $table->foreignId('painting_id')
                ->constrained()->cascadeOnDelete();

            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('unit_price', 12, 2);

            $table->timestamps();

            $table->unique(['cart_id', 'painting_id']);
        });

        // 10. CUSTOMER ADDRESSES
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained()->cascadeOnDelete();

            $table->string('full_name');
            $table->string('phone');
            $table->string('email')->nullable();

            $table->string('address_line');
            $table->string('city');
            $table->string('state')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('country')->default('Pakistan');

            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });

        // 11. ORDERS
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();

            $table->foreignId('user_id')
                ->constrained()->restrictOnDelete();

            // Preserve delivery details even if address changes later.
            $table->string('full_name');
            $table->string('email');
            $table->string('phone');
            $table->string('shipping_address');
            $table->string('city');
            $table->string('state')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('country')->default('Pakistan');

            $table->decimal('subtotal', 12, 2);
            $table->decimal('shipping_cost', 12, 2)->default(0);
            $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('total', 12, 2);

            $table->enum('payment_method', [
                'cod',
                'bank_transfer',
                'online'
            ])->default('cod');

            $table->enum('payment_status', [
                'pending',
                'paid',
                'failed',
                'refunded'
            ])->default('pending');

            $table->enum('status', [
                'pending',
                'confirmed',
                'processing',
                'shipped',
                'delivered',
                'cancelled'
            ])->default('pending');

            $table->text('customer_notes')->nullable();
            $table->text('admin_notes')->nullable();

            $table->timestamp('placed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });

        // 12. ORDER ITEMS (PRODUCT SNAPSHOTS)
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')
                ->constrained()->cascadeOnDelete();

            $table->foreignId('painting_id')->nullable()
                ->constrained()->nullOnDelete();

            $table->string('painting_title');
            $table->string('painting_image')->nullable();

            $table->decimal('unit_price', 12, 2);
            $table->unsignedInteger('quantity');
            $table->decimal('subtotal', 12, 2);

            $table->timestamps();
        });

        // 13. PAYMENTS
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')
                ->constrained()->cascadeOnDelete();

            $table->string('payment_method');
            $table->string('gateway')->nullable();
            $table->string('transaction_id')->nullable();
            $table->decimal('amount', 12, 2);

            $table->enum('status', [
                'pending',
                'completed',
                'failed',
                'refunded'
            ])->default('pending');

            $table->json('payment_details')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index('transaction_id');
        });

        // 14. SETTINGS
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->longText('value')->nullable();
            $table->string('type')->default('text');
            $table->timestamps();
        });

        // 15. ACTIVITY LOGS
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->nullable()
                ->constrained()->nullOnDelete();

            $table->string('action');
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->text('description')->nullable();
            $table->string('ip_address')->nullable();
            $table->json('properties')->nullable();

            $table->timestamps();

            $table->index(['subject_type', 'subject_id']);
        });

        // 16. NEWSLETTER SUBSCRIBERS
        Schema::create('newsletter_subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamp('subscribed_at')->nullable();
            $table->timestamps();
        });

        // 17. FAQS
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->longText('answer');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('newsletter_subscribers');
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('addresses');
        Schema::dropIfExists('cart_items');
        Schema::dropIfExists('carts');
        Schema::dropIfExists('wishlists');
        Schema::dropIfExists('live_viewers');
        Schema::dropIfExists('painting_views');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('painting_images');
        Schema::dropIfExists('paintings');
        Schema::dropIfExists('categories');
    }
};
