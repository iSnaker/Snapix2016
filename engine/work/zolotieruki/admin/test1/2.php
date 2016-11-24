<?php
include_once('1.php');


$orders = getAllOrders();
$jsondata = json_decode($orders,true);


for ($i=0; $i < count($jsondata); $i++)
{
  print $jsondata[$i]['id'].'<br>'.
        $jsondata[$i]['name'].'<br>'.
        $jsondata[$i]['order_status'].'<br>';  
}


?>