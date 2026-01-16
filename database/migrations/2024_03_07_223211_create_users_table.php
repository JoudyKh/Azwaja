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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique();
            $table->string('email')->unique();
            $table->unsignedBigInteger('country_id')->nullable();
            $table->unsignedBigInteger('nationality_id')->nullable();;
            $table->unsignedBigInteger('city_id')->nullable();;
            $table->unsignedBigInteger('marriage_status_id')->nullable();;
            $table->unsignedBigInteger('social_status_id')->nullable();;
            $table->unsignedInteger('age')->nullable();;
            $table->unsignedInteger('children')->nullable();;
            $table->decimal('weight', 8, 2)->nullable();
            $table->decimal('height', 8, 2)->nullable();
            $table->unsignedBigInteger('skin_color_id')->nullable();
            $table->unsignedBigInteger('physique_status_id')->nullable();
            $table->unsignedBigInteger('religiosity_status_id')->nullable();
            $table->unsignedBigInteger('prayer_status_id')->nullable();
            $table->unsignedBigInteger('smoking_status_id')->nullable();
            $table->unsignedBigInteger('beard_status_id')->nullable();
            $table->unsignedBigInteger('hijab_status_id')->nullable();
            $table->unsignedBigInteger('educational_level_id')->nullable();
            $table->unsignedBigInteger('financial_status_id')->nullable();
            $table->unsignedBigInteger('employment_status_id')->nullable();
            $table->unsignedBigInteger('job_id')->nullable();
            $table->unsignedBigInteger('monthly_income_range_id')->nullable();
            $table->unsignedBigInteger('health_status_id')->nullable();
            $table->text('own_props')->nullable();
            $table->text('future_wife_props')->nullable();
            $table->string('name')->nullable();
            $table->string('phone_number')->nullable();
            $table->enum('gender', [Constants::MALE_GENDER, Constants::FEMALE_GENDER])->nullable();
            $table->unsignedBigInteger('role_id');
            $table->boolean('is_active')->default(0);
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->dateTime('last_active_at')->nullable();
            $table->integer('avatar_id'); // 1 for female, 5 for male
            $table->string('facebook')->nullable();
            $table->string('instagram')->nullable();
            $table->string('twitter')->nullable();
            $table->string('tiktok')->nullable();

    
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('country_id')->references('id')->on('dropdown_list_items');
            $table->foreign('nationality_id')->references('id')->on('dropdown_list_items');
            $table->foreign('city_id')->references('id')->on('dropdown_list_items');
            $table->foreign('marriage_status_id')->references('id')->on('dropdown_list_items');
            $table->foreign('social_status_id')->references('id')->on('dropdown_list_items');
            $table->foreign('skin_color_id')->references('id')->on('dropdown_list_items');
            $table->foreign('physique_status_id')->references('id')->on('dropdown_list_items');
            $table->foreign('religiosity_status_id')->references('id')->on('dropdown_list_items');
            $table->foreign('prayer_status_id')->references('id')->on('dropdown_list_items');
            $table->foreign('smoking_status_id')->references('id')->on('dropdown_list_items');
            $table->foreign('beard_status_id')->references('id')->on('dropdown_list_items');
            $table->foreign('hijab_status_id')->references('id')->on('dropdown_list_items');
            $table->foreign('educational_level_id')->references('id')->on('dropdown_list_items');
            $table->foreign('financial_status_id')->references('id')->on('dropdown_list_items');
            $table->foreign('employment_status_id')->references('id')->on('dropdown_list_items');
            $table->foreign('monthly_income_range_id')->references('id')->on('dropdown_list_items');
            $table->foreign('health_status_id')->references('id')->on('dropdown_list_items');
            $table->foreign('job_id')->references('id')->on('dropdown_list_items');
            $table->foreign('role_id')->references('id')->on('roles');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
