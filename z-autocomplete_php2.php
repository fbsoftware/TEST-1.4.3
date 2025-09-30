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
$tipo   = $_REQUEST['pag']; 
echo "<script src='http://code.jquery.com/jquery-1.12.4.js'></script>
	<script src='https://code.jquery.com/ui/1.12.1/jquery-ui.min.js'></script>  
	<link rel='stylesheet' href='http://code.jquery.com//ui/1.12.1/themes/base/jquery-ui.css'>";
?>
        <script type="text/javascript">
            $(function() {
		
                $( "#utente" ) .autocomplete(
                    {
                    source: "z-cerca2.php",
                    scroll: true,
                    select: function(event, ui)
                         {
                         $('#id').val(ui.item.id);
                         }
                    });

            });
        </script>

    </head>
    <body>
	<form name="form1" method="post" action="z-submit.php">
        <p>Utente: <input type="text" id="utente" /></p>
        <div id="email" style="border:2px solid red;width:200px;height:200px;"></div>
		</form>
 </body>
</html>
