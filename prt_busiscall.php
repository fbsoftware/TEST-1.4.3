
<?php   session_start();
/*** Fausto Bresciani   fbsoftware@libero.it  www.fbsoftware.altervista.org
   * package		Gestione Associazione
   * versione 1.3   
   * copyright	Copyright (C) 2012 - 2013 FB. All rights reserved.
   * license		GNU/GPL
   * Si concede licenza gratuita e NON si risponde di qualsiasi cosa dovuta 
   * all'uso anche improprio di FB open template.
=============================================================================  
   * Stampa buste - ISCRITTI (tutte)
=============================================================================  */
require_once('loadLibraries.php');
require_once('loadTemplateSito.php');
require_once('lingua.php');
require_once('connectDB.php');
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
               ORDER BY cognome,nome";

			foreach($PDO->query($sql) as $row) 
               { 
               include('fields_isc_p.php'); 
               include 'indiri_isc.php' ;
               }
               
$pdf->Output();
   	break;  
   } 
?>
