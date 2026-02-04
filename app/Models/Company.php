<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'address',
        'email',
        'phone'
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
