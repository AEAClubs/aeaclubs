<?php

// A function to return the Roman Numeral, given an integer
 function numberToRoman($num)
 {
     // Make sure that we only use the integer portion of the value
     $n = intval($num);
     $result = '';
 
     // Declare a lookup array that we will use to traverse the number:
     $lookup = array('M' => 1000, 'CM' => 900, 'D' => 500, 'CD' => 400,
     'C' => 100, 'XC' => 90, 'L' => 50, 'XL' => 40,
     'X' => 10, 'IX' => 9, 'V' => 5, 'IV' => 4, 'I' => 1);
 
     foreach ($lookup as $roman => $value)
     {
         // Determine the number of matches
         $matches = intval($n / $value);
 
         // Store that many characters
         $result .= str_repeat($roman, $matches);
 
         // Substract that from the number
         $n = $n % $value;
     }
 
     // The Roman numeral should be built, return it
     return $result;
 }

// Connecting, selecting database
$dbconn = mysql_connect('aeaclubs.ipowermysql.com', 'aeagc_db', 'g4ming*science') or die('Could not connect: ' . mysql_error());
mysql_select_db('aeagc_db') or die('Could not select database');

// Performing SQL query
$query = "SELECT * from inventory";
$result = mysql_query($query) or die('Query failed: ' . mysql_error());

// Initialize array
$values = array();	# $values[rn]=times_out
$game_key = array();  # $game_key[rn]=inv_name
$rn = 0;

// Loop through games and record the number of times checked out
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
	// Game Name
	$inv_name = $line["inv_name"];
	
	// Number of times checked out
	$history = $line["history"];
	$times_out = count(explode(";", $history));	
	
	// Assign a roman numeral and fill arrays
	$game_rn = numberToRoman($rn+=1);
	$values[$game_rn] = $times_out;
	$game_key[$game_rn] = $inv_name;
}

// Create the Image
# ---- Set the size of the image
$img_width=720;
$img_height=480; 
$margins=20;


# ---- Find the size of graph by substracting the size of borders
$graph_width=$img_width - $margins * 2;
$graph_height=$img_height - $margins * 2; 
$img=imagecreate($img_width,$img_height);


$bar_width=20;
$total_bars=count($values);
$gap= ($graph_width- $total_bars * $bar_width ) / ($total_bars +1);


# -------  Define Colors ----------------
$bar_color=imagecolorallocate($img,0,64,128);
$font_color=imagecolorallocate($img,0,0,0);
$background_color=imagecolorallocate($img,240,240,255);
$border_color=imagecolorallocate($img,200,200,200);
$line_color=imagecolorallocate($img,220,220,220);


# ------ Create the border around the graph ------
imagefilledrectangle($img,1,1,$img_width-2,$img_height-2,$border_color);
imagefilledrectangle($img,$margins,$margins,$img_width-1-$margins,$img_height-1-$margins,$background_color);


# ------- Max value is required to adjust the scale	-------
$max_value=max($values);
$ratio= $graph_height/$max_value;


# -------- Create scale and draw horizontal lines  --------
$horizontal_lines=max($values);  #  20;  -- This is the default
$horizontal_gap=$graph_height/$horizontal_lines;

for($i=1;$i<=$horizontal_lines;$i++){
	$y=$img_height - $margins - $horizontal_gap * $i ;
	imageline($img,$margins,$y,$img_width-$margins,$y,$line_color);
	$v=intval($horizontal_gap * $i /$ratio);
	imagestring($img,0,5,$y-5,$v,$bar_color);  # Write Y axis text
}


# ----------- Draw the bars here ------
for($i=0;$i< $total_bars; $i++){ 
	# ------ Extract key and value pair from the current pointer position
	list($key,$value)=each($values); 
	$x1= $margins + $gap + $i * ($gap+$bar_width) ;
	$x2= $x1 + $bar_width; 
	$y1=$margins +$graph_height- intval($value * $ratio) ;
	$y2=$img_height-$margins;
	imagestring($img,0,$x1+3,$y1-10,$value,$bar_color);  # Numbers on top of bars
	imagefilledrectangle($img,$x1,$y1,$x2,$y2,$bar_color);  # Bar
	imagestring($img,0,$x1+3,$img_height-15,$key,$bar_color);  # X axis names - horizontal
//	imagestringup($img,0,$x1+3,$img_height-15,$key,$font_color);	  # X axis names - vertical - must be last to be on top

}
header("Content-type:image/png");
imagepng($img);
?>

