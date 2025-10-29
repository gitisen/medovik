<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Allergen extends Model
{
    use HasFactory;

    public $englishToRussianNames =
        [
            'Глютен' => 'Gluten',
            'Лактоза' => 'Lactose',
            'Орехи' => 'Nuts'
        ];
}
