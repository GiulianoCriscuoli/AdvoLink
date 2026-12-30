<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'slug', 'appearance', 'is_published'])]
class Page extends Model
{
    protected function casts(): array
    {
        return [
            'appearance' => 'array',
            'is_published' => 'boolean',
        ];
    }
}
