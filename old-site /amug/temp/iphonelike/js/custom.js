var $j = jQuery.noConflict();

function my_kwicks(){
$j('.kwicks').kwicks({
duration: 300,
max: 200,
spacing: 0
});
}

$j(document).ready(function(){
my_kwicks();
});