<?php
/**===========================================================================
  Classe per la gestione delle testate di tabella
============================================================================= */
class fieldt          
{ 
  public $lung   = 0;    // lunghezza campo database
  public $label  = "";   // label campo testata
  
        public function __construct($label,$lung)       
               { $this->lung     = $lung;
                 $this->label    = $label;
               }        
                       
        public function field()   // input disabled
               {    
               echo "<input disabled='disabled' class='blue' 
               value='$this->label' size='$this->lung'>"; 
               } 
        public function field_ck()   // input checkbox abilitato
               {    
               echo "<input class='blue' type='checkbox'
               value='$this->label' size='$this->lung'>"; 
               } 
}
?>