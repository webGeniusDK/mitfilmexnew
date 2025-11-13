<?php


namespace MoOauthClient\LicenseLibrary\Exceptions;

if (defined("\x41\x42\x53\120\101\x54\x48")) {
    goto IAp;
}
exit;
IAp:
class Mo_License_Unknown_Error_Exception extends \Exception
{
    const MESSAGE = "\x55\116\x4b\x4e\117\x57\116\x5f\105\x52\x52\117\122";
    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}
