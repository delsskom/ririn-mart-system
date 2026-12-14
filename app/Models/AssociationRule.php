<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssociationRule extends Model
{
    protected $fillable = [
        'prediction_model_id',
        'antecedents',
        'consequents',
        'support',
        'confidence',
        'lift',
    ];

    protected function casts(): array
    {
        return [
            'antecedents' => 'array',
            'consequents' => 'array',
            'support' => 'float',
            'confidence' => 'float',
            'lift' => 'float',
        ];
    }

    public function predictionModel(): BelongsTo
    {
        return $this->belongsTo(PredictionModel::class, 'prediction_model_id');
    }
}
