<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NutritionalValue extends Model
{
    protected $fillable = ['product_id', 'proteins', 'fats','kkal', 'carbohydrates', 'measure'];
}
