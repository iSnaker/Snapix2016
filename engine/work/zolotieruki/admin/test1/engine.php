<?php
    session_start();
    if ($_SESSION['error'] == "true") header ('Location: index.php');
    $database = "zolotieruki";
    $db = mysql_connect('localhost','root','') or die("Could not connect: " . mysql_error());
    mysql_select_db($database, $db);
    mysql_query("SET NAMES 'cp1251'");
    
    class za_db {
        
        var $order_s;
        var $client_s;
        var $sort;
        
        function sort_db($order_status, 
                         $client_status, 
                         $sort) {
            $query = mysql_query("SELECT * FROM `orders` WHERE order_status='$order_status' and client_status='$client_status' GET $sort");
            if (!$query) print (mysql_error());
        }
        function addOrder($client_name, 
                          $order_status, 
                          $client_status, 
                          $address, 
                          $date_created, 
                          $date_order, 
                          $express_order, 
                          $comment) {
            mysql_query("INSERT INTO `orders` (client_name, 
                                               order_status, 
                                               client_status, 
                                               address, 
                                               date_created, 
                                               date_order, 
                                               express_order, 
                                               comment) values('$client_name', 
                                                               '$order_status', 
                                                               '$client_status', 
                                                               '$address', 
                                                               '$date_created', 
                                                               '$date_order', 
                                                               '$express_order', 
                                                               '$comment')") or die(mysql_error());
        }
        function editOrder($client_name, 
                         $order_status, 
                         $client_status, 
                         $address, 
                         $date_created, 
                         $date_order, 
                         $express_order, 
                         $comment, 
                         $id) {
            mysql_query("UPDATE `orders` SET client_name = '$client_name', 
                                             order_status='$order_status', 
                                             client_status='$client_status', 
                                             address='$address', 
                                             date_created='$date_created', 
                                             date_order='$date_order', 
                                             express_order='$express_order', 
                                             comment='$comment' WHERE id='$id'") or die(mysql_error());
        }
        function deleteOrder($id) {
            mysql_query("DELETE FROM `orders` WHERE id='$id'") or die(mysql_error());
        }
        function addService($order_number, $service, $count, $price)
        {
            mysql_query("INSERT INTO `client_orders` (order_number, 
                                                      service, 
                                                      count, 
                                                      price) values('$order_number', 
                                                                    '$service', 
                                                                    '$count', 
                                                                    '$price')") or die(mysql_error());
        }
        
        function editService($id, $service, $count, $price)
        {
            mysql_query("UPDATE `client_orders` SET service = '$service', 
                                                    count='$count', 
                                                    price='$price' WHERE `id`='$id'") or die(mysql_error());
        }
        
        function deleteService($id)
        {
            mysql_query("DELETE FROM `client_orders` WHERE `id`='$id'") or die(mysql_error());
        }
    }
    
    $object = new za_db;
    
    if ($_REQUEST['but'] == "del") {
        $object->deleteOrder($_REQUEST['id']);
        header ('Location: dbtest.php');
    } else if ($_REQUEST['but'] == "addz") {
        $object->addOrder($_REQUEST['client_name'], 
                          $_REQUEST['order_status'], 
                          $_REQUEST['client_status'], 
                          $_REQUEST['address'], 
                          $_REQUEST['date_created'], 
                          $_REQUEST['date_order'], 
                          0, 
                          $_REQUEST['comment']);
        header ('Location: dbtest.php');
    }else if ($_REQUEST['but'] == "updz"){
        $object->editOrder($_REQUEST['client_name'], 
                          $_REQUEST['order_status'], 
                          $_REQUEST['client_status'], 
                          $_REQUEST['address'], 
                          $_REQUEST['date_created'], 
                          $_REQUEST['date_order'], 
                          0, 
                          $_REQUEST['comment'], 
                          $_REQUEST['id']);
        header ('Location: dbtest.php');
    }else if ($_REQUEST['but'] == "addService"){
        $object->addService($_REQUEST['order_number'], 
                            $_REQUEST['service'], 
                            $_REQUEST['count'], 
                            $_REQUEST['price']);
        header ('Location: dbtest.php');
    }else if ($_REQUEST['but'] == "editService"){
        $object->editService($_REQUEST['id'], 
                             $_REQUEST['service'], 
                             $_REQUEST['count'], 
                             $_REQUEST['price']);
        header ('Location: dbtest.php');
    }else if ($_REQUEST['but'] == "deleteService"){
        $object->deleteService($_REQUEST['id']);
        header ('Location: dbtest.php');
    }else{
        echo $_REQUEST['but']." - ".$_REQUEST['id'];
    }

?>