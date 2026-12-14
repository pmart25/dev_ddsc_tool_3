<?php
// function getUserIP()
// {
//     // Get real visitor IP behind CloudFlare network
//     if (isset($_SERVER["HTTP_CF_CONNECTING_IP"])) {
//         $_SERVER['REMOTE_ADDR'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
//         $_SERVER['HTTP_CLIENT_IP'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
//     }
//     $client  = @$_SERVER['HTTP_CLIENT_IP'];
//     $forward = @$_SERVER['HTTP_X_FORWARDED_FOR'];
//     $remote  = @$_SERVER['REMOTE_ADDR'];
//
//     if(filter_var($client, FILTER_VALIDATE_IP))
//     {
//         $ip = $client;
//     }
//     elseif(filter_var($forward, FILTER_VALIDATE_IP))
//     {
//         $ip = $forward;
//     }
//     else
//     {
//         $ip = $remote;
//     }
//
//     return $ip;
// }
//
//
// $user_ip = getUserIP();
//
// if (!empty($user_ip) && !in_array($user_ip, ['31.11.218.44', '149.224.172.104', '77.0.69.178']))
// {
//     echo '<p>Am Freitag, den 05.03.2021, werden wir ab 16:00 Uhr Arbeiten am Datenschutz-Management-Portal vornehmen, während derer es vorübergehend nicht erreichbar sein wird. Wir bitten um Ihr Verständnis!</p>';
//     exit;
// }

Yii::setAlias('@common', dirname(__DIR__));
Yii::setAlias('@frontend', dirname(dirname(__DIR__)) . '/frontend');
Yii::setAlias('@console', dirname(dirname(__DIR__)) . '/console');
Yii::setAlias('@uploads', dirname(dirname(__DIR__)) . '/uploads');
