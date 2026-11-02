
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chat_conversations', function (Blueprint $table) {
            $table->id();

            // Customer account (nullable for guests)
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Guest visitor details
            $table->string('guest_token')->nullable()->unique();
            $table->string('guest_name')->nullable();
            $table->string('guest_email')->nullable();

            // Conversation status
            $table->enum('status', ['open', 'closed'])
                ->default('open');

            // Last message and read tracking
            $table->timestamp('last_message_at')->nullable();
            $table->timestamp('last_read_by_admin_at')->nullable();
            $table->timestamp('last_read_by_customer_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_conversations');
    }
};
