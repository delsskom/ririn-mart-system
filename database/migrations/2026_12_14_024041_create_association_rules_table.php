
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('association_rules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('prediction_model_id')
                ->constrained('prediction_models')
                ->cascadeOnDelete();

            $table->text('antecedents');
            $table->text('consequents');

            $table->decimal('support', 12, 8);
            $table->decimal('confidence', 12, 8);
            $table->decimal('lift', 12, 8)->nullable();

            $table->timestamps();

            $table->index('prediction_model_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('association_rules');
    }
};
