<?php
    session_start();
    if ($_SESSION['error'] == "true") header ('Location: index.php');
    
?>
<html>
    <head>
        <title>addz</title>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <link rel="stylesheet" type="text/css" href="css/addz.css" />
        <script type="text/javascript" src="js/jQuery.js"></script>
    </head>
    <body>
        <div id="head"><a href="dbtest.php">НАЗАД</a><span> Добавить запесь</span></div>
        <form action="engine.php?but=addz" method="post">
        <div id="form_box_1">
            <label>date_created: </label><input type="date" name="date_created" type="text"/><br />
            <label>date_order: </label><input  type="date" name="date_order" type="text"/><br />
        </div>
        <div id="form_box_2">
            <label>address: </label><input name="address" type="text"/><br />
            <label>client_name: </label><input name="client_name" type="text"/><br />
            <label>order_status: </label><select name="client_status">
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
            <label>comment: </label><textarea name="comment"></textarea><br /><br /><br /><br /><br />
            <input type="submit" value="Добавить"/>
        </div>
        </form>
    </body>
</html>