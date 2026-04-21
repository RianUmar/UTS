<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customers extends Model
{
    public function orders(): HasMany
    {
        return $this->hasMany(orders::class);
    }

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
    ];
}
