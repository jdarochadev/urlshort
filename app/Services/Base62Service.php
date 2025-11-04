<?php

namespace App\Services;

class Base62Service
{
    private string $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';

    public function encode(int $number): string
    {
        if ($number === 0) {
            return $this->characters[0];
        }

        $base = strlen($this->characters);
        $result = '';

        while ($number > 0) {
            $remainder = $number % $base;
            $result = $this->characters[$remainder] . $result;
            $number = (int) ($number / $base);
        }

        return $result;
    }

    public function decode(string $string): int
    {
        $base = strlen($this->characters);
        $length = strlen($string);
        $number = 0;

        for ($i = 0; $i < $length; $i++) {
            $char = $string[$i];
            $position = strpos($this->characters, $char);
            $number = $number * $base + $position;
        }

        return $number;
    }
}
