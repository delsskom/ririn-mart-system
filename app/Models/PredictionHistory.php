<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PredictionHistory extends Model
{
    protected $fillable = [
        'prediction_model_id',
        'input_products',
        'recommended_products',
        'total_recommendations',
    ];

    protected function casts(): array
    {
        return [
            'input_products' => 'array',
            'recommended_products' => 'array',
            'total_recommendations' => 'integer',
        ];
    }

    public function predictionModel(): BelongsTo
    {
        return $this->belongsTo(PredictionModel::class, 'prediction_model_id');
    }
}
