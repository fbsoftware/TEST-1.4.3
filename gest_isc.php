<?php   session_start();
/*** Fausto Bresciani   fbsoftware@libero.it  www.fbsoftware.altervista.org
   * package		Gestione Associazione
   * versione 1.3   
   * copyright	Copyright (C) 2012 - 2013 FB. All rights reserved.
   * license		GNU/GPL
   * Si concede licenza gratuita e NON si risponde di qualsiasi cosa dovuta 
   * all'uso anche improprio di FB open template.
=============================================================================  
   * gestione - ISCRITTI ed ARCHIVIATI
   * 1.3  scelta sul cognome anche parziale 
   * 1.4.1 uso di PDO e bootstrap
=============================================================================  */
$tipo = $_REQUEST['pag']; 
?>        
        <script type="text/javascript">
            $(function()
            {
                $( "#alfa" ).autocomplete(
                    {
                    source: "alfa.php",
                    scroll: true,
                    select: function(event, ui)
                         {
                         $('#id').val(ui.item.id);
                         }
                    });
               $( "#nume" ).autocomplete(
                    {
                    source: "nume.php",
                    select: function(event, ui)
                         {
                         $('#id').val(ui.item.id);
                         }
                    });
          });
        </script>
<?php
 //   bottoni gestione
if ($tipo == 'I') 
          { 
          $param  = array('mostra','nuovo','modifica','cancella','archivia','aiuto','chiudi');    
          $btx    = new bottoni_str_par('Gestione iscritti','isc','upd_isc.php?pag='.$tipo.'',$param);  
               $btx->btn();
          }
elseif ($tipo == 'A') 
          { 
          $param  = array('mostra','ripristina','aiuto','chiudi');    
          $btx    = new bottoni_str_par('Gestione archiviati','isc','upd_isc.php?pag='.$tipo.'',$param);  
               $btx->btn();
          }
          
// zona messaggi
$msg = new msg($_SESSION['errore']);
     $msg->msg();
          
// memorizza location iniziale
$_SESSION['location'] = $_SERVER['QUERY_STRING'];    

// autocomplete  =========================================================================
echo "<div class='row'>";
echo  "<fieldset>";

echo "<div class='col-md-4'>" ;
//$f1 = new input(array(NULL,'alfa',30,'Per Cognome:','Ordine alfabetico per cognome','ia'));     
    // $f1->field();
	?>
	<label for="alfa">Cognome</label>
	 <input type="text" name="alfa" id="alfa" maxlength="30" />
<?php
     echo "</div>";           
echo "<div class='col-md-4'>" ;
$f2 = new input(array(NULL,'nume',30,'Per Numero:','Ordine numerico','i'));     
     $f2->field();  
echo "</div>";              
echo "<div class='col-md-4'>" ;
$num = new DB_sel_lt('isc','numero_iscrizione',$numero_iscrizione,'id','id','stato','cognome','Iscritto','');
	$num->select_lt();
	 
$f2 = new input(array($id,'id',5,'Numero:','','h'));     
     $f2->field(); 	 
echo "<div id='elenco'></div>";     // div per elenco
echo "</div>"; 

echo "</fieldset >"; 
echo "</div>";           // row     
echo "</form>";    
?>