<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiResponseRule extends Model
{
    protected $fillable = [
        'title',
        'question_examples',
        'response_instructions',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
