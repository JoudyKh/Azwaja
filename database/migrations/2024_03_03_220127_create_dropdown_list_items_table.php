<?php

use App\Constants\Constants;
use App\Constants\DropdownConstants;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('dropdown_list_items', function (Blueprint $table) {
            $table->id();
            $table->text('name');
            $table->string('icon')->nullable();
            $table->enum('type',
                [
                    DropdownConstants::DROPDOWN_ITEM_FEMALE_TYPE,
                    DropdownConstants::DROPDOWN_ITEM_MALE_TYPE,
                    DropdownConstants::DROPDOWN_ITEM_ALL_TYPE
                ])
                ->default(DropdownConstants::DROPDOWN_ITEM_ALL_TYPE);
            // to make a relation between an item and other sub items ( item has many items )
            $table->unsignedBigInteger('parent_item_id')->nullable();
            $table->unsignedBigInteger('dropdown_list_id');
            $table->foreign('dropdown_list_id')
                ->references('id')
                ->on('dropdown_lists')
                ->onUpdate('cascade')
                ->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dropdown_list_items');
    }
};
