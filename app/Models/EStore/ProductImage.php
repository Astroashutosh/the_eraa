<?php

namespace App\Models\EStore;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    protected $guarded = ['id'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function assignedAttribute()
    {
        return $this->belongsTo(AssignProductAttribute::class);
    }
}
