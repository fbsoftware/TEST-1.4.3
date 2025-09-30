<?php session_start();      ob_start();
/*** Fausto Bresciani   fbsoftware@libero.it  www.fbsoftware.altervista.org
   * package		Onlus gestione iscritti
   * versione 1.0    
   * copyright	Copyright (C) 2012 - 2013 FB. All rights reserved.
   * license		GNU/GPL
   * Si concede licenza gratuita e NON si risponde di qualsiasi cosa dovuta 
   * all'uso anche improprio di FB open template.
============================================================================= 
   * 
============================================================================= */
$tipo = $_SESSION['pag']; 

// setta navigatore iniziale =======================
require_once('set_nav.php');
		
// H E A D E R  =====================================
include_once('moduli/header.php');       

//  N A V I G A T O R E   ===========================
echo    "<nav>"; 
if  (TMP::$tmenu <> 'admin') {	include('moduli/nav2.php'); }	
echo    "</nav>"; 
   
    //  C O R P O   =====================================             
echo "<section id='corpo' class='container'>"; 
$pos = $tmp->col2;  
if ($urla){
          include $urla;
          } 
if ($dati){
          include('component/content.php');    // componenti
          }       
echo "</section>" ;      //  FINE CORPO
  
//  footer + navigatore   ============================================= 
include('moduli/footer.php'); 
                               
ob_end_flush();
echo "</body></html>";        
?>
