<?php


namespace MoOauthClient\LicenseLibrary\Classes;

use MoOauthClient\LicenseLibrary\Handlers\Mo_License_Actions_Handler;
use MoOauthClient\LicenseLibrary\Mo_License_Config;
use MoOauthClient\LicenseLibrary\Utils\Mo_License_Actions_Utility;
if (defined("\101\102\123\120\x41\124\x48")) {
    goto Wdi;
}
exit;
Wdi:
class Mo_License_Actions
{
    private $license_action_handler;
    public function __construct($rrg)
    {
        $this->license_action_handler = $rrg;
        $this->add_license_actions();
    }
    public function add_license_actions()
    {
        add_action("\151\x6e\x69\x74", array($this->license_action_handler, "\x72\165\156\x5f\x6c\x69\x63\x65\156\163\x65\x5f\143\x72\157\156"));
        add_action("\x61\144\x6d\151\x6e\x5f\x69\x6e\151\164", array($this->license_action_handler, "\x64\151\163\155\x69\163\x73\137\x61\x64\x6d\x69\156\137\x6c\151\x63\x65\156\x73\145\x5f\156\x6f\x74\x69\x63\x65"));
        add_action("\x61\x64\155\151\x6e\137\151\156\x69\164", array($this->license_action_handler, "\x72\145\146\x72\145\x73\150\x5f\x61\144\x6d\x69\x6e\x5f\167\x69\x64\147\x65\164\x5f\x65\x78\160\151\x72\171"));
    }
}
