<?php
include_once('1.php');

    session_start();
    if ($_SESSION['error'] == "true") {
        header ('Location: index.php');
    }else {
?>
<html>
    <head>
    <title>Адменистрирование</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link rel="stylesheet" type="text/css" href="css\db.css" />
    <script type="text/javascript" src="js/jQuery.js"></script>
    <script type="text/javascript">
        $(function() {
            $(".st, .upd, .del, .upd_u, .del_u, .addz, .addu").mouseenter(function(){
                $(this).css({"background": "#bbbbff"});
            });
            $(".st, .upd, .del, .upd_u, .del_u, .addz, .addu").mouseleave(function(){
                $(this).css({"background": "#ddddff"});
            });
        });
    </script>
    </head>
    <body>
        <div id="head">Hello <?=$_SESSION['login']?></div>
        <?php
            $database = "zolotieruki";
            $db = mysql_connect('localhost','root','') or die("Could not connect: " . mysql_error());
            
            mysql_select_db($database, $db);
            mysql_query("SET NAMES 'cp1251'");
            
            $query = mysql_query('SELECT * FROM `orders`');
            
            if (!$query) {print (mysql_error());}
        ?>
        <div id="telo">
            <div id="menu_st">
                <div class="gst">order_status</div>
                <div class="st">New</div>
                <div class="st">Cancelled</div>
                <div class="st">Done</div>
                <div class="st">Active</div>
                <div class="gst">client_status</div>
                <div class="st">Normal</div>
                <div class="st">Loyal</div>
                <div class="st">Backlist</div>
            </div>
            <div>
            <?php
            
                // вывод заказа
                print('<table>');
                while ($row = mysql_fetch_object($query)) {
                    
                   
                    
                    echo '<tr class="trb" style="background: #aaf"><th>№</th>
                                                                   <th>Ф.И.О.</th>
                                                                   <th>order_status</th>
                                                                   <th>client_status</th>
                                                                   <th>address</th>
                                                                   <th>date_created</th>
                                                                   <th>date_order</th>
                                                                   <th>express_order</th>
                                                                   <th>comment</th></tr>';
                    echo '<tr class="trb '.$row->order_status.'">
                          <td >'      .$row->id.              '</td>';
                    echo '<td>'       .$row->client_name.     '</td>';
                    echo '<td>'       .$row->order_status.    '</td>';
                    echo '<td>'       .$row->client_status.    '</td>';
                    echo '<td>'       .$row->address.          '</td>';
                    echo '<td>'       .$row->date_created.           '</td>';
                    echo '<td>'       .$row->date_order.             '</td>';
                    echo '<td>'       .$row->express_order.          '</td>';
                    echo '<td>'       .$row->comment.                '</td>';
                    ?>
                    <td>
                        <a href="updz.php?id=<?=$row->id?>"><div class="upd">Изменить</div></a>
                        <a href="engine.php?but=del&id=<?=$row->id?>"><div class="del">Удалить</div></a>
                    </td>
                    <?
                    echo'</tr>';
                    
                    
                    // вывод услуг для заказа
                    
                    $order = mysql_query('SELECT * FROM `client_orders` WHERE `order_number`='.$row->id);
                    if (!$order) {print ('не удалось получить данные о заказе').mysql_error();}
                    
                    echo '<tr class="trb"><td style="background: #e0e0f0" colspan="9">ИНФОРМАЦИЯ О ЗАКАЗЕ</td></tr><tr>';
                        
                    echo '<tr class="trb order-head" style="background: #ccf; text-align: center;"><th></th>
                                                                                        <th colspan=2>service</th>
                                                                                        <th></th>
                                                                                        <th>count</th>
                                                                                        <th colspan=3>price</th>
                                                                                        <th>summ</th>
                                                                                        </tr>';
                    $summ = 0;
                    while ($orderRow = mysql_fetch_object($order))
                    {
                        echo '<tr class="trb" style="background: #e0e0f0; text-align: center;" ><td></td>
                                                                                                    <td colspan=2>'.$orderRow->service.'</td>
                                                                                                    <td></td>
                                                                                                    <td>'.$orderRow->count.'</td>
                                                                                                    <td colspan=3>'.$orderRow->price.' рублей </td>
                                                                                                    <td>'.$orderRow->price *$orderRow->count.' рублей</td>
                                                                                                    <td><a href="editService.php?id='.$orderRow->id.'"><div class="upd_u">Изменить</div></a>
                                                                                                        <a href="engine.php?but=deleteService&id='.$orderRow->id.'"><div class="del_u">Удалить</div></a></td></tr>';
                        $summ += $orderRow->price *$orderRow->count;
                    }
                    ?>
                    <tr>
                        <td></td><td><a href="addService.php?order_number=<?=$row->id?>"><div class="addu" >Добавить услугу</div></a></td>
                    </tr>
                    
                    <?
                    echo '<tr class="trb" style="background: #e0e0f0"><td ></td>
                                                                      <td colspan=4> ОБЩАЯ СУММА </td>
                                                                      <td colspan=4>'.$summ.' рублей </td></tr>';
                    echo "<tr><td colspan=9></td></tr>";
                  
                }
                ?>
                <tr>
                    <td></td><td><a href="addz.php"><div class="addz">Добавить заказ</div></a></td>
                </tr>
                </table>
        </div>
    </body>
</html>
<?
}
?>