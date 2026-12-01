<?	
	$url = $_SERVER['HTTP_REFERER'];  //page that we came from
	header("Location: $url");  // There can not be any text sent to the browser before this
?>
