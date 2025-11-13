<?php


namespace MoOauthClient\LicenseLibrary\Exceptions;

if (defined("\x41\102\123\120\x41\124\110")) {
    goto iQi;
}
exit;
iQi:
class Mo_License_Missing_License_Key_Exception extends \Exception
{
    const MESSAGE = "\115\111\x53\x53\111\x4e\x47\x5f\114\111\x43\x45\x4e\x53\x45\x5f\x4b\105\131";
    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}
