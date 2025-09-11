<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('ticket_no')->unique(); // Unique ticket number
            $table->foreignId('driver_id')->constrained('drivers')->onDelete('cascade'); // ✅ link to drivers
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('vehicle_plate_no');
            $table->string('make')->nullable(); // car make (e.g., Toyota, Honda)
            $table->string('color')->nullable();
            $table->string('registered_owner');
            $table->string('registered_address');
            // disposition: 0 = Admit, 1 = Under Protest
            $table->tinyInteger('disposition');
            $table->enum('status', ['pending', 'paid', 'unpaid', 'resolved'])->default('pending');
            $table->dateTime('date_time')->nullable();
            $table->timestamp('issued_at')->nullable(); // when ticket was issued
            $table->timestamps(); // created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void22222
     */
    public function down()
    {
        Schema::dropIfExists('tickets');
    }
};
