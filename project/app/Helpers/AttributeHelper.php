<?php

namespace App\Helpers;

class AttributeHelper
{
    public static function array_has_dupes($array)
    {
        return count($array) !== count(self::array_iunique($array));
    }

    public static function array_iunique($array)
    {
        return array_intersect_key(
            $array,
            array_unique(array_map("mb_strtolower", $array))
        );
    }
}
