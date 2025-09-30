<?php session_start();   ob_start();
/*** Fausto Bresciani   fbsoftware@libero.it  www.fbsoftware.altervista.org
   * package		FB open template
   * versione 1.3.4
   * copyright	Copyright (C) 2011 - 2012 FB. All rights reserved.
   * license		GNU/GPL
   * Si concede licenza gratuita e NON si risponde di qualsiasi cosa dovuta
   * all'uso anche improprio di FB open template.
   --------------------------------------------------------------------------
   28/04/2019	mostra il titolo con select
============================================================================= */
require_once('init_site.php');
$img = "https://www.filateliadiscount.it/images/foto_grandi/g8472.jpg";
$lun=400;
$alt=270;

echo	"<a href='".$img."' target='_blank'>";
        //$pathimg = ltrim($img);
        $dim=array();
        $dim = getimagesize("https://www.filateliadiscount.it/images/foto_grandi/g8472.jpg");
        print_r($dim);//debug
  echo "<br />x".$x=$dim['0'];
        $imgl = $x;
  echo      "<br />y".$y=$dim['1'];
        $imga = $y;

        // nei limiti entrambe le dimensioni
             if (($imgl <= $lun) && ($imga <= $alt))
                       {
  echo "<br />1";                     echo "<img class='fb-imgdim' src='$img' width='$imgl' alt='$imga' border='1' />";
                       }
             else      {
                       $vx = $lun/$imgl;
                       $vy = $alt/$imga;

                       // adeguo la + critica fra le dimensioni
                       if($vx < $vy)  {$width = $lun;
  echo "<br />2";                          echo "<img class='fb-imgdim' src='$img' width='$lun' alt='$img' border='1' />"; }
                         else     {      $height= $alt;
  echo "<br />3";                          echo "<img class='fb-imgdim' src='$img' height='$alt' alt='$img' border='1' />";}
                        }
echo	"</a>";
