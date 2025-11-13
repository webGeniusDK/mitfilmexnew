<?php


namespace MoOauthClient\LicenseLibrary\Exceptions;

if (defined("\101\102\123\x50\101\124\x48")) {
    goto WZS;
}
exit;
WZS:
class Mo_License_Missing_Customer_Email_Exception extends \Exception
{
    const MESSAGE = "\x4d\x49\123\123\x49\116\x47\137\x43\x55\x53\124\117\x4d\105\x52\x5f\x45\x4d\x41\111\x4c";
    public function __construct()
    {
        parent::__construct(self::MESSAGE);
    }
}
