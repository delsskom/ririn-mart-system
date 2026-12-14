
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prediction_histories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('prediction_model_id')
                ->constrained('prediction_models')
                ->restrictOnDelete();

            $table->text('input_products');
            $table->text('recommended_products')->nullable();

            $table->unsignedInteger('total_recommendations')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prediction_histories');
    }
};
