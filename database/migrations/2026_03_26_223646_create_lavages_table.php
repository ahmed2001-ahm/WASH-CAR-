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
    Schema::create('lavages', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('photo')->nullable();
        $table->string('telephone')->nullable();
        $table->enum('type', ['mobile', 'local']);
        $table->string('localisation')->nullable();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lavages');
    }
};
