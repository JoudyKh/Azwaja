<?php

use App\Constants\Constants;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->morphs('model');
            $table->enum('payment_method', Constants::PAYMENT_METHODS);
            // $table->string('paypal_order_id')->nullable();
            $table->string('stripe_client_secret')->nullable();
            $table->enum('status', Constants::ORDER_STATUSES)->default(Constants::ORDER_STATUSES[0]);
            // $table->text('paypal_capture_response')->nullable();
            $table->text('stripe_webhook_payload')->nullable();
            $table->double('price');
            $table->unsignedBigInteger('coupon_id')->nullable();
            // $table->foreign('coupon_id')->references('id')->on('coupons')->onDelete('set null');
            // $table->integer('discount_percentage')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_payments');
    }
};
