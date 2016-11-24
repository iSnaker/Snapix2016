<?php
$xml = simplexml_load_file("price.xml");
/* Перебираем полученные элементы */

//$connect = mysql_connect('localhost','root','');
$connect = mysql_connect('localhost','snapixru_elfa','elfa123');
mysql_select_db('snapixru_elfa');

mysql_query("SET NAMES utf8");
mysql_set_charset('utf8');

foreach ($xml as $xmlItem){
    $url = str_replace(' ','_',$xmlItem->Name);
    $query = "INSERT INTO `shop_product` (`name`,`summary`,`meta_title`,`description`,`sku_id`,`url`,`price`,`currency`,`min_price`,`max_price`,`sku_count`,`category_id`) VALUES ( '$xmlItem->Name','$xmlItem->Name','$xmlItem->Name', '<h1>.$xmlItem->Name.</h1>','$xmlItem->Article','$url','$xmlItem->Price','RUB','$xmlItem->Price','$xmlItem->Price','1','1')";
    $result = mysql_query($query);

    $lastid = mysql_insert_id();

    $query = "INSERT INTO `shop_category_products` (`product_id`,`category_id`) VALUES ('".$lastid."','1')";
    $result = mysql_query($query);

    if (!$result) echo 'ERROR! '.mysql_error();
}
//print $query;

//print ($xmlItem->Article.'<br>'.$xmlItem->Name.'<br>'.$xmlItem->Price.'<br><br>');

?>