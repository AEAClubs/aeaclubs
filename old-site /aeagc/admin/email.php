
<?php

	$fd = popen("/usr/sbin/sendmail -t","w") or die("Couldn't Open Sendmail");
	fputs($fd, "To: scsexton@gmail.com \n");
	fputs($fd, "From: AEAGC Website \n");
	fputs($fd, "Subject: Inventory Return Request \n");
	fputs($fd, "X-Mailer: PHP3 \n\n");
	fputs($fd, "Testing. \n");
	pclose($fd); 
	
?>