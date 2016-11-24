<?php
    session_start();
    if ($_SESSION['error'] == "true") header ('Location: index.php');
    $database = "zolotieruki";
    $db = mysql_connect('localhost','root','') or die("Could not connect: " . mysql_error());
    mysql_select_db($database, $db);
    mysql_query("SET NAMES 'cp1251'");
    $query = mysql_query("SELECT * FROM `orders` WHERE id='".$_REQUEST['id']."'");
    if (!$query) {print (mysql_error());}
?>
<html>
    <head>
            <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>ubdz</title>
        <link rel="stylesheet" type="text/css" href="css/addz.css" />
        <script type="text/javascript" src="js/jQuery.js"></script>
    </head>
    <body>
        <div id="head"><a href="dbtest.php">НАЗАД</a><span> Изменение запеси</span></div>
        <form action="engine.php?but=updz&id=<?=$_REQUEST['id']?>" method="post">
        <div id="form_box_1">
            <label>date_created: </label><input name="date_created" type="text" value="<?=mysql_result($query, 0, 'date_created')?>"/><br />
            <label>date_order: </label><input name="date_order" type="text" value="<?=mysql_result($query, 0, 'date_order')?>"/><br />
        </div>
        <div id="form_box_2">
            <label>address: </label><input name="address" type="text" value="<?=mysql_result($query, 0, 'address')?>"/><br />
            <label>client_name: </label><input name="client_name" type="text" value="<?=mysql_result($query, 0, 'client_name')?>"/><br />
            <label>order_status: </label><select name="order_status">
                                             <option value="New">New</option>
                                             <option value="Cancelled">Cancelled</option>
                                             <option value="Done">Done</option>
                                             <option value="Active">Active</option>
                                         </select><br />
            <label>client_status: </label><select name="client_status">
                                              <option value="Normal">Normal</option>
                                              <option value="Loyal">Loyal</option>
                                              <option value="Blacklist">Blacklist</option>
                                          </select><br />
            <label>comment: </label><textarea name="comment"><?=mysql_result($query, 0, 'comment')?></textarea><br /><br /><br /><br /><br />
            <input type="submit" value="Изменить"/>
        </div>
        </form>
    </body>
</html>