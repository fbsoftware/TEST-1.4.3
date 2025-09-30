<?php
$DB  = new DB();
$tmp = new TMP('admin');
$tmp->read_tmp();
require_once(DB::$dir_base."connectDB.php");
?>