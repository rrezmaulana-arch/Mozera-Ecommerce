<?php

use App\Modules\Store\Models\HeroSlide;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow', 100)->nullable();
            $table->string('title', 180);
            $table->string('subtitle', 400)->nullable();
            $table->string('cta_label', 60)->default('Belanja Sekarang');
            $table->string('cta_url', 255)->default('/collections');
            $table->string('secondary_label', 60)->nullable();
            $table->string('secondary_url', 255)->nullable();
            $table->string('media_path');
            $table->string('media_type', 20)->default('image'); // image | video
            $table->string('display_mode', 20)->default('cover'); // cover (banner penuh 16:9) | contain (foto cutout model)
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        HeroSlide::seedDefaults();
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_slides');
    }
};
