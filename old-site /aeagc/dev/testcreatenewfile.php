<h2>Member Form</h2>
<form method="post" action="myfile.php">
  Username: <input name="username" type="text" /><br />
  Message:<br />
  <textarea name="message" rows="15" cols="40">
  </textarea><br />
  <input type="submit" />
</form>

<?php
	$text = $_POST["message"];
	$myfile = username;
	$fh = fopen($myfile . ".php", "w");
	if ($fh) {
		fwrite ($fh, $text);
		fclose ($fh);
		echo ("File written");
	}
	else {
		echo ("File was not written");
	}
?>