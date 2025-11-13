<?php


abstract class MoOAuthClientBasicEnum
{
    private static $constCacheArray = NULL;
    public static function getConstants()
    {
        if (!(self::$constCacheArray == NULL)) {
            goto pAa;
        }
        self::$constCacheArray = [];
        pAa:
        $GDv = get_called_class();
        if (array_key_exists($GDv, self::$constCacheArray)) {
            goto ox8;
        }
        $PqG = new ReflectionClass($GDv);
        self::$constCacheArray[$GDv] = $PqG->getConstants();
        ox8:
        return self::$constCacheArray[$GDv];
    }
    public static function isValidName($ee, $uEA = false)
    {
        $J3s = self::getConstants();
        if (!$uEA) {
            goto z8m;
        }
        return array_key_exists($ee, $J3s);
        z8m:
        $F6 = array_map("\163\164\x72\x74\157\154\157\167\145\x72", array_keys($J3s));
        return in_array(strtolower($ee), $F6);
    }
    public static function isValidValue($Vs, $uEA = true)
    {
        $NC = array_values(self::getConstants());
        return in_array($Vs, $NC, $uEA);
    }
}
