<?php
    $database = "zolotieruki";
    $db = mysql_connect('localhost','root','') or die("Could not connect: " . mysql_error());
    mysql_select_db($database, $db);
    //
    mysql_query("SET NAMES 'cp1251'");
    mysql_query("SET CHARACTER SET 'cp1251'");
    mysql_query("SET SESSION collation_connection = 'cp1251'");
    //
    $type = $_POST['type'];
    $id = $_POST['id'];
    $order_number = $_POST['order_number'];
    $count = $_POST['count'];
    //
    if ($type=="minus"){
        mysql_query("UPDATE `client_orders` SET count = '$count', order_number = '$order_number' WHERE id='$id'");
    } else if ($type=="plus"){
        mysql_query("UPDATE `client_orders` SET count = '$count', order_number = '$order_number' WHERE id='$id'");
    } else if ($type=="del"){
        mysql_query("DELETE FROM `client_orders` WHERE `id`='$id'");
    }
?>