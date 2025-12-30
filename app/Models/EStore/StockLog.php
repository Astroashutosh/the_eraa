<?php

namespace App\Models\EStore;

use Illuminate\Database\Eloquent\Model;

class StockLog extends Model
{
    public function productStock()
    {
        return $this->belongsTo(ProductStock::class, 'stock_id');
    }
}
