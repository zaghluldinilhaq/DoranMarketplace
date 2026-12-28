<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_images', function (Blueprint $table) {
            $table->mediumText('image_path')->change();
        });

        Schema::table('banners', function (Blueprint $table) {
            $table->mediumText('image')->change();
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->mediumText('photo_path')->nullable()->change();
        });

        Schema::table('return_requests', function (Blueprint $table) {
            $table->mediumText('evidence_image')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('product_images', function (Blueprint $table) {
            $table->text('image_path')->change();
        });

        Schema::table('banners', function (Blueprint $table) {
            $table->text('image')->change();
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->string('photo_path')->nullable()->change();
        });

        Schema::table('return_requests', function (Blueprint $table) {
            $table->string('evidence_image')->nullable()->change();
        });
    }
};
