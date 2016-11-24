$(document).ready(function()
{
    $("body").animate({opacity: 1},1000);
});

 var link;


$('a').click(function()
{   
link = $(this).attr('href');
$('body').animate({opacity:0},2000);
return false;         
});