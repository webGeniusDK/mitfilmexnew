<?php


use MoOauthClient\MO_Oauth_Debug;
function mo_oauth_client_auto_redirect_external_after_wp_logout($Ec)
{
    MO_Oauth_Debug::mo_oauth_log("\111\x6e\x73\151\x64\145\x20\x77\160\40\154\x6f\x67\x6f\165\x74");
    global $Qc;
    $vV = $Qc->get_plugin_config();
    if (!has_action("\155\x6f\137\157\x61\x75\164\x68\x5f\144\145\163\x74\162\157\171\x5f\x74\x6f\x6b\145\x6e\137\x63\157\157\x6b\151\145")) {
        goto S5I;
    }
    do_action("\x6d\x6f\x5f\157\x61\165\x74\150\137\x64\145\x73\164\x72\x6f\x79\137\164\x6f\x6b\145\156\137\x63\157\x6f\x6b\151\145");
    S5I:
    if (!isset($_COOKIE["\x74\x65\x73\164\137\x63\157\157\x6b\x69\145"])) {
        goto idL;
    }
    setcookie("\x74\x65\163\164\137\x63\x6f\157\153\151\145", '', time() - 3600, "\x2f");
    unset($_COOKIE["\x74\x65\163\164\137\x63\x6f\x6f\x6b\151\x65"]);
    idL:
    if (!(!empty($vV->get_config("\x61\x66\164\x65\162\x5f\x6c\157\x67\x6f\x75\x74\137\x75\x72\154")) && (isset($_COOKIE["\155\157\x5f\157\x61\x75\x74\x68\x5f\154\x6f\x67\151\156\137\141\x70\160\137\x73\x65\163\x73\151\x6f\x6e"]) && $_COOKIE["\155\x6f\x5f\x6f\141\x75\x74\150\x5f\x6c\x6f\x67\x69\156\137\141\x70\160\x5f\163\145\163\x73\x69\x6f\x6e"] != "\156\157\156\x65"))) {
        goto Qkh;
    }
    $user = get_userdata($Ec);
    $X1 = $vV->get_config("\141\146\164\145\162\x5f\x6c\157\x67\157\x75\164\x5f\165\x72\154");
    MO_Oauth_Debug::mo_oauth_log("\x75\x73\145\162\40\x3d\x3d\x3e\x20");
    MO_Oauth_Debug::mo_oauth_log($Ec);
    $GI = get_user_meta($Ec, "\155\x6f\x5f\x6f\141\165\164\150\x5f\x63\x6c\x69\145\156\x74\x5f\x6c\141\163\164\137\151\x64\137\164\157\153\x65\156", true);
    MO_Oauth_Debug::mo_oauth_log("\151\144\40\x74\157\153\145\x6e\x20\x3d\75\x3e\x20");
    MO_Oauth_Debug::mo_oauth_log($GI);
    $X1 = str_replace("\43\x23\151\x64\x5f\164\157\x6b\145\x6e\43\43", $GI, $X1);
    $X1 = str_replace("\43\x23\x6d\157\x5f\x70\x6f\x73\x74\137\x6c\x6f\147\x6f\x75\x74\x5f\165\162\x69\43\x23", site_url(), $X1);
    do_action("\x6d\157\137\x6f\x61\165\164\150\x5f\x72\x65\144\151\x72\145\143\164\x5f\x6f\141\x75\x74\x68\x5f\x75\x73\x65\162\x73", $user, $X1);
    setcookie("\155\157\137\157\x61\x75\x74\150\137\x6c\x6f\x67\x69\156\x5f\141\160\x70\x5f\x73\145\x73\163\151\157\x6e", "\156\x6f\156\x65", null, "\57", '', true, true);
    MO_Oauth_Debug::mo_oauth_log("\122\x65\144\x69\162\x65\x63\164\x20\125\x52\114\x20\141\146\x74\x65\162\40\x6c\x6f\x67\157\x75\x74\72\x20" . $X1);
    wp_redirect($X1);
    exit;
    Qkh:
}
function mo_oauth_client_auto_redirect_external_after_logout($a1, $gj, $user)
{
    MO_Oauth_Debug::mo_oauth_log("\111\156\x73\x69\x64\x65\x20\x6c\157\147\157\165\164\x20\x72\x65\x64\151\162\x65\143\164");
    $Qc = new \MoOauthClient\Standard\MOUtils();
    $vV = $Qc->get_plugin_config();
    if (!(!empty($vV->get_config("\x61\146\x74\145\x72\137\154\x6f\147\x6f\165\164\137\x75\162\154")) && (isset($_COOKIE["\155\x6f\137\157\x61\x75\164\150\137\x6c\x6f\147\151\x6e\137\141\160\160\137\x73\145\x73\x73\x69\157\x6e"]) && $_COOKIE["\x6d\157\137\x6f\x61\x75\x74\150\x5f\x6c\157\x67\151\156\x5f\141\x70\160\137\163\x65\x73\163\151\x6f\x6e"] != "\156\x6f\156\x65"))) {
        goto j8S;
    }
    $X1 = $vV->get_config("\x61\146\x74\145\x72\x5f\x6c\x6f\x67\x6f\165\164\x5f\165\162\x6c");
    $Ec = $user->ID;
    $GI = get_user_meta($Ec, "\x6d\x6f\137\157\x61\165\x74\150\x5f\143\x6c\151\145\x6e\x74\x5f\154\x61\163\x74\x5f\151\x64\x5f\164\x6f\153\145\156", true);
    $X1 = str_replace("\x23\x23\x69\144\x5f\x74\157\153\145\x6e\x23\43", $GI, $X1);
    $X1 = str_replace("\x23\x23\x6d\157\137\160\x6f\163\164\137\154\x6f\147\x6f\x75\x74\x5f\165\x72\151\x23\43", site_url(), $X1);
    do_action("\155\x6f\x5f\157\141\165\x74\x68\137\162\x65\x64\x69\162\145\143\x74\x5f\x6f\141\x75\164\150\x5f\165\x73\145\x72\x73", $user, $X1);
    setcookie("\x6d\x6f\137\x6f\x61\165\x74\150\137\154\x6f\147\x69\x6e\137\x61\160\160\x5f\163\145\163\x73\151\157\156", "\x6e\x6f\156\145", null, "\57", '', true, true);
    wp_redirect($X1);
    exit;
    j8S:
    return $a1;
}
add_filter("\x77\160\137\x6c\x6f\147\x6f\165\164", "\x6d\157\137\157\x61\165\x74\150\137\143\x6c\151\x65\156\164\137\x61\x75\x74\157\137\x72\x65\x64\x69\x72\145\x63\164\137\x65\x78\164\x65\x72\x6e\x61\x6c\137\x61\x66\x74\145\162\137\x77\160\137\x6c\x6f\147\157\165\164", 10, 1);
add_filter("\x6c\157\147\157\165\164\x5f\162\145\x64\x69\x72\145\x63\x74", "\155\157\137\157\x61\x75\x74\x68\137\143\x6c\x69\x65\x6e\x74\137\141\x75\164\157\x5f\x72\x65\144\x69\162\x65\x63\164\137\145\x78\164\x65\162\156\141\154\x5f\x61\x66\x74\x65\x72\x5f\154\x6f\x67\x6f\x75\164", 10, 3);
