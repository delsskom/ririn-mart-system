
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prediction_models', function (Blueprint $table) {
            $table->id();

            $table->foreignId('dataset_id')
                ->constrained('datasets')
                ->restrictOnDelete();

            $table->string('model_name');
            $table->enum('algorithm', [
                'fp_growth',
                'apriori'
            ]);

            $table->unsignedInteger('version');

            $table->decimal('min_support', 10, 6);
            $table->decimal('min_confidence', 10, 6);

            $table->unsignedInteger('total_itemsets')->default(0);
            $table->unsignedInteger('total_rules')->default(0);

            $table->decimal('processing_time', 12, 4)->default(0);

            $table->enum('status', [
                'training',
                'completed',
                'failed'
            ])->default('training');

            $table->boolean('is_active')->default(false);

            $table->timestamps();

            $table->unique(['algorithm', 'version']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prediction_models');
    }
};
