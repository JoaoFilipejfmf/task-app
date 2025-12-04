<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    protected $fillable = [
        'description',
        'concluded',
    ];

    protected $attributes = [
        'concluded' => false,
    ];

    public function toggleConcluded()
    {
        $this->concluded = !$this->concluded;
        $this->save();
    }
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
