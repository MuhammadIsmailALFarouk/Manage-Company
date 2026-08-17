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
        Schema::create('detail_companies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('companies_id')
            ->constrained('companies')
            ->onDelete('cascade');
            $table->string('logo');
            $table->text('description');
            $table->string('addres');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_companies');
    }
};
