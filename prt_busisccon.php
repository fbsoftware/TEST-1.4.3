<?php   session_start();
/*** Fausto Bresciani   fbsoftware@libero.it  www.fbsoftware.altervista.org
   * package		Gestione Associazione
   * versione 1.3   
   * copyright	Copyright (C) 2012 - 2013 FB. All rights reserved.
   * license		GNU/GPL
   * Si concede licenza gratuita e NON si risponde di qualsiasi cosa dovuta 
   * all'uso anche improprio di FB open template.
=============================================================================  
   * Stampa buste - ISCRITTI solo coniugi
=============================================================================  */
require_once('loadLibraries.php');
require_once('loadTemplateSito.php');
require_once("connectDB.php");
$app = new Head('Buste consiglio');
$app->openHead();
require_once("jquery_link.php");
require_once("bootstrap_link.php");
require_once("include_head.php");
require_once('lingua.php'); 
$app->closeHead();
//----------------------------------------------
$azione   = $_POST['submit'];
     
   switch ($azione) 
   {
   case 'ritorno': 
     $_SESSION['esito'] = 2;
header('location:index.php?urla=widget.php&pag=');
   break;
 
   default:
define('FPDF_FONTPATH','font/');
require('fpdf.php');
include 'set_bus.php' ;
               $sql="SELECT * FROM `".DB::$pref."isc`
                    WHERE stato = 'I' 
				and archiviare = 'C'  
                    ORDER BY cognome,nome";

          // lettura dati
foreach($PDO->query($sql) as $row) 
               { 
               include('fields_isc_p.php'); 
               include 'indiri_isc.php' ;
               }
               
$pdf->Output();
   	break;  
   } 
?>
