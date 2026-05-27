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
    Schema::create('appointments', function (Blueprint $table) {
        $table->id();
        $table->string('client_name'); // Ім'я клієнта
        $table->string('phone'); // Телефон
        $table->text('idea_description'); // Опис ідеї для тату
        $table->dateTime('appointment_date')->nullable(); // Бажана дата сеансу
        $table->string('status')->default('pending'); // Статус заявки (очікує, схвалено)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
