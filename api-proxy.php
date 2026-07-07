<?php
/**
 * api-proxy.php — StudyWithHadoo
 *
 * Proxy sederhana supaya API key Anthropic tidak terekspos di browser
 * dan request dari arena.html tidak kena CORS.
 *
 * CARA SETUP:
 * 1. Isi ANTHROPIC_API_KEY di bawah dengan API key kamu dari console.anthropic.com
 * 2. Taruh file ini satu folder dengan studywithhadoo.html, iqtest.html, arena.html
 * 3. JANGAN upload/commit file ini ke tempat publik dengan API key sudah terisi.
 */

define('ANTHROPIC_API_KEY', 'sk-ant-api03-xxxxxxxxxxxxxxxxx');
define('ANTHROPIC_VERSION', '2023-06-01');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed. Gunakan POST.']);
    exit;
}

if (ANTHROPIC_API_KEY === 'MASUKKAN_API_KEY_KAMU_DI_SINI' || trim(ANTHROPIC_API_KEY) === '') {
    http_response_code(500);
    echo json_encode(['error' => 'API key belum di-set di api-proxy.php. Buka file ini dan isi ANTHROPIC_API_KEY.']);
    exit;
}

$body = file_get_contents('php://input');
if ($body === false || trim($body) === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Request body kosong.']);
    exit;
}

$ch = curl_init('https://api.anthropic.com/v1/messages');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $body,
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'x-api-key: ' . ANTHROPIC_API_KEY,
        'anthropic-version: ' . ANTHROPIC_VERSION,
    ],
    CURLOPT_TIMEOUT => 60,
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

if ($response === false) {
    http_response_code(502);
    echo json_encode(['error' => 'Gagal menghubungi Anthropic API: ' . $curlError]);
    exit;
}

http_response_code($httpCode ?: 500);
echo $response;
