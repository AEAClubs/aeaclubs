<?php
header('Content-disposition: attachment; filename=AEAGCE-Application.pdf');
header('Content-type: application/pdf');
readfile('AEAGCE-Application.pdf');
?>