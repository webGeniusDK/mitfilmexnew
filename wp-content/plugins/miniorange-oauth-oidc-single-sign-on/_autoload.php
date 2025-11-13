<?php


if (defined("\x41\x42\x53\120\x41\124\110")) {
    goto u1g;
}
exit;
u1g:
define("\x4d\x4f\103\x5f\104\x49\122", plugin_dir_path(__FILE__));
define("\115\117\103\137\x55\122\114", plugin_dir_url(__FILE__));
define("\x4d\x4f\137\125\111\x44", "\x44\106\x38\x56\x4b\112\117\65\x46\x44\x48\x5a\x41\x52\x42\x52\65\132\104\123\x32\126\65\112\x36\x36\x55\x32\x4e\104\122");
define("\115\x4f\137\117\x41\125\124\x48\137\103\114\x49\x45\x4e\124\x5f\120\x4c\x55\x47\111\x4e\x5f\104\111\x52", plugin_dir_path(__FILE__));
require_once MOC_DIR . "\151\x6e\x63\154\x75\x64\145\163\57\x6c\x69\142\57\155\x6f\x2d\x6f\160\164\151\x6f\x6e\x73\55\145\156\165\155\x2e\x70\x68\160";
define( "\126\x45\x52\x53\111\117\116", MoOauthClientVersionTypes::MO_PREMIUM_VERSION );
mo_oauth_include_file(MOC_DIR . "\57\x63\x6c\141\x73\163\x65\163\57\143\x6f\155\x6d\157\x6e");
mo_oauth_include_file(MOC_DIR . "\57\143\x6c\x61\x73\163\x65\163\57\106\162\x65\x65");
mo_oauth_include_file(MOC_DIR . "\x2f\143\x6c\141\163\x73\x65\x73\x2f\x53\164\141\x6e\144\141\x72\x64");
mo_oauth_include_file(MOC_DIR . "\x2f\143\154\x61\x73\x73\145\163\57\x50\x72\145\x6d\151\x75\x6d");
mo_oauth_include_file(MOC_DIR . "\x2f\x63\154\141\163\163\145\163\x2f\105\x6e\164\145\x72\160\x72\151\163\x65");
function mo_oauth_get_dir_contents($XZG, &$MS = array())
{
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($XZG, RecursiveDirectoryIterator::KEY_AS_PATHNAME), RecursiveIteratorIterator::CHILD_FIRST) as $vY => $PEM) {
        if (!($PEM->isFile() && $PEM->isReadable())) {
            goto Duo;
        }
        $MS[$vY] = realpath($PEM->getPathname());
        Duo:
        TYV:
    }
    TcL:
    return $MS;
}
function mo_oauth_get_sorted_files($XZG)
{
    $k7t = mo_oauth_get_dir_contents($XZG);
    $iru = array();
    $XoQ = array();
    foreach ($k7t as $vY => $JIT) {
        if (!(strpos($JIT, "\56\160\150\160") !== false)) {
            goto mtX;
        }
        if (strpos($JIT, "\x49\x6e\164\145\x72\146\x61\143\x65") !== false) {
            goto buq;
        }
        $XoQ[$vY] = $JIT;
        goto MW6;
        buq:
        $iru[$vY] = $JIT;
        MW6:
        mtX:
        bun:
    }
    N68:
    return array("\x69\156\x74\145\x72\146\141\143\145\x73" => $iru, "\143\x6c\141\x73\x73\x65\x73" => $XoQ);
}
function mo_oauth_include_file($XZG)
{
    if (is_dir($XZG)) {
        goto J5o;
    }
    return;
    J5o:
    $XZG = mo_oauth_sane_dir_path($XZG);
    $aAs = realpath($XZG);
    if (!(false !== $aAs && !is_dir($XZG))) {
        goto H5L;
    }
    return;
    H5L:
    $u7M = mo_oauth_get_sorted_files($XZG);
    mo_oauth_require_all($u7M["\151\156\164\145\162\x66\141\143\x65\163"]);
    mo_oauth_require_all($u7M["\143\154\x61\163\163\145\x73"]);
}
function mo_oauth_require_all($k7t)
{
    foreach ($k7t as $vY => $JIT) {
        require_once $JIT;
        R1i:
    }
    euX:
}
function mo_oauth_is_valid_file($mF)
{
    return '' !== $mF && "\56" !== $mF && "\x2e\56" !== $mF;
}
function mo_oauth_get_valid_html($Kl = array())
{
    $sM = array("\x73\164\x72\157\156\147" => array(), "\x65\155" => array(), "\142" => array(), "\x69" => array(), "\x61" => array("\x68\x72\145\146" => array(), "\x74\x61\x72\x67\x65\164" => array()));
    if (empty($Kl)) {
        goto Had;
    }
    return array_merge($Kl, $sM);
    Had:
    return $sM;
}
function mo_oauth_get_version_number()
{
    $jnI = get_file_data(MOC_DIR . "\57\155\157\x5f\157\141\x75\164\x68\137\163\145\x74\164\151\x6e\x67\163\x2e\160\x68\160", ["\x56\145\x72\x73\151\x6f\156"], "\160\154\165\147\x69\156");
    $iIi = isset($jnI[0]) ? $jnI[0] : '';
    return $iIi;
}
function mo_oauth_sane_dir_path($XZG)
{
    return str_replace("\x2f", DIRECTORY_SEPARATOR, $XZG);
}
if (!function_exists("\155\157\x5f\x6f\x61\x75\x74\x68\137\151\x73\x5f\162\145\x73\x74")) {
    function mo_oauth_is_rest()
    {
        $Ek = rest_get_url_prefix();
        if (!(defined("\122\x45\x53\124\137\122\105\121\x55\x45\123\x54") && REST_REQUEST || isset($_GET["\x72\x65\x73\164\x5f\x72\157\165\x74\x65"]) && strpos(trim(sanitize_text_field(wp_unslash($_GET["\x72\145\163\x74\x5f\162\x6f\165\164\x65"])), "\134\x2f"), $Ek, 0) === 0)) {
            goto yPE;
        }
        return true;
        yPE:
        global $RAC;
        if (!($RAC === null)) {
            goto c6y;
        }
        $RAC = new WP_Rewrite();
        c6y:
        $rQR = wp_parse_url(trailingslashit(rest_url()));
        $F2 = wp_parse_url(add_query_arg(array()));
        return strpos($F2["\160\141\164\x68"], $rQR["\x70\x61\164\150"], 0) === 0;
    }
}
