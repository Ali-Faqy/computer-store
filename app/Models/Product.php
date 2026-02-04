<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\SubCategory;
use App\Models\Company;

class Product extends Model
{
    protected $fillable = [
        'sub_category_id',
        'company_id',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'image',
        'status'
    ];

    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
