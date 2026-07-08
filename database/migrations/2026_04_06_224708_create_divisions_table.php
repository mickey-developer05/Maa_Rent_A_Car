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
        Schema::create('divisions', function (Blueprint $table) {
            $table->id();
            $table->string('menu_title')->nullable();
            $table->string('slug')->nullable();
            $table->string('section_title')->nullable();
            $table->string('reference')->nullable();
            $table->date('date')->nullable();
            $table->string('regarding_name')->nullable();
            $table->string('regarding_email')->nullable();
            $table->text('regarding_description')->nullable();
            $table->longText('terms_conditions')->nullable();
            $table->integer('order')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('divisions');
    }
};
