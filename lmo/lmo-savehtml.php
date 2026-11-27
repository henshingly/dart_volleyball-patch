<?php
/*
* lmo-savehtml1.php: HTML-Ausgabe von Tabelle, aktuellem Spieltag und folgenden Spieltag
* In der Datei lmo-savefile.php muss über der Zeile
*  $datei = fopen($file,"w");
*
* folgende Zeile hinzugefügt werden:
*
*  include(PATH_TO_LMO."/lmo-savehtml1.php");
*
*
* Autor: Bernd Hoyer, basierend auf dem LMO3.02
* ////Verbesserungen, Bugs etc. bitte nur in das Forum bei Hollwitz.net\\\\  obsolet, Forum nicht mehr vorhanden
*
*
*
* 10/02/2023 - Please post any improvements, bugs or suggestions in the forum at https://www.liga-manager-online.org/forum
* 02.10.2023 - Verbesserungen, Bugs oder Vorschläge bitte nun in das Forum auf https://www.liga-manager-online.org/forum
*/


$trans_lang = [ 'Monday' => $text['date'][0], 'Tuesday' => $text['date'][1], 'Wednesday' => $text['date'][2], 'Thursday' => $text['date'][3], 'Friday' => $text['date'][4], 'Saturday' => $text['date'][5], 'Sunday' => $text['date'][6], 'Mon' => $text['date'][7], 'Tue' => $text['date'][8], 'Wed' => $text['date'][9], 'Thu' => $text['date'][10], 'Fri' => $text['date'][11], 'Sat' => $text['date'][12], 'Sun' => $text['date'][13], 'January' => $text['date'][14], 'February' => $text['date'][15], 'March' => $text['date'][16], 'April' => $text['date'][17], 'May' => $text['date'][18], 'June' => $text['date'][19], 'July' => $text['date'][20], 'August' => $text['date'][21], 'September' => $text['date'][22], 'October' => $text['date'][23], 'November' => $text['date'][24], 'December' => $text['date'][25], 'Jan' => $text['date'][26], 'Feb' => $text['date'][27], 'Mar' => $text['date'][28], 'Apr' => $text['date'][29], 'May' => $text['date'][30], 'Jun' => $text['date'][31], 'Jul' => $text['date'][32], 'Aug' => $text['date'][33], 'Sep' => $text['date'][34], 'Oct' => $text['date'][35], 'Nov' => $text['date'][36], 'Dec' => $text['date'][37] ];

if (!isset($namepkt)) {
    $namepkt = '';
}
if (!isset($nametor)) {
    $nametor = '';
}

if ($st > 0) {
    $actual = $st;
} else {
    $actual = $stx;
}

if ($lmtype == 0) {
    for ($i1 = 0; $i1 < $anzsp; $i1++) {
        if ($goala[$actual - 1][$i1] == '-1') {
            $goala[$actual - 1][$i1] = '_';
        }
        if ($goalb[$actual - 1][$i1] == '-1') {
            $goalb[$actual - 1][$i1] = '_';
        }
        if ($ligaType == 'dart') {
            if ($satza[$actual - 1][$i1] == '-1') {
                $satza[$actual - 1][$i1] = '_';
            }
            if ($satzb[$actual - 1][$i1] == '-1') {
                $satzb[$actual - 1][$i1] = '_';
            }
        }
    }
    $endtab = $actual;
    include(PATH_TO_LMO . '/lmo-calctable.php');

    for ($i1 = 0; $i1 < $anzsp; $i1++) {
        if ($goala[$actual - 1][$i1] == '_') {
            $goala[$actual - 1][$i1] = '-1';
        }
        if ($goalb[$actual - 1][$i1] == '_') {
            $goalb[$actual - 1][$i1] = '-1';
        }
        if ($ligaType == 'dart') {
            if ($satza[$actual - 1][$i1] == '_') {
                $satza[$actual - 1][$i1] = '-1';
            }
            if ($satzb[$actual - 1][$i1] == '_') {
                $satzb[$actual - 1][$i1] = '-1';
            }
        }
    }
}
$actual = $st;
$datumanz = $actual - 1;
$newtitel = $titel;
setOptionsVB($newtitel);
if ($lmtype == 0 && $st > 0) {
    isset($tab0) ? $table1 = $tab0 : $table1 = $tab1;
    if (isset($table1)) {
        $wmlfile = fopen(PATH_TO_LMO . '/' . $diroutput . basename($file) . '-st.html', 'wb');
        ob_start();
        ?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
        "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
  <title><?php echo $newtitel;?></title>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" >
  <style type="text/css">
    body {background:#fff; color:#000; font:10pt sans-serif;}
    caption, p, h1 {margin:3pt auto; text-align:center;}
    table {border:1pt solid #000; border-radius:6px; margin:2pt auto;}
    td {padding:10; white-space:nowrap;}
    th {border-bottom:1px solid #000;}
    tr.zebra td {background:#eee; -webkit-print-color-adjust:exact; print-color-adjust:exact;}
    h1 {font:14pt bolder;}
    caption {margin-top:10pt; font-weight:bolder; white-space:nowrap;}
    @media print {
      a {display:none;}
    }
  </style>
</head>
<body>
  <script type="text/javascript">document.write('<small><a href="#" onClick="history.back();return false;"><?php echo $text[562];?><\/a><\/small>');</script>
  <h1><?php echo $newtitel;?></h1><?php
            $z = array_filter($teama[$st - 1], 'filterZero');
        if (!empty($z)) {?>

  <table>
  <caption><?php echo $actual . '. ' . $text[2];?> <?php if ($datum1[$datumanz] != '') {
      echo ' - ' . $datum1[$datumanz] . ' ' . $text[4] . ' ' . $datum2[$datumanz];
  }?></caption><?php
      $datsort = $mterm[$st - 1];
            asort($datsort);
            reset($datsort);
            foreach ($datsort as $key => $val) {
                $i1 = $key;
                if (($teama[$st - 1][$i1] > 0) && ($teamb[$st - 1][$i1] > 0)) {
                    $heimteam = $teams[$teama[$actual - 1][$i1]];
                    $gastteam = $teams[$teamb[$actual - 1][$i1]];
                    $heimtore = applyFactor($goala[$actual - 1][$i1], $goalfaktor);
                    $gasttore = applyFactor($goalb[$actual - 1][$i1], $goalfaktor);
                    if ($gasttore < 0) {
                        $gasttore = '_';
                    }
                    if ($heimtore < 0) {
                        $heimtore = '_';
                    }
                    if ($ligaType == 'dart') {
                        $heimsaetze = applyFactor($satza[$actual - 1][$i1], $goalfaktor);
                        $gastsaetze = applyFactor($satzb[$actual - 1][$i1], $goalfaktor);
                        if ($gastsaetze < 0) {
                            $gastsaetze = '_';
                        }
                        if ($heimsaetze < 0) {
                            $heimsaetze = '_';
                        }
                    }
                    if (($anzteams - ($anzst / 2 + 1)) != 0) {
                        $spielfreiaa[$i1] = $teama[$actual - 1][$i1];
                        $spielfreibb[$i1] = $teamb[$actual - 1][$i1];
                    }
                    if ($mterm[$actual - 1][$i1] > 0) {
                        $dum1 = strtr(date($datf, $mterm[$actual - 1][$i1]), $trans_lang);
                    } else {
                        $dum1 = '';
                    } // Anstosszeit einblenden
                    ?>

    <tr>
      <td><?php echo $dum1;?>&nbsp;</td>
      <td align="right"><?php echo $heimteam;?></td><td><?php echo HTML_icon($heimteam, 'teams');?></td>
      <td>-</td>
      <td><?php echo HTML_icon($gastteam, 'teams');?></td><td><?php echo $gastteam;?>&nbsp;</td>
      <td align="right"><?php echo $heimtore;?></td>
      <td>:</td>
      <td align="left"><?php echo $gasttore;?></td><?php
                              if ($msieg[$actual - 1][$i1] == 3) {?>
      <td width="2">/</td>
      <td align="right"><?php echo $gasttore;?></td>
      <td align="center" width="8">:</td>
      <td align="left"><?php echo $heimtore;?></td><?php
                              }
                    if ($ligaType == 'dart') { ?>
      <td align="right">&nbsp;&nbsp;&nbsp;&nbsp;(<?php echo $heimsaetze;?></td>
      <td>:</td>
      <td align="left"><?php echo $gastsaetze;?>)</td><?php
                      if ($msieg[$actual - 1][$i1] == 3) { ?>
      <td width="2">/</td>
      <td align="right"><?php echo $gastsaetze;?></td>
      <td align="center" width="8">:</td>
      <td align="left"><?php echo $heimsaetze;?></td><?php
                      }
                    }
                    if (isLeagueVB() == true) {
                        $pplus = '';
                        $pminus = '';
                        $splus = '';
                        $sminus = '';
                        getPointsFromCommentVB($mnote[$actual - 1][$i1], $pplus, $pminus, $splus, $sminus, $error);
                        $vbinfo = getResultStringVB($mnote[$actual - 1][$i1]);
                        if (strlen($vbinfo) > 7) { //show ballpoint sums
                            $vbinfo = '&nbsp' . $pplus . ':' . $pminus . '&nbsp(' . $vbinfo . ')';
                        } else {
                            $vbinfo = '&nbsp(' . $vbinfo . ')';
                        }
                        echo '<td align="left" nowrap="nowrap">' . $vbinfo . "</td>\n";
                    }?>

    </tr><?php
                }
            }?>

  </table><?php

            if (($anzteams - ($anzst / 2 + 1)) != 0) {
                $spielfreicc = array_merge($spielfreiaa, $spielfreibb);
                $i = 1;
                for ($j = 1; $j < $anzteams + 1; $j++) {
                    if (!in_array($j, $spielfreicc)) {
                        if ($i == 1) {?>
      <p><small><?php echo $text[4004];?>: <?php
                        }
                        echo $teams[$j];?>&nbsp;&nbsp;<?php
                        $i++;
                    }
                }?>
      </small></p><?php
            }
        } //if empty?>

  <table>
    <caption><?php echo $text[16];?> - <?php echo $actual;?>. <?php echo $text[2];?></caption>
    <tr>
      <th colspan=3>&nbsp;</th>
      <th><?php echo $text[33];?></th>
<?php
        if (isLeagueVB() == true) { ?>
      <th><?php echo $text[34]; ?></th>
      <th><?php echo $text[36]; ?></th>
<?php
        }
        if (isLeagueVB() == true) {
            if ($vb_tab_mid == true) {
                echo "      <th width='2'>&nbsp;</th><th align='right'>3P</th><th align='right'>2P</th><th align='right'>1P</th><th align='right'>0P</th>\n";
            } elseif ($vb_tab_max == true) {
                echo "      <th width='2'>&nbsp;</th><th align='right'>3:0</th><th align='right'>3:1</th><th align='right'>3:2</th><th align='right'>2:3</th><th align='right'>1:3</th><th align='right'>0:3</th>\n";
            }
        }
        ?>
      <th colspan=2><?php echo $namepkt;?></th>
<?php
            if (isLeagueVB() == true && getTableModeVB() == 'long') { ?>
      <th width="2" colspan="3" style="text-align:center"><?php echo $text[2020]; ?></th>
      <th width="2">Quot.</th>
      <th width="2">&nbsp;</th>
<?php
            } ?>
      <th><?php echo $nametor;?>&nbsp;</th>
<?php
            if (!(isLeagueVB() == true && getTableModeVB() != 'long')) { ?>
      <th align="right" >&nbsp;&nbsp;<?php
                $tabhead = $text[39];
                if (isLeagueVB() == true && getTableModeVB() == 'long' && $vb_tab_old == false) {
                    $tabhead = $text[2025];
                }
                echo $tabhead;
                ?></th>
<?php
            } ?>
<?php
        if ($ligaType == 'dart') { ?>
      <th align="left">&nbsp;<?php echo $text['dart'][7]?>&nbsp;</th>
      <th align="right">&nbsp;&nbsp;<?php echo $text[39];?></th>
<?php
        }?>
    </tr>
<?php
        for ($i1 = 0; $i1 < $anzteams; $i1++) {
            $platz = $i1 + 1;
            if (isLeagueVB() == true || $ligaType == 'dart') {
                $i4 = getTeamNumber($table1[$i1]);
            } else {
                $i4 = (int)substr($table1[$i1], 35, 7);
            }
            $teamname = $teams[$i4];
            $pluspunkte = applyFactor($punkte[$i4], $pointsfaktor);
            $minuspunkte = applyFactor($negativ[$i4], $pointsfaktor);
            $kegelnholz = applyFactor($dtore[$i4], $goalfaktor);
            $plustore = applyFactor($etore[$i4], $goalfaktor);
            $minustore = applyFactor($atore[$i4], $goalfaktor);
            $torverhaeltnis = applyFactor($dtore[$i4], $goalfaktor);
            if ($ligaType == 'dart') {
                $plussaetze = applyFactor($psaetze[$i4], $goalfaktor);
                $minussaetze = applyFactor($msaetze[$i4], $goalfaktor);
                $satzverhaeltnis = applyFactor($dsaetze[$i4], $goalfaktor);
            }
            $spieleteam = $spiele[$i4];
            ?>
    <tr<?php echo ($i1 % 2 == 1) ? ' class="zebra"' : '';?>>
      <td align="right"><?php echo $platz;?>&nbsp;</td>
      <td><?php echo HTML_icon($teamname, 'teams');?>&nbsp;</td>
      <td><?php echo $teamname;?>&nbsp;</td>
      <td align="right"><?php echo $spieleteam;?>&nbsp;</td>
<?php
                  if (isLeagueVB() == true) { ?>
      <td align="right"><?php echo $siege[$i4];?>&nbsp;</td>
      <td align="right"><?php echo $nieder[$i4];?>&nbsp;</td>
<?php
                  }
            // Feature: Volleyball-Sätze-Aufschlüsselung
            if (isLeagueVB() == true) {
                if ($vb_tab_mid == true) {
                    echo "      <td width='2'>&nbsp;</td>\n";
                    echo "      <td align='right'>" . ($vb_set30[$i4] + $vb_set31[$i4]) . "</td>\n";
                    echo "      <td align='right'>" . $vb_set32[$i4] . "</td>\n";
                    echo "      <td align='right'>" . $vb_set23[$i4] . "</td>\n";
                    echo "      <td align='right'>" . ($vb_set03[$i4] + $vb_set13[$i4]) . "</td>\n";
                } elseif ($vb_tab_max == true) {
                    echo "      <td width='2'>&nbsp;</td>\n";
                    echo "      <td align='right'>" . $vb_set30[$i4] . "</td>\n";
                    echo "      <td align='right'>" . $vb_set31[$i4] . "</td>\n";
                    echo "      <td align='right'>" . $vb_set32[$i4] . "</td>\n";
                    echo "      <td align='right'>" . $vb_set23[$i4] . "</td>\n";
                    echo "      <td align='right'>" . $vb_set13[$i4] . "</td>\n";
                    echo "      <td align='right'>" . $vb_set03[$i4] . "</td>\n";
                }
            }
            ?>
      <td align="right"><?php echo $pluspunkte;
            if ($minus == 2) {?>:</td>
      <td align="left"><?php echo $minuspunkte;?>&nbsp;</td>
<?php
            } else {?></td>
      <td align="left">&nbsp;</td><?php
            }
            ?>
<?php
            if (isLeagueVB() == true && getTableModeVB() == 'long') { ?>
      <td align="right"><?php echo $vb_ppoints[$i4];?></td>
      <td>:</td>
      <td align="left"><?php echo $vb_mpoints[$i4];?></td>
      <td align="right"><?php echo formatRatioVB($vb_pointratio[$i4]);?></td>
      <td width="2">&nbsp;</td>
<?php
            } ?>
      <td align="right"><?php echo "$plustore:$minustore";?>&nbsp;</td>
<?php
            if (!(isLeagueVB() == true && getTableModeVB() != 'long')) {
                if (isLeagueVB() == true && getTableModeVB() == 'long') { ?>
      <td align="right">&nbsp;&nbsp;<?php echo formatRatioVB($vb_setratio[$i4]);?></td>
<?php
                } else { ?>
      <td align="right">&nbsp;&nbsp;<?php echo $torverhaeltnis;?></td>
<?php
                }
            } ?>
<?php
            if ($ligaType == 'dart') { ?>
      <td align="right"><?php echo "$plussaetze:$minussaetze";?>&nbsp;</td>
      <td align="right">&nbsp;&nbsp;<?php echo $satzverhaeltnis;?></td>
<?php
            }?>
    </tr>
<?php
        }?>
  </table>
  <p><small><?php echo $text[576];?></small></p>
<?php
        if ($actual == $anzst) {?>
  <p><strong><?php echo $text[568];?></strong></p>
<?php
        } else {
            $z = array_filter($teama[$st - 1], 'filterZero');
            if (!empty($z)) {?>
  <table>
  <caption><?php echo $actual + 1;?>. <?php echo $text[2];?><?php if ($datum1[$actual] != '') {
      echo ' - ' . $datum1[$actual] . ' ' . $text[4] . ' ' . $datum2[$actual];
  }?></caption><?php
        $datsort = $mterm[$actual];
                asort($datsort);
                reset($datsort);
                foreach ($datsort as $key => $val) {
                    $i1 = $key;
                    if (($teama[$st][$i1] > 0) && ($teamb[$st][$i1] > 0)) {
                        $heimteam = $teams[$teama[$actual][$i1]];
                        $gastteam = $teams[$teamb[$actual][$i1]];
                        $heimtore = applyFactor($goala[$actual][$i1], $goalfaktor);
                        $gasttore = applyFactor($goalb[$actual][$i1], $goalfaktor);
                        if ($gasttore < 0) {
                            $gasttore = '_';
                        }
                        if ($heimtore < 0) {
                            $heimtore = '_';
                        }
                        if ($ligaType == 'dart') {
                            $heimsaetze = applyFactor($satza[$actual][$i1], $goalfaktor);
                            $gastsaetze = applyFactor($satzb[$actual][$i1], $goalfaktor);
                            if ($gastsaetze < 0) {
                                $gastsaetze = '_';
                            }
                            if ($heimsaetze < 0) {
                                $heimsaetze = '_';
                            }
                        }
                        if (($anzteams - ($anzst / 2 + 1)) != 0) {
                            $spielfreiaa[$i1] = $teama[$actual][$i1];
                            $spielfreibb[$i1] = $teamb[$actual][$i1];
                        }
                        if ($mterm[$actual][$i1] > 0) {
                            $dum1 = strtr(date($datf, $mterm[$actual][$i1]), $trans_lang);
                        } else {
                            $dum1 = '&nbsp;';
                        } // Anstosszeit einblenden
                        ?>
    <tr>
      <td><?php echo $dum1;?>&nbsp;</td>
      <td align="right"><?php echo $heimteam;?></td>
      <td><?php echo HTML_icon($heimteam, 'teams');?></td>
      <td>-</td>
      <td><?php echo HTML_icon($gastteam, 'teams');?></td>
      <td><?php echo $gastteam;?>&nbsp;</td>
      <td align="right"><?php echo $heimtore;?></td>
      <td>:</td>
      <td align="left"><?php echo $gasttore;?></td><?php
                                    if ($msieg[$actual][$i1] == 3) {?>
      <td width="2">/</td>
      <td align="right"><?php echo $gasttore;?></td>
      <td align="center" width="8">:</td>
      <td align="left"><?php echo $heimtore;?></td>
<?php
                                    }
                        if ($ligaType == 'dart') { ?>
      <td align="right">&nbsp;&nbsp;&nbsp;&nbsp;(<?php echo $heimsaetze;?></td>
      <td>:</td>
      <td align="left"><?php echo $gastsaetze;?>)</td><?php
                          if ($msieg[$actual][$i1] == 3) { ?>
      <td width="2">/</td>
      <td align="right"><?php echo $gastsaetze;?></td>
      <td align="center" width="8">:</td>
      <td align="left"><?php echo $heimsaetze;?></td>
<?php
                          }
                        }
                        if (isLeagueVB() == true) {
                            $pplus = '';
                            $pminus = '';
                            $splus = '';
                            $sminus = '';
                            getPointsFromCommentVB($mnote[$actual][$i1], $pplus, $pminus, $splus, $sminus, $error);
                            $vbinfo = getResultStringVB($mnote[$actual][$i1]);
                            if (strlen($vbinfo) > 7) { //show ballpoint sums
                                $vbinfo = '&nbsp' . $pplus . ':' . $pminus . '&nbsp(' . $vbinfo . ')';
                            } else {
                                $vbinfo = '&nbsp(' . $vbinfo . ')';
                            }
                            echo '<td align="left" nowrap="nowrap">' . $vbinfo . "</td>\n";
                        }?>

    </tr>
<?php
                    }
                }?>
  </table>
<?php
                if (($anzteams - ($anzst / 2 + 1)) != 0) {
                    $spielfreicc = array_merge($spielfreiaa, $spielfreibb);
                    $i = 1;
                    for ($j = 1; $j < $anzteams + 1; $j++) {
                        if (!in_array($j, $spielfreicc)) {
                            if ($i == 1) {?>
  <p><small><?php echo $text[4004];?>: <?php
                            }
                            echo $teams[$j];?>&nbsp;&nbsp;<?php
                            $i++;
                        }
                    }?>
  </small></p><?php
                }
            }//if empty
        }?>
  <script type="text/javascript">document.write('<small><a href="#" onClick="history.back();return false;"><?php echo $text[562];?><\/a><\/small>');</script>
</body>
</html>
<?php
    }
    fwrite($wmlfile, ob_get_contents());
    ob_end_clean();
    fclose($wmlfile);
}
?>
