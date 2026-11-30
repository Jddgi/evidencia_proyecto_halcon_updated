<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseRequest extends Model
{
    use SoftDeletes;

    protected $fillable = [

        'order_id',

        'material_name',

        'quantity',

        'unit',

        'required_date',

        'request_status',

        'requested_at'

    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}