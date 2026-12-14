
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropUnique('transactions_invoice_number_unique');

            $table->foreignId('dataset_id')
                ->nullable()
                ->after('id')
                ->constrained('datasets')
                ->restrictOnDelete();

            $table->unique(
                ['dataset_id', 'invoice_number'],
                'transactions_dataset_invoice_unique'
            );
        });

        Schema::table('transaction_items', function (Blueprint $table) {
            $table->unsignedInteger('quantity')
                ->default(1)
                ->after('product_id');
        });
    }

    public function down(): void
    {
        Schema::table('transaction_items', function (Blueprint $table) {
            $table->dropColumn('quantity');
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropUnique('transactions_dataset_invoice_unique');

            $table->dropForeign(['dataset_id']);
            $table->dropColumn('dataset_id');

            $table->unique('invoice_number');
        });
    }
};
