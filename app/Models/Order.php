<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [

        'user_id',

        'invoice',

        'customer_name',

        'customer_number',

        'fiscal_information',

        'order_date',

        'delivery_address',

        'notes',

        'total',

        'status'

    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function purchaseRequests()
    {
    return $this->hasMany(PurchaseRequest::class);
    }
}