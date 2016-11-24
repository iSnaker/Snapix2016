<?php
header("Content-Type: text/html; charset='utf-8'");
$req = $_POST;
$action = $req['action'];
$mail = 'steamrus89@mail.ru';

if ($action == "form"){
    $message =  $req['message'];
    sendMail($message, "Заказ!",$mail);
}

if ($action == "product"){
    $message =  $req['message'];
    sendMail($message, "Заказ товара.",$mail);
}

if ($action == "call"){
    $message =  $req['message'];
    sendMail($message, "Заявка на звонок",$mail);
}


function sendMail($mes,$subj,$address){
    $to = $address;

    $subject = $subj;
    $message = "<b>Сообщение на тему ".$subj."</b><br><small>создано ".date("d.m.y \в G:i")."</small><br><hr><br>".$mes;

    $headers  = 'MIME-Version: 1.0' . "\r\n";
    $headers .= 'Content-Type: text/html; charset="utf-8"'."\n";
    $headers .= 'From: mail@avtoshtorki-kolomna.ru' . "\r\n" .
        'Cc: isnaker@me.com'. "\r\n" .
        'Reply-To: mail@avtoshtorki-kolomna.ru' . "\r\n" .
        'X-Mailer: PHP/' . phpversion();

    if (mail($to, $subject, $message, $headers)) {
        echo "Сообщение принято к отправке";
    } else {
        echo "Произошла ошибка - сообщение не отправлено".error_get_last();
    }
}



