<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Category extends Model
{
    //
    protected $fillable = [
        'name',
        'is_active',
        'department_id'
    ];
    protected function casts(): array
{
    return [
        'is_active' => 'boolean',
    ];
}
    public function department():BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
}
