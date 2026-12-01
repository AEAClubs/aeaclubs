<?php
header('Content-disposition: attachment; filename=AEAGC-Application.pdf');
header('Content-type: application/pdf');
readfile('AEAGC-Application.pdf');
?>