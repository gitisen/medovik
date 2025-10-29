<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customeraddresses extends Model
{
    use HasFactory;
    protected $fillable = [ 'user_id','name','city','kodhouse','index','address','mkad', ];

    public function address_user()
    {
        return $this->belongsTo('App\Models\User','user_id');
    }
}
