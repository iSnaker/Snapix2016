<?php
    session_start();
    if ($_SESSION['error'] == "true") header ('Location: index.php');
    $database = "zolotieruki";
    $db = mysql_connect('localhost','root','') or die("Could not connect: " . mysql_error());
    mysql_select_db($database, $db);
    mysql_query("SET NAMES 'cp1251'");
    $query = mysql_query("SELECT * FROM `client_orders` WHERE id='".$_REQUEST['id']."' limit 1");
    if (!$query) {print (mysql_error());}
?>
<html>
    <head>
        <title>editService</title>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <link rel="stylesheet" type="text/css" href="css/addz.css" />
        <script type="text/javascript" src="js/jQuery.js"></script>
    </head>
    <body>
        <div id="head"><a href="dbtest.php">НАЗАД</a><span> Изменить услугу</span></div>
        <form action="engine.php?but=editService&id=<?=mysql_result($query, 0, 'id')?>" method="post">
        <div id="form_box_1">
            <label>service: </label><input name="service" type="text" value="<?=mysql_result($query, 0, 'service')?>"/><br />
            <label>count: </label><input name="count" type="text" value="<?=mysql_result($query, 0, 'count')?>"/><br />
            <label>price: </label><input name="price" type="text" value="<?=mysql_result($query, 0, 'price')?>"/><br />
            <input type="submit" value="Изменить"/>
        </div>
        </form>
    </body>
</html>