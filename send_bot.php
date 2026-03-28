<?php
// ===================================================
// ULTIMATE SPAM BOT - TANPA BATAS
// JANGAN DIGUNAKAN UNTUK HAL ILEGAL!
// ===================================================

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$botToken = $_POST['botToken'] ?? '';
$chatId = $_POST['chatId'] ?? '';
$pesan = $_POST['pesan'] ?? '';
$index = $_POST['index'] ?? 1;

if (empty($botToken) || empty($chatId) || empty($pesan)) {
    echo json_encode(['success' => false, 'error' => 'Parameter tidak lengkap']);
    exit;
}

// Format pesan dengan timestamp
$pesan = $pesan . "\n\n---\n📨 Pesan ke-#$index\n🕐 " . date('Y-m-d H:i:s') . "\n🤖 via Irfan Cloud Bot";

// Kirim ke Telegram
$url = "https://api.telegram.org/bot$botToken/sendMessage";
$data = [
    'chat_id' => $chatId,
    'text' => $pesan,
    'parse_mode' => 'HTML',
    'disable_web_page_preview' => true
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode == 200) {
    $result = json_decode($response, true);
    if ($result['ok']) {
        echo json_encode(['success' => true, 'result' => $result]);
    } else {
        echo json_encode(['success' => false, 'error' => $result['description']]);
    }
} else {
    echo json_encode(['success' => false, 'error' => "HTTP $httpCode"]);
}
?>