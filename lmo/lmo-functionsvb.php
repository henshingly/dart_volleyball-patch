<?php
/** Liga Manager Online 4
  *
  * https://github.com/henshingly/lmo_php8/
  *
  * This program is free software; you can redistribute it and/or
  * modify it under the terms of the GNU General Public License as
  * published by the Free Software Foundation; either version 2 of
  * the License, or (at your option) any later version.
  *
  * This program is distributed in the hope that it will be useful,
  * but WITHOUT ANY WARRANTY; without even the implied warranty of
  * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU
  * General Public License for more details.
  *
  * REMOVING OR CHANGING THE COPYRIGHT NOTICES IS NOT ALLOWED!
  *
  */

//take a look at the example ligue the hack is delivered with
// Volleyball mode is switched on by naming liga like "Volleyball*"
//No changes where made in the database, therefore
//results must be entered in the lmo notes as follwos: "note xyz (25:10 ...), so please enter carefully :-)
//NB: set points are calculated automatically and stored !! if not manually entered !!
//You can enter the sum of the ballpoints, then you have to enter the setpoints
//The old calculation method can be used if you change in "Basic Values/Match System/After regular end" the won-points from 3 to 2.
//"Volleyball Season XY -X = 3:0 ...0:3 maximized info
//"Volleyball Season XY -M = 3P..0P  middle sized info
//"Volleyball Season XY = 3P..0P     short sized info
//"Volleyball Season XY -O = old sort order with Diff. instead of Quot.

define('VB_MAX_RATIO', 9999999);
define('VB_FACTOR', 10000);
$vb_version = "<acronym title='Volleyball Patch sponsored by Berliner VV (https://berliner-vv.de/), updated by Henshingly - Version 1.02'>vb1.02</acronym>";
$vb_tab_old    = false;
$vb_tab_mid    = false;
$vb_tab_max    = false;
$vb_setratio   = [];
$vb_pointratio = [];
$vb_set30      = [];
$vb_set31      = [];
$vb_set32      = [];
$vb_set23      = [];
$vb_set13      = [];
$vb_set03      = [];
$vb_ppoints    = [];
$vb_mpoints    = [];

//dynamic replacement for "hardCopy" in the original code
function getTeamNumber($tab)
{
    return  intval(substr($tab, -7));
}

// Names that mark a league as a volleyball league (matched case-insensitively):
// the fixed word "Volleyball" plus the word from the language file (number 2000),
// also without a trailing explanation in brackets, e.g. "Volleyball (Odbojka)".
function getVolleyballNamesVB()
{
    global $text;
    $names = ['Volleyball'];
    if (isset($text[2000]) && trim($text[2000]) != '') {
        $langname = trim($text[2000]);
        $names[] = $langname;
        $bracket = strpos($langname, '(');
        if ($bracket !== false && trim(substr($langname, 0, $bracket)) != '') {
            $names[] = trim(substr($langname, 0, $bracket));
        }
    }
    return array_unique($names);
}

function isLeagueVB()
{
    global $titel, $ligaType;
    if (isset($ligaType) && strtolower(trim($ligaType)) == 'volleyball') {
        return true;
    }
    $leaguename = isset($titel) ? (string)$titel : '';
    foreach (getVolleyballNamesVB() as $name) {
        $found = function_exists('mb_stripos') ? mb_stripos($leaguename, $name, 0, 'UTF-8') : stripos($leaguename, $name);
        if ($found !== false) {
            return true;
        }
    }
    return false;
}

// Number of sets a team has to win (3 = best of 5, 2 = best of 3). Default is 3.
function getWinSetsVB()
{
    global $vbWinSets;
    return (isset($vbWinSets) && $vbWinSets == 2) ? 2 : 3;
}

// Column headings of the result classes in the full table
function getSetHeadersVB()
{
    if (getWinSetsVB() == 2) {
        return ['2:0', '2:1', '1:2', '0:2'];
    }
    return ['3:0', '3:1', '3:2', '2:3', '1:3', '0:3'];
}

// Number of teams per result class in the full table for team $i
function getSetValuesVB($i)
{
    global $vb_set30, $vb_set31, $vb_set32, $vb_set23, $vb_set13, $vb_set03;
    if (getWinSetsVB() == 2) {
        return [$vb_set30[$i], $vb_set32[$i], $vb_set23[$i], $vb_set03[$i]];
    }
    return [$vb_set30[$i], $vb_set31[$i], $vb_set32[$i], $vb_set23[$i], $vb_set13[$i], $vb_set03[$i]];
}

function setTabWidthVB(&$gesamtbreite)
{
    global $vb_tab_mid, $vb_tab_max;
    if (isLeagueVB() == true) {
        $gesamtbreite += 2; // Volleyball
        if ($vb_tab_mid == true) {
            $vb_tab_max = false;
        }
        if ($vb_tab_mid == true) {
            $gesamtbreite += 5;
        } else {
            if ($vb_tab_max == true) {
                $gesamtbreite += count(getSetHeadersVB());
            }
        }
    }
}

// Table options from the league name (needed for old league files without extra options):
// " -S" (no function any more, only removed from the title), " -O" old sort order, " -X" full table, " -M" middle sized table.
// A suffix counts only as a separate word (end of name or followed by a space),
// upper and lower case are accepted. The suffixes are removed from the title.
function setOptionsVB(&$output_titel)
{
    global $vb_tab_max, $vb_tab_mid, $vb_tab_old;
    if (isLeagueVB() == true) {
        $vb_tab_old = false;
        $vb_tab_max = false;
        $vb_tab_mid = false;
        if (preg_match_all('/ -([OSXM])(?= |$)/i', $output_titel, $matches, PREG_OFFSET_CAPTURE)) {
            $letters = array_map('strtoupper', array_column($matches[1], 0));
            $vb_tab_old = in_array('O', $letters, true);
            $vb_tab_max = in_array('X', $letters, true);
            $vb_tab_mid = in_array('M', $letters, true);
            $output_titel = substr($output_titel, 0, $matches[0][0][1]);
        }
        applyTableModeVB();
    }
}

// Von Besuchern waehlbare Tabellendarstellung (kurz/mittel/vollstaendig),
// analog zur Tabellendarstellungs-Auswahl auf der LMOnext-Seite.
// Ueberschreibt die statische, ueber Titel-Suffixe (-X/-M) konfigurierte
// Voreinstellung, sobald der Besucher aktiv eine Ansicht waehlt.
function applyTableModeVB()
{
    global $vb_tab_max, $vb_tab_mid;
    $valid_modes = ['short', 'medium', 'long'];
    if (isset($_GET['tmode']) && in_array($_GET['tmode'], $valid_modes, true)) {
        $_SESSION['vb_tmode'] = $_GET['tmode'];
    }
    if (isset($_SESSION['vb_tmode']) && in_array($_SESSION['vb_tmode'], $valid_modes, true)) {
        switch ($_SESSION['vb_tmode']) {
            case 'short':
                $vb_tab_max = false;
                $vb_tab_mid = false;
                break;
            case 'medium':
                $vb_tab_max = false;
                $vb_tab_mid = true;
                break;
            case 'long':
                $vb_tab_max = true;
                $vb_tab_mid = false;
                break;
        }
    }
}

// Liefert den aktuell aktiven Tabellendarstellungs-Modus als String,
// zur Anzeige des Selektors unterhalb der Tabelle.
function getTableModeVB()
{
    global $vb_tab_max, $vb_tab_mid;
    if ($vb_tab_mid == true) {
        return 'medium';
    }
    if ($vb_tab_max == true) {
        return 'long';
    }
    return 'short';
}

function insertArraysVB(&$array, $anzteams)
{
    global $vb_ppoints, $vb_mpoints,
    $vb_setratio, $vb_pointratio,
    $vb_set30, $vb_set31, $vb_set32, $vb_set23, $vb_set13, $vb_set03;

    if (isLeagueVB() == true) {
        $vb_ppoints = array_pad($array, $anzteams + 1, '0');
        $vb_mpoints = array_pad($array, $anzteams + 1, '0');
        $vb_setratio = array_pad($array, $anzteams + 1, '0');
        $vb_pointratio = array_pad($array, $anzteams + 1, '0');
        $vb_set30 = array_pad($array, $anzteams + 1, '0');
        $vb_set31 = array_pad($array, $anzteams + 1, '0');
        $vb_set32 = array_pad($array, $anzteams + 1, '0');
        $vb_set23 = array_pad($array, $anzteams + 1, '0');
        $vb_set13 = array_pad($array, $anzteams + 1, '0');
        $vb_set03 = array_pad($array, $anzteams + 1, '0');
    }
}

function calcFileResultsVB($mnote, &$goala, &$goalb, &$msieg)
{
    if (isLeagueVB() == true) {
        $pointplus  = 0;
        $pointminus = 0;
        $setplus    = 0;
        $setminus   = 0;
        $error      = false;
        if (getPointsFromCommentVB($mnote, $pointplus, $pointminus, $setplus, $setminus, $error) == true) {
            if (($setplus + $setminus) > 1) { //there must be a minimum of two result sets
                if ($goala == -1) {
                    $goala = $setplus;
                }
                if ($goalb == -1) {
                    $goalb = $setminus;
                }
            }
        }
    }
}


// evaluates a comment like "coment xy results: (25:10, 25 - 10 ; 10:25 ; 25:27 | 15:10)"
// only weak error check: only non int values are recognized as an error
// number of sets are not checked, also irregular set end
function getResultStringVB($comment)
{
    // Use the first bracket group that contains ball points like "25:10" or "25-10",
    // so that notes like "Referee (Mueller) (25:10, 25:20)" work.
    // Without such a group the first bracket group is used (reported as an error later).
    if (preg_match_all('/\(([^()]*)\)/', $comment, $groups) == 0) {
        return '';
    }
    $comment = $groups[1][0];
    foreach ($groups[1] as $group) {
        if (preg_match('/\d\s*[:\-]\s*\d/', $group)) {
            $comment = $group;
            break;
        }
    }
    $comment = str_replace(' ', '', $comment); //delete spaces
    $delimiters = [';', ',', '|'];
    $results = str_replace($delimiters, $delimiters[0], $comment);
    return $results;
}

// Not used at the moment: returns the first 6 characters of the match note (location code).
function getLocationStringVB($comment)
{
    return substr($comment, 0, 6);
}

// Not used at the moment: returns the referee team, the first word of the match note
// after position 7 and before the bracket with the set results.
function getSrTeamStringVB($comment)
{
    $astring = substr($comment, 7, 255) . ' ';
    $apos = strpos($astring, '(');
    if ($apos !== false) {
        $astring = substr($astring, 0, $apos - 1).' ';
    }
    return substr($astring, 0, strpos($astring, ' '));
}

function getPointsFromCommentVB($comment, &$pointplus, &$pointminus, &$setplus, &$setminus, &$error)
{
    $results = getResultStringVB($comment);
    if ($results == '') {
        return false;
    }
    $results = explode(';', $results); //array [0] 25:10 [1] 10:25 etc
    $error = false;
    $pointplus  = 0;
    $pointminus = 0;
    $setplus    = 0;
    $setminus   = 0;
    foreach ($results as $value) {
        $delimiters = [':', '-'];
        $value  = str_replace($delimiters, $delimiters[0], $value);
        $result = explode($delimiters[0], $value);
        // a set without two numeric ball points counts as 0:0 and is reported as an error
        $plus = 0;
        $minus = 0;
        if (count($result) >= 2 && is_numeric($result[0]) && is_numeric($result[1])) {
            $plus = $result[0];
            $minus = $result[1];
        } else {
            $error = true;
        }
        $pointplus  = $pointplus  + $plus;
        $pointminus = $pointminus + $minus;
        if ($plus > $minus) {
            $setplus = $setplus + 1;
        } else {
            if ($plus < $minus) {
                $setminus = $setminus + 1;
            }
        }
    }
    return true;
}

function formatRatioVB($ratio)
{
    global $vb_tab_old;
    if ($vb_tab_old == true) {
        return $ratio;
    } else {
        if ($ratio == VB_MAX_RATIO) {
            return 'Max.';
        } else {
            $ratio = $ratio / VB_FACTOR;
            return number_format($ratio, 3);
        }
    }
}

function calcRatioVB($pos, $neg)
{
    global $vb_tab_old;
    if ($vb_tab_old == true) {
        $result = $pos - $neg;
    } else {
        $result = round(($pos / ($neg + 1 / 1000 / VB_FACTOR)) * VB_FACTOR);
        if ($result > VB_MAX_RATIO) {
            $result = VB_MAX_RATIO;
        }
    }
    return $result;
}

function calcSetPointsVB($won, $norevert, $mnote, $satza, $satzb, &$punkte, &$vb_ppoints, &$vb_mpoints, $a, $p0s, $p0u, $p0n, &$vb_set30, &$vb_set31, &$vb_set32, &$vb_set23, &$vb_set13, &$vb_set03)
{
    $pointplus  = 0;
    $pointminus = 0;
    $setplus    = 0;
    $setminus   = 0;
    $error      = false;

    if (getPointsFromCommentVB($mnote, $pointplus, $pointminus, $setplus, $setminus, $error) == true) {
        if (($satza == '') || ($satza == '_')) {
            $satza = $setplus;
        }
        if (($satzb == '') || ($satzb == '_')) {
            $satzb = $setminus;
        }
        if ($norevert == true) {
            $vb_ppoints[$a] = $vb_ppoints[$a] + $pointplus;
            $vb_mpoints[$a] = $vb_mpoints[$a] + $pointminus;
        } else {
            $vb_ppoints[$a] = $vb_ppoints[$a] + $pointminus;
            $vb_mpoints[$a] = $vb_mpoints[$a] + $pointplus;
        }
    }
    // Classify the result by the sets of winner and loser: a clear win (3:0 or 2:0),
    // a win with sets lost (3:1) or a win in the deciding set (3:2 or 2:1).
    // Works for matches played up to 3 and up to 2 winning sets. Results with less than
    // two winning sets are treated as a deciding-set result like before.
    $sets_win = max($satza, $satzb);
    $sets_lose = min($satza, $satzb);
    if ($sets_win >= 2 && $sets_lose == 0) {
        $kind = 30;
    } elseif ($sets_win >= 2 && $sets_lose < $sets_win - 1) {
        $kind = 31;
    } else {
        $kind = 32;
    }
    if ($won == true) {
        if ($kind == 30) {
            $punkte[$a] = $punkte[$a] + $p0s;
            $vb_set30[$a] = $vb_set30[$a] + 1;
        } elseif ($kind == 31) {
            $punkte[$a] = $punkte[$a] + $p0s;
            $vb_set31[$a] = $vb_set31[$a] + 1;
        } else {
            $punkte[$a] = $punkte[$a] + $p0s - $p0u;
            $vb_set32[$a] = $vb_set32[$a] + 1;
        }
    } else {
        if ($kind == 30) {
            $vb_set03[$a] = $vb_set03[$a] + 1;
        } elseif ($kind == 31) {
            $vb_set13[$a] = $vb_set13[$a] + 1;
        } else {
            $punkte[$a] = $punkte[$a] + $p0u;
            $vb_set23[$a] = $vb_set23[$a] + 1;
        }
    }
}
