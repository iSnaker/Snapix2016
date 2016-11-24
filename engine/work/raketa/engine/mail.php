<?php

$req = $_POST;
$action = $req['action'];

print_r($req['data']);

if ($action == "sendMail"){
    $message =  $req['message'];
    sendMail($message);
}

function sendMail($mes){
    $to      = 'w.troshin@gmail.com';
    //$to = 'isnaker@me.com';
    $subject = 'Заявка';
    $message = "<b>Новая заявка</b><br><small>Создана ".date("d.m.y \в G:i")."</small><br><br>".$mes;

    $headers  = 'MIME-Version: 1.0' . "\r\n";
    $headers .= 'Content-type: text/html; UTF-8' . "\r\n";
    $headers .= 'From: orders@raketa.ru' . "\r\n" .
        'Cc: isnapix@gmail.com'. "\r\n" .
        'Reply-To: orders@raketa.ru' . "\r\n" .
        'X-Mailer: PHP/' . phpversion();

    if (mail($to, $subject, $message, $headers)) {
        echo "Сообщение принято к отправке";
    } else {
        echo "Произошла ошибка - сообщение не отправлено".error_get_last();
    }
}
$response = "ошибка";
@header("Content-Type : application/json");
header('charset: UTF-8');
print json_encode($response);

