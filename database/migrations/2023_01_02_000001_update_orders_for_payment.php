<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_method')->default('cod'); // cod | ewallet
            $table->string('proof')->nullable(); // bukti transfer (ewallet)
        });

        Schema::dropIfExists('messages');
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['payment_method', 'proof']);
        });

        // tabel messages tidak dibuat ulang (fitur sudah dipindah ke WhatsApp)
    }
};
