<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PredictionModel extends Model
{
    protected $fillable = [
        'dataset_id',
        'model_name',
        'algorithm',
        'version',
        'min_support',
        'min_confidence',
        'total_itemsets',
        'total_rules',
        'processing_time',
        'status',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'version' => 'integer',
            'min_support' => 'float',
            'min_confidence' => 'float',
            'total_itemsets' => 'integer',
            'total_rules' => 'integer',
            'processing_time' => 'float',
            'is_active' => 'boolean',
        ];
    }

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(Dataset::class, 'dataset_id');
    }

    public function associationRules(): HasMany
    {
        return $this->hasMany(AssociationRule::class, 'prediction_model_id');
    }

    public function predictionHistories(): HasMany
    {
        return $this->hasMany(PredictionHistory::class, 'prediction_model_id');
    }
}
