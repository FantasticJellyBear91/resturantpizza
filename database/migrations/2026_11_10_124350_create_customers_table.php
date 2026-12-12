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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('city_id');
            $table->foreignId('branch_id');
            $table->string('first_name', 50);
            $table->string('last_name', 50);
            $table->string('phone_number');
            $table->timestamps();
            //$table->softDeletes();
            //hello my name is Flowey IM SUPER RACIST*
            // *I'm not racist
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
