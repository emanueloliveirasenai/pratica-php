<?php

final class Validador{
    public static function parse_num($val) : ?float{
        $s = trim($val);
        $s = str_replace(',', '.', $s);
        if( !preg_match('/^\s*[+-]?\d+(?:[\.,]\d+)?\s*$/', $s)){
            return null;
        }
        return floatval($s);
    }
}