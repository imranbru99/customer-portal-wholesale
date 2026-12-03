<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0797_cash', function (Blueprint $table) {
            $table->id();
            $table->string('currency_code');
            $table->boolean('approved_flag')->default(false);
            $table->date('issued_on')->nullable();
            $table->decimal('net_amount', 12, 2)->default(0);
            $table->string('money_state');
            $table->boolean('receipt_sent')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0797_cash');
    }
};
