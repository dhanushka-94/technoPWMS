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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Payment details
            $table->string('order_id')->unique();
            $table->string('payment_id')->nullable()->unique(); // PayHere payment ID
            $table->string('payhere_order_id')->nullable(); // PayHere's order ID
            
            // Subscription details
            $table->enum('subscription_plan', ['premium', 'business']);
            $table->enum('billing_cycle', ['monthly', 'annual'])->default('monthly');
            $table->decimal('amount', 10, 2);
            $table->string('currency', 3)->default('LKR');
            
            // Payment status
            $table->enum('status', ['pending', 'completed', 'failed', 'cancelled', 'refunded'])->default('pending');
            $table->string('status_code')->nullable();
            $table->text('status_message')->nullable();
            
            // PayHere response data
            $table->string('md5sig')->nullable(); // PayHere signature
            $table->text('payment_data')->nullable(); // JSON of complete PayHere response
            
            // Card details (if provided)
            $table->string('card_holder_name')->nullable();
            $table->string('card_no')->nullable(); // Last 4 digits
            
            // Metadata
            $table->timestamp('paid_at')->nullable();
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index(['user_id', 'status']);
            $table->index('order_id');
            $table->index('payment_id');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
