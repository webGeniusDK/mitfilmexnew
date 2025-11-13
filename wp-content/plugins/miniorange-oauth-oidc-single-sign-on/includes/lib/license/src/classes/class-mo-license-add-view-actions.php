<?php


namespace MoOauthClient\LicenseLibrary\Classes;

use MoOauthClient\LicenseLibrary\Handlers\Mo_License_Add_View_Handler;
use MoOauthClient\LicenseLibrary\Mo_License_Config;
use MoOauthClient\LicenseLibrary\Utils\Mo_License_Actions_Utility;
if (defined("\x41\x42\123\x50\101\124\x48")) {
    goto Wnb;
}
exit;
Wnb:
class Mo_License_Add_View_Actions
{
    private $license_add_view_handler;
    public function __construct($xYy)
    {
        $this->license_add_view_handler = $xYy;
        $this->add_license_views();
    }
    public function add_license_views()
    {
        add_action("\x61\144\155\x69\x6e\137\x65\156\161\165\145\165\x65\x5f\163\x63\x72\151\x70\164\x73", array($this->license_add_view_handler, "\141\144\x64\x5f\x70\x6c\165\x67\151\x6e\137\x6c\x69\143\x65\x6e\x73\x65\x5f\x73\143\162\151\x70\x74\x73"));
        add_action(Mo_License_Actions_Utility::get_current_environment_hook_name("\141\144\x6d\x69\x6e\137\x6e\x6f\x74\151\x63\145"), array($this->license_add_view_handler, "\x61\x64\x64\137\141\x64\155\151\x6e\137\154\x69\x63\145\156\x73\145\137\156\x6f\164\151\x63\x65"));
        if (!Mo_License_Config::ADD_DASHBOARD_WIDGET) {
            goto ivp;
        }
        add_action(Mo_License_Actions_Utility::get_current_environment_hook_name("\144\141\163\x68\142\x6f\x61\x72\x64\137\x77\x69\144\147\x65\164"), array($this->license_add_view_handler, "\x61\x64\144\137\144\x61\163\150\x62\157\x61\x72\x64\137\154\151\x63\145\x6e\163\x65\137\x77\x69\144\147\145\164"));
        ivp:
    }
}
