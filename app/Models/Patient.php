<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'nik', 'birth_date', 'phone', 'address'];

    public function queues(): HasMany
    {
        return $this->hasMany(Queue::class);
    }
}