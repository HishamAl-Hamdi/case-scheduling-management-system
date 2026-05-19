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
        Schema::create('court_rooms', function (Blueprint $table) {
            $table->increments('room_id'); // auto-increment primary key
            $table->string('room_name'); // room name
            $table->string('location'); // location
            $table->text('description')->nullable(); // optional description
            $table->boolean('is_active')->default(true); // active status, default true
            $table->timestamps(); // created_at and updated_at
        });
        
    }
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('court_rooms');
    }
};
