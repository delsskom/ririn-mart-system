<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dataset extends Model
{
    protected $fillable = [
        'dataset_name',
        'original_filename',
        'file_path',
        'file_type',
        'source_type',
        'total_rows',
        'total_transactions',
        'total_products',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'total_rows' => 'integer',
            'total_transactions' => 'integer',
            'total_products' => 'integer',
        ];
    }

    public function predictionModels(): HasMany
    {
        return $this->hasMany(PredictionModel::class, 'dataset_id');
    }
}
