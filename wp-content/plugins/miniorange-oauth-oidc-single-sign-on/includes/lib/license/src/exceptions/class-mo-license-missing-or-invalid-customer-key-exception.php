<?php


namespace MoOauthClient\LicenseLibrary\Exceptions;

if (defined("\x41\102\123\120\101\x54\110")) {
    goto tsu;
}
exit;
tsu:
class Mo_License_Missing_Or_Invalid_Customer_Key_Exception extends \Exception
{
    const MESSAGE = "\115\x49\x53\x53\111\x4e\107\x5f\117\122\137\111\116\x56\x41\x4c\x49\x44\x5f\x43\125\123\124\117\115\x45\x52\x5f\113\x45\x59";
    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}
