<?php


namespace MoOauthClient\LicenseLibrary\Exceptions;

if (defined("\x41\102\123\x50\x41\x54\110")) {
    goto jzf;
}
exit;
jzf:
class Mo_License_Grace_Expired_Exception extends \Exception
{
    const MESSAGE = "\114\111\103\105\116\x53\x45\x5f\x47\x52\101\103\105\x5f\105\x58\x50\x49\122\x45\104";
    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}
