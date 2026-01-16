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
        Schema::create('user_package', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->foreignId('package_id')
                ->constrained('packages')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->foreignId('user_payment_id')
                ->constrained('user_payments')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->dateTime('active_until');
            $table->timestamps();
            // $table->unique(['user_id', 'package_id', 'user_payment_id']);
            $table->integer('messages_count')->default(0);
            $table->integer('used_messages')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_package');
    }
};
