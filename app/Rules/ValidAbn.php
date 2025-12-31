<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidAbn implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Check if value is numeric and has exactly 11 digits
        if (!ctype_digit($value) || strlen($value) !== 11) {
            $fail('The :attribute must be an 11-digit number.');
            return;
        }

        // ABN validation algorithm
        $weights = [10, 1, 3, 5, 7, 9, 11, 13, 15, 17, 19];
        $digits  = array_map('intval', str_split($value));
        
        // Subtract 1 from the first digit
        $digits[0] -= 1;

        // Calculate weighted sum
        $sum = 0;
        foreach ($weights as $i => $weight) {
            $sum += $digits[$i] * $weight;
        }

        // Check if sum is divisible by 89
        if ($sum % 89 !== 0) {
            $fail('The :attribute is not a valid ABN.');
        }
    }
}
