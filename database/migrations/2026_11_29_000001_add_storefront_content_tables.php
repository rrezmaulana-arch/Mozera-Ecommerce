<?php

use App\Modules\Store\Models\HomeLook;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('is_featured')->default(false)->after('is_active');
            $table->json('size_chart')->nullable()->after('length_cm');
        });

        // Konten "Try The Look" di beranda — sebelumnya hardcode di ShopController
        Schema::create('home_looks', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('subtitle', 200)->nullable();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('variant_sku', 60)->nullable();
            $table->string('front_image');
            $table->string('side_image')->nullable();
            $table->string('back_image')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        // Pindahkan look bawaan ke database bila produknya sudah ada (DB yang sudah ter-seed)
        HomeLook::seedDefaults();
    }

    public function down(): void
    {
        Schema::dropIfExists('home_looks');

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['is_featured', 'size_chart']);
        });
    }
};
