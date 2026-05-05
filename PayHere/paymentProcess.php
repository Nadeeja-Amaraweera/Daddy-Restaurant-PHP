<?php
session_start();
$merchant_id = "1228166";
$order_id = uniqid();
$amount = $_SESSION['total'];
$currency = "LKR";
$name=$_SESSION["name"];
$email=$_SESSION['email'];
$merchant_secret = "Mzc1MzQwNTY4NjI0OTg2NjE0NDEwNjc0NDgwNjcxMzQxMzE4MTI=";

$hash = strtoupper(
    md5(
        $merchant_id .
        $order_id .
        number_format($amount, 2, '.', '') .
        $currency .
        strtoupper(md5($merchant_secret))
    )
);

$valueArray = [];
$valueArray["merchant_id"] = $merchant_id;
$valueArray["order_id"] = $order_id;
$valueArray["amount"] = $amount;
$valueArray["currency"] = $currency;
$valueArray["hash"] = $hash;

$valueArray["name"]=$name;
$valueArray["email"]=$email;

$jsonObj = json_encode($valueArray);

echo $jsonObj;
