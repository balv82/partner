<?php

namespace App\Util;

class CodeGenerator
{
    const CHARS = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R',
        'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

    public static function generate1(int $length): string
    {
        $result = '';
        $count = 36;
        for($i=0; $i<$length; $i++) {
            $result .= self::CHARS[mt_rand(0, $count-1)];
        }
        return $result;
    }

    public static function generate2(int $length1, int $length2 = 0)
    {
        if ($length2 === 0) {
            $length2 = $length1;
        }
        return self::generate1($length1) . '-' . self::generate1($length2);
    }
}