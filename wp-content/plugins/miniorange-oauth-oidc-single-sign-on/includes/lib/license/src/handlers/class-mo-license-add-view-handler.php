<?php


namespace MoOauthClient\LicenseLibrary\Handlers;

use MoOauthClient\LicenseLibrary\Classes\Mo_License_Constants;
use MoOauthClient\LicenseLibrary\Classes\Mo_License_Library;
use MoOauthClient\LicenseLibrary\Mo_License_Config;
use MoOauthClient\LicenseLibrary\Mo_License_Service;
use MoOauthClient\LicenseLibrary\Views\Mo_License_Notice_Views;
if (defined("\x41\x42\123\x50\101\x54\110")) {
    goto rqG;
}
exit;
rqG:
class Mo_License_Add_View_Handler
{
    private $license_views;
    public function __construct($xxB)
    {
        $this->license_views = $xxB;
    }
    public function add_admin_license_notice()
    {
        if (!(Mo_License_Service::is_customer_license_verified() && current_user_can("\x6d\x61\156\x61\147\145\137\x6f\x70\164\151\x6f\x6e\x73"))) {
            goto Jc6;
        }
        $tZt = $this->license_views->get_license_notice();
        echo $tZt;
        Jc6:
    }
    public function add_dashboard_license_widget()
    {
        if (!(Mo_License_Service::is_customer_license_verified() && current_user_can("\x6d\141\x6e\x61\147\x65\137\x6f\x70\x74\151\157\x6e\163"))) {
            goto dbo;
        }
        global $wp_meta_boxes;
        wp_add_dashboard_widget(Mo_License_Constants::DASHBOARD_WIDGET_ID, Mo_License_Config::PLUGIN_NAME, array($this->license_views, "\144\x69\x73\160\x6c\141\171\x5f\x64\x61\x73\x68\142\157\x61\x72\x64\x5f\167\151\x64\147\145\x74"));
        $LcH = "\144\141\163\150\142\157\x61\x72\144";
        if (!("\x6e\x65\x74\x77\157\x72\x6b" === Mo_License_Library::$environment_type)) {
            goto SiH;
        }
        $LcH = "\x64\x61\x73\x68\x62\157\141\162\x64\x2d\x6e\145\164\167\x6f\162\153";
        SiH:
        $HPf = $wp_meta_boxes[$LcH]["\156\157\162\x6d\141\x6c"]["\143\x6f\x72\x65"];
        $qab = array(Mo_License_Constants::DASHBOARD_WIDGET_ID => $HPf[Mo_License_Constants::DASHBOARD_WIDGET_ID]);
        unset($HPf[Mo_License_Constants::DASHBOARD_WIDGET_ID]);
        $HPf = !empty($HPf) ? $HPf : array();
        $id0 = array_merge($qab, $HPf);
        $wp_meta_boxes[$LcH]["\156\x6f\x72\x6d\x61\154"]["\143\157\x72\145"] = $id0;
        dbo:
    }
    public function add_plugin_license_scripts()
    {
        wp_enqueue_style("\x6d\157\137\157\141\x75\164\150\x5f\x6c\151\143\145\x6e\x73\x65\137\166\151\x65\x77\x5f\163\164\171\154\145", MO_OAUTH_LICENSE_LIBRARY_PATH . "\166\x69\x65\x77\163\57\151\156\143\x6c\x75\144\145\163\x2f\143\x73\163\57\154\151\143\x65\156\x73\x65\x2d\x76\151\145\167\x73\x2d\163\x74\171\154\145\x2e\143\x73\x73", array(), Mo_License_Constants::VERSION);
    }
}
