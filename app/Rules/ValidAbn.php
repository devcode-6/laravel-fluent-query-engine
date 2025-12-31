<?php

namespace App\Rules;

class ValidAbn {
    public function passes($attribute, $value): bool
    {
        if (!ctype_digit($value) || strlen($value) !== 11) {
            return false;
        }

        $weights = [10,1,3,5,7,9,11,13,15,17,19];
        $digits  = array_map('intval', str_split($value));
        $digits[0] -= 1;

        $sum = 0;
        foreach ($weights as $i => $weight) {
            $sum += $digits[$i] * $weight;
        }

        return $sum % 89 === 0;
    }
}