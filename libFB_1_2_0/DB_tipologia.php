<?php
/***==============================================================================
  Aggiorna tipologia iscritto dal versamento
============================================================================= */

class DB_tipologia      extends DB
{       
        public $iscritto  ='';
        public $importo  ='';
                                                      
    public function __construct($iscritto,$importo)       
           { 
           $this->iscritto   = $iscritto;         // numero iscritto
           $this->importo    = $importo;          // versamento 
           }   
             
    public function upd_tipologia()       
           {
              $con = "mysql:host=".self::$host.";dbname=".self::$db."";
              $PDO = new PDO($con,self::$user,self::$pw);
              $PDO->beginTransaction();
           // sostenitore         
           if ($this->importo > 20) 
              {  $sql="UPDATE ".self::$pref."isc 
                      SET tipologia = '2'  
                      WHERE numero_iscrizione = $this->iscritto  and
                            stato ='I' and tipologia < 3";
                	$PDO->exec($sql);    
                    $PDO->commit();
              }
           if ($this->importo < 21)  
              {
                $sql="UPDATE ".self::$pref."isc 
                      SET tipologia = '1'  
                      WHERE numero_iscrizione = $this->iscritto  and
                            stato ='I' and tipologia < 3";
                	$PDO->exec($sql);    
                    $PDO->commit();
              }
           }

} 
?>