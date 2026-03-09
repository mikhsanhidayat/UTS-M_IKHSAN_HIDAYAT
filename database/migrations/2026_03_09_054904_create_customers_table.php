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
        $table->id(); // bigint (auto increment) primary key
        $table->string('customer_code')->unique();
        $table->string('customer_name');
        $table->string('email');
        $table->string('phone');
        $table->text('address');
        $table->string('city');
        $table->string('province');
        $table->string('postal_code');
        $table->smallInteger('status')->comment('1= Aktif, 0= Non Aktif');
        $table->timestamps(); // create created_at dan updated_at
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
