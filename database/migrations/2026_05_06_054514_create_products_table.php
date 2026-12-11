<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('text_content');
            $table->string('font_family')->default('Passport');
            $table->string('color')->default('#ff3366');
            $table->enum('size', ['Regular', 'Medium', 'Large'])->default('Regular');
            $table->decimal('base_price', 10, 2)->default(1299);
            $table->string('image_url')->nullable();
            $table->boolean('is_bestseller')->default(false);
            $table->integer('sold_count')->default(0);
            $table->decimal('rating', 3, 2)->default(4.9);
            $table->string('category')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('products');
    }
};