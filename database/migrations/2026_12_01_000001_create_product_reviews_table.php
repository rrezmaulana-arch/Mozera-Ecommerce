<?php

use App\Modules\Store\Models\ProductReview;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('customer_name', 120);
            $table->string('customer_email', 150);
            $table->string('order_number', 50)->nullable();
            $table->unsignedTinyInteger('rating')->default(5);
            $table->unsignedSmallInteger('reviewer_height_cm')->nullable();
            $table->string('size_worn', 30)->nullable();
            $table->string('fit_feedback', 30)->default('pas');
            $table->text('comment');
            $table->boolean('is_verified')->default(false);
            $table->boolean('is_approved')->default(true);
            $table->timestamps();

            $table->index(['product_id', 'is_approved']);
        });

        ProductReview::seedDefaults();
    }

    public function down(): void
    {
        Schema::dropIfExists('product_reviews');
    }
};
