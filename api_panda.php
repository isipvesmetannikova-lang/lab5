<?php
$token = 'RWcOpxN5ypzNtIZSxSLlKBttDRFtzqFXbYfX_FP5bOMGrmpsJEM';

$url = 'https://api.pandascore.co/videogames?token=' . $token;

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json']);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);

if (is_array($data) && count($data) > 0) {
    echo "✅ API работает! Загружено " . count($data) . " игр.<br><br>";
    echo "<pre>";
    print_r(array_slice($data, 0, 3));
    echo "</pre>";
} else {
    echo "❌ Ошибка: ";
    print_r($data);
}
?>