<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('reported_by')->nullable();
            $table->foreign('reported_by')->references('id')->on('users')
                ->onDelete('set null');
            $table->unsignedBigInteger('accused_id')->nullable();
            $table->foreign('accused_id')->references('id')->on('users')
                ->onDelete('set null');
            $table->unsignedBigInteger('accused_message_id')->nullable();
            $table->foreign('accused_message_id')->references('id')->on('messages')
                ->onDelete('set null');
            $table->text('reason')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
