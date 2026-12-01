<?php

// Uncomment to turn on error reporting 
//error_reporting(E_ALL);

define("_LIBPATH","./lib/");
require_once _LIBPATH . "site.php";

$site = new CSite("./site.xml",true);
$site->Run();

?>
