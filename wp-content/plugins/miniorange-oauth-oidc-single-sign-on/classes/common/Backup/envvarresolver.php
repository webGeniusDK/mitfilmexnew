<?php


namespace MoOauthClient\Backup;

use MoOauthClient\App;
class EnvVarResolver
{
    public static function resolve_var($Rf, $Vs)
    {
        switch ($Rf) {
            case "\155\x6f\x5f\x6f\x61\x75\x74\x68\137\141\160\x70\163\x5f\x6c\x69\x73\x74":
                $Vs = self::resolve_apps_list($Vs);
                goto i4;
            default:
                goto i4;
        }
        Xw:
        i4:
        return $Vs;
    }
    private static function resolve_apps_list($Vs)
    {
        if (!is_array($Vs)) {
            goto Xt;
        }
        return $Vs;
        Xt:
        $Vs = json_decode($Vs, true);
        if (!(json_last_error() !== JSON_ERROR_NONE)) {
            goto G_;
        }
        return [];
        G_:
        $OA = [];
        foreach ($Vs as $wc => $Eu) {
            if (!$Eu instanceof App) {
                goto Af;
            }
            $OA[$wc] = $Eu;
            goto d1;
            Af:
            if (!(!isset($Eu["\x63\x6c\x69\145\156\164\137\x69\144"]) || empty($Eu["\143\154\x69\145\x6e\164\137\x69\144"]))) {
                goto nG;
            }
            $Eu["\x63\x6c\151\x65\x6e\x74\x5f\151\144"] = isset($Eu["\x63\x6c\151\x65\156\x74\x69\144"]) ? $Eu["\x63\154\151\x65\x6e\164\x69\x64"] : '';
            nG:
            if (!(!isset($Eu["\x63\x6c\x69\x65\x6e\164\x5f\163\x65\x63\x72\x65\x74"]) || empty($Eu["\143\x6c\151\145\156\x74\x5f\163\145\x63\x72\x65\x74"]))) {
                goto dS;
            }
            $Eu["\x63\x6c\151\x65\x6e\164\137\163\145\143\x72\x65\164"] = isset($Eu["\x63\154\x69\145\x6e\x74\x73\x65\x63\162\x65\164"]) ? $Eu["\x63\x6c\x69\x65\156\x74\163\x65\x63\x72\x65\164"] : '';
            dS:
            unset($Eu["\x63\154\151\145\156\164\x69\x64"]);
            unset($Eu["\143\x6c\151\145\x6e\164\163\x65\143\x72\145\164"]);
            $ec = new App();
            $ec->migrate_app($Eu, $wc);
            $OA[$wc] = $ec;
            d1:
        }
        r3:
        return $OA;
    }
}
