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
        Schema::create('special_packages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('package_id');
            $table->foreign('package_id')
                ->references('id')->on('packages');

          $table->unsignedBigInteger('dropdown_list_item_id');
    
            $table->foreign('dropdown_list_item_id')
                ->references('id')->on('dropdown_list_items');
            $table->unsignedBigInteger('special_id')->nullable();
            $table->string('gender')->nullable();
            $table->unique(['package_id', 'special_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('special_packages');
    }
};
