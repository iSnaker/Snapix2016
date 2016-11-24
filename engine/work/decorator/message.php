<?php
header("Content-Type: text/html; charset=utf-8");
$to = "2083177@mail.ru";
//$to = "isnaker@me.com";

$from = $_POST["user"];
$message = $_POST["message"];
$message = str_replace("\n","<br>\n", $message);
$message = "<center>
<table width=600 border=0>
<tr><td colspan=2><font size=7><b>Сообщение</b></font></td></tr>
<tr><td><font size=3><b>От:</b> $from</font></td></tr>
<tr><td colspan=2><hr></td></tr>
<tr><td colspan=2 valign=top><b>Сообщение:</b></td></tr>
<tr><td colspan=2 height=100 valign=top>$message </td></tr>
<tr><td colspan=2><hr></td></tr>
<tr><td colspan=2 font-size=1><small>Система доставки сообщений <a href=http://www.snapix.ru>Snapix</a></small></td></tr>
</table></center>";



$subject="Сообщение для студии Золотые руки"; 

$headers= "MIME-Version: 1.0\r\n";
$headers .= "Content-type: text/html; charset=utf-8\r\n"; 
$headers .= "From: Zolotieruki.com Mail System <2083177@mail.ru>\r\n"; 

//echo $message;

if (mail($to, "Сообщение для студии Золотые руки", $message,  $headers)) { 
        echo "Сообщение принято к отправке"; 
} else { 
    echo "Произошла ошибка - сообщение не отправлено".error_get_last(); 
} 

header("Location: index.php"); 

echo "<a href='index'>Назад на главную</a>"

?>