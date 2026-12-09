<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'notes', 'status'])]
class Site extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'date_modified' => 'datetime',
            'status' => 'boolean',
        ];
    }
}
