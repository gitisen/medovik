<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorOrder extends Model
{
    protected $fillable = ['user_id','order_id','qty','price','order_number','status','cancel_time'];

    public $timestamps = false;
    public function user()
    {
        return $this->belongsTo('App\Models\User')->withDefault();
    }
    public function order()
    {
        return $this->belongsTo('App\Models\Order')->withDefault();
    }
}
