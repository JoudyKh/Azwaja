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
        Schema::create('user_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onUpdate('cascade')
                ->onDelete('cascade');
            $table->boolean('display_online')->default(1);
            $table->text('chat_allowed_countries')->default('ALL');
            $table->text('chat_allowed_nationalities')->default('ALL');
            $table->boolean('mail_notify')->default(0);
            $table->boolean('care_notify')->default(1);
            $table->boolean('ignore_notify')->default(1);
            $table->boolean('undo_ignore_notify')->default(1);
            $table->boolean('visit_profile_notify')->default(1);
            $table->boolean('new_messages_notify')->default(1);
            $table->boolean('image_access_notify')->default(1);
            $table->boolean('new_success_stories_notify')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_settings');
    }
};
