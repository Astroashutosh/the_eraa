<?php

$merchantID='SB_geongangmi';

$amount=1;
$orderid=rand(111111,999999);
$name="Ram Yadav";
$email="ram@gmail.com";
$mobile="9040404223";
$description="testing payment";
$country="India";
$callback_url=url('molpay/order_payments/payment_callback');

$secretkey = "202b41bc6ab76afc685410dd3d738e3d";
$verifykey = "f8408cc90ce9039428057eee3543c34b";


$vcode = md5($amount.$merchantID.$orderid.$secretkey);

//https://pay.merchant.razer.com/RMS/pay/
//https://sandbox.merchant.razer.com/RMS/pay/


?>
<form action='https://sandbox.merchant.razer.com/RMS/pay/<?=$merchantID;?>/' method=POST >
<input type='text' name='amount' value="<?=$amount;?>">
<input type='hidden' name='orderid' value="<?=$orderid;?>">
<input type='hidden' name='bill_name' value="<?=$name;?>">
<input type='hidden' name='bill_email' value="<?=$email;?>">
<input type='hidden' name='bill_mobile' value="<?=$mobile;?>">
<input type='hidden' name='bill_desc' value="<?=$description;?>">
<input type='hidden' name='country' value="<?=$country;?>">
<input type='hidden' name='vcode' value="<?=$vcode;?>">
<input type='hidden' name='callbackurl' value="<?=$callback_url;?>">
<input type='hidden' name='returnurl' value="<?=$callback_url;?>">
<input type='hidden' name='cancelurl' value="<?=$callback_url;?>">
<input type='submit' value='PAY NOW'>
</form>