<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_settings', function (Blueprint $table) {
            $table->id();
            $table->string('blog_name')->default('My Blog');
            $table->string('bio')->nullable();
            $table->string('avatar_path')->nullable();
            $table->string('background_color', 20)->default('#ffffff');
            $table->string('text_color', 20)->default('#111111');
            $table->string('accent_color', 20)->default('#2563eb');
            $table->string('font_family', 50)->default('system');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_settings');
    }
};
