<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('designs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('sign_text');
            $table->string('font_family')->default('Dancing Script');
            $table->string('color')->default('#00f5c8');
            $table->enum('size', ['small', 'medium', 'large'])->default('small');
            $table->integer('intensity')->default(80);
            $table->string('animation')->default('flicker');
            $table->decimal('price', 10, 2)->default(2499);
            $table->string('session_id')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('designs');
    }
};
