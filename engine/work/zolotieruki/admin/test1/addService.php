<?php
    session_start();
    if ($_SESSION['error'] == "true") header ('Location: index.php');
?>
<html>
    <head>
        <title>addService</title>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <link rel="stylesheet" type="text/css" href="css/addz.css" />
        <script type="text/javascript" src="js/jQuery.js"></script>
    </head>
    <body>
        <div id="head"><a href="dbtest.php">НАЗАД</a><span> Добавить услугу</span></div>
        <form action="engine.php?but=addService&order_number=<?=$_REQUEST['order_number']?>" method="post">
        <div id="form_box_1">
            <label>service: </label><input name="service" type="text"/><br />
            <label>count: </label><input name="count" type="text"/><br />
            <label>price: </label><input name="price" type="text"/><br />
            <input type="submit" value="Добавить"/>
        </div>
        </form>
    </body>
</html>