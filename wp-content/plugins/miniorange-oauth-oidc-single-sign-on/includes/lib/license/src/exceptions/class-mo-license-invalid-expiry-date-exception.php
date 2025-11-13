<?php


namespace MoOauthClient\LicenseLibrary\Exceptions;

if (defined("\101\102\x53\120\101\x54\110")) {
    goto MAl;
}
exit;
MAl:
class Mo_License_Invalid_Expiry_Date_Exception extends \Exception
{
    const MESSAGE = "\115\x49\123\123\x49\116\107\x5f\x4f\122\x5f\111\116\x56\x41\x4c\x49\104\137\105\130\120\x49\122\131\x5f\x44\x41\x54\x45";
    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}
