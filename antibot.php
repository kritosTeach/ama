<?php
// 1. بلوكاج ديال الـ User-Agent (Bots المعروفين)
function is_bot() {
    $bots = ['google', 'bing', 'yandex', 'baiduspider', 'facebook', 'twitter', 'phish', 'netcraft', 'scanner', 'server', 'cloud'];
    $ua = strtolower($_SERVER['HTTP_USER_AGENT']);
    foreach ($bots as $bot) {
        if (strpos($ua, $bot) !== false) return true;
    }
    return false;
}

// 2. بلوكاج ديال الـ Hostname (الشركات اللي كتدير Scanning)
function is_bad_ip() {
    $ip = $_SERVER['REMOTE_ADDR'];
    $hostname = strtolower(gethostbyaddr($ip));
    $bad_hosts = ['google', 'amazon', 'aws', 'microsoft', 'azure', 'digitalocean', 'linode', 'ovh', 'hetzner', 'paloalto', 'fireeye'];
    foreach ($bad_hosts as $host) {
        if (strpos($hostname, $host) !== false) return true;
    }
    return false;
}

if (is_bot() || is_bad_ip()) {
    // إيلا كان روبوت صيفطو لـ Amazon الحقيقي باش ما يعيقش
    header("Location: https://www.amazon.de");
    exit();
}
?>
