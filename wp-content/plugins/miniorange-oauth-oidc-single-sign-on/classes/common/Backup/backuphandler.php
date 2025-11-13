<?php


namespace MoOauthClient\Backup;

use MoOauthClient\App;
use MoOauthClient\Config;
class BackupHandler
{
    private $plugin_config;
    private $apps_list;
    public static function restore_settings($Sp = '')
    {
        if (!(!is_array($Sp) || empty($Sp))) {
            goto tB;
        }
        return false;
        tB:
        $Ui = false;
        $Dg = isset($Sp["\x70\154\165\x67\151\x6e\x5f\x63\157\156\146\151\x67"]) ? $Sp["\160\x6c\x75\147\x69\156\137\143\157\156\146\x69\147"] : false;
        $ii = isset($Sp["\141\160\160\137\x63\157\x6e\146\151\x67\163"]) ? $Sp["\141\x70\x70\x5f\x63\x6f\x6e\146\x69\147\163"] : false;
        if (!$Dg) {
            goto hc;
        }
        $Ui = self::restore_plugin_config($Dg);
        hc:
        if (!$ii) {
            goto a4;
        }
        return $Ui && self::restore_apps_config($ii);
        a4:
        return false;
    }
    private static function restore_plugin_config($Dg)
    {
        global $Qc;
        if (!empty($Dg)) {
            goto pj;
        }
        return false;
        pj:
        $vV = new Config($Dg);
        if (empty($vV)) {
            goto Qp;
        }
        $Qc->mo_oauth_client_update_option("\x6d\157\137\157\141\x75\x74\150\137\143\x6c\151\145\x6e\164\x5f\x63\x6f\156\146\x69\147", $vV);
        return true;
        Qp:
        return false;
    }
    private static function restore_apps_config($ii)
    {
        global $Qc;
        if (!(!is_array($ii) && empty($ii))) {
            goto kZ;
        }
        return false;
        kZ:
        $a4 = [];
        foreach ($ii as $wc => $Eu) {
            $ec = new App($Eu);
            $ec->set_app_name($wc);
            $a4[$wc] = $ec;
            KD:
        }
        nT:
        $Qc->mo_oauth_client_update_option("\x6d\x6f\137\x6f\x61\x75\x74\x68\137\x61\160\160\x73\137\154\151\163\164", $a4);
        return true;
    }
    public static function get_backup_json()
    {
        global $Qc;
        $yN = $Qc->export_plugin_config();
        return json_encode($yN, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }
}
