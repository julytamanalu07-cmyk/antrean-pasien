<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'specialization', 'phone'];

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function queues(): HasMany
    {
        return $this->hasMany(Queue::class);
    }
}