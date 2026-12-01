
<?php

	$fd = popen("/usr/sbin/sendmail -t","w") or die("Couldn't Open Sendmail");
	fputs($fd, "To: yellowkazoo@gmail.com \n");
	fputs($fd, "From: HIC Website \n");
	fputs($fd, "Subject: Tool Return Request \n");
	fputs($fd, "X-Mailer: PHP3 \n\n");
	fputs($fd, "Testing. \n");
	pclose($fd); 
	
?>