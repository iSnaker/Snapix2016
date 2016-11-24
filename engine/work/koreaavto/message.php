<?php
header("Content-Type: text/html; charset=utf-8");
$to = "KoreaAvtozapchast@yandex.ru";
//$to = "isnaker@me.com";

$from = $_POST["from"];
$message = $_POST["message"];
$quest = $_POST["quest"];
$code = $_POST["code"];

$message = "<center>
<table width=600 border=0>
<tr><td colspan=2><font size=7><b>Сообщение</b></font></td></tr>
<tr><td><font size=3><b>Контактная информация:</b> $from</font></td></tr>
<tr><td colspan=2><hr></td></tr>
<tr><td><b>Вопрос касается</b></td><td> $quest</td> </tr>
<tr><td>Код запчасти</td><td> $code </td> </tr>
<tr><td colspan=2><hr></td></tr>
<tr><td colspan=2 valign=top><b>Сообщение</b></td></tr>
<tr><td colspan=2 height=100 valign=top><b >$message </b></td></tr>
<tr><td colspan=2><hr></td></tr>
<tr><td colspan=2 font-size=1><small>Система доставки сообщений <a href=http://www.snapix.ru>Snapix</a></small></td></tr>
</table></center>";

$subject="Сообщение для Корея-Авто"; 

$headers= "MIME-Version: 1.0\r\n";
$headers .= "Content-type: text/html; charset=utf-8\r\n"; 
$headers .= "From: Korea-Auto Mail System <KoreaAvtozapchast@yandex.ru>\r\n"; 

//echo $message;

if (mail($to, "Сообщение для Корея-Авто", $message,  $headers)) { 
        echo "Сообщение принято к отправке"; 
} else { 
    echo "Произошла ошибка - сообщение не отправлено".error_get_last(); 
} 

header("Location: index.php"); 

echo "<a href=index.php>Назад на главную</a>"

?>