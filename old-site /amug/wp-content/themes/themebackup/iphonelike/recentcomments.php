<?php
$comments = get_comments('status=approve&number=5');
foreach($comments as $comm) {
  if(trim($comm != "")) {
   echo '<li>'.$comm->comment_author.' says: '.shorten_string($comm->comment_content,15).'</li>';
   }
}
?>