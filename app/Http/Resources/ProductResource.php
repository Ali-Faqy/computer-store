<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;


class ProductResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'price' => $this->price,
            'stock' => $this->stock,
            'image' => $this->image,
            'status' => $this->status,
            'sub_category_id' => $this->sub_category_id,
            'sub_category_name' => $this->subCategory->name,
            'category_id' => $this->subCategory->category->id,
            'category_name' => $this->subCategory->category->name,
            'company_id' => $this->company_id,
            'company_name' => $this->company->name,


        ];
    }
}
