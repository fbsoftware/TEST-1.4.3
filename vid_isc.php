<?php  session_start(); 
/*** Fausto Bresciani   fbsoftware@libero.it  www.fbsoftware.altervista.org
   * package		FB open template
   * versione 3.0    
   * copyright	Copyright (C) 2012 - 2013 FB. All rights reserved.
   * license		GNU/GPL
   * Si concede licenza gratuita e NON si risponde di qualsiasi cosa dovuta 
   * all'uso anche improprio di FB open template.
   * ------------------------------------------------------------------------
   * visualizzazione sintetica iscritti
============================================================================= */
require_once('loadLibraries.php');
require_once('loadTemplateSito.php');
require_once('lingua.php');
require_once('connectDB.php');
     // contenitore
 //    echo "<div class='container form-horizontal'>"; 
 //    echo "<div class='row'>";

//   bottoni gestione
$param = array('ritorno');
$btx   = new bottoni_str_par('Visualizza iscritti','isc','index.php?urla=widget.php&pag=',$param);     
     $btx->btn();
// zona messaggi
include_once 'msg.php';

// memorizza location iniziale
$_SESSION['location'] = $_SERVER['QUERY_STRING'];

// mostra la tabella
echo "<table>";
echo "<thead>";
echo "<th>Numero</th>";
echo "<th>Cognome</th>";
echo "<th>Nome</th>";
echo "<th>Indirizzo</th>";
echo "<th>CAP</th>";
echo "<th>Localit&agrave;</th>";
echo "<th>Telefono</th>";
echo "<th>Cellulare</th>";
echo "</thead>";
echo "<tbody>";
// lettura dati
           $sql="SELECT * FROM `".DB::$pref."isc` 
                 WHERE stato = 'I'
                 ORDER BY cognome,nome ";

foreach($PDO->query($sql) as $row)
{ 
     include('fields_isc.php');  
echo "<tr>";
echo "<td>"; $f1 = new fieldi($numero_iscrizione,'',1,'');   $f1->field_r(); echo "</td>";
echo "<td>"; $f3 = new fieldi($cognome,'',10,'');            $f3->field_r(); echo "</td>";
echo "<td>"; $f4 = new fieldi($nome,'',10,'');               $f4->field_r(); echo "</td>";
echo "<td>"; $f5 = new fieldi($indirizzo,'',10,'');          $f5->field_r(); echo "</td>";
echo "<td>"; $f6 = new fieldi($cap,'',1,'');                 $f6->field_r(); echo "</td>";
echo "<td>"; $f7 = new fieldi($localita,'',10,'');           $f7->field_r(); echo "</td>";
echo "<td>"; $f8 = new fieldi($telefono,'',5,'');           $f8->field_r(); echo "</td>";
echo "<td>"; $f9 = new fieldi($cellulare,'',5,'');          $f9->field_r(); echo "</td>";
} 
     echo "</tbody>";
	 echo "</table>";     
 //    echo "</div>";   // row
 //    echo "</div>";   // container

?> 