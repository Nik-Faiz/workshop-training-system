<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workshop_id')->constrained()->onDelete('cascade');
            $table->foreignId('participant_id')->constrained()->onDelete('cascade');
            $table->date('registration_date');
            $table->enum('payment_status', ['pending', 'paid', 'cancelled'])->default('pending');
            $table->decimal('fee', 10, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->unique(['workshop_id', 'participant_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('registrations');
    }
};