
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('datasets', function (Blueprint $table) {
            $table->id();
            $table->string('dataset_name');
            $table->string('original_filename');
            $table->string('file_path')->nullable();
            $table->string('file_type', 10);
            $table->enum('source_type', [
                'new',
                'combined'
            ])->default('new');

            $table->unsignedInteger('total_rows')->default(0);
            $table->unsignedInteger('total_transactions')->default(0);
            $table->unsignedInteger('total_products')->default(0);

            $table->enum('status', [
                'processing',
                'completed',
                'failed'
            ])->default('processing');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('datasets');
    }
};
