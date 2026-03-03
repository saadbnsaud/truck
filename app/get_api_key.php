<?php
// إعداداتك
$baseUrl = "https://app-stg.petroapp.app/webservice/get_apiKey";
$username = "rashidimoma@hotmail.com";
$password = "Mm@102030";

// إعداد الـ POST
$postData = [
    'username' => $username,
    'password' => $password
];

// تهيئة CURL
$ch = curl_init($baseUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));

// تنفيذ الطلب
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// عرض النتائج
echo "HTTP Status: $httpCode\n";
echo "Response: $response\n";

// تحويل الرد إلى مصفوفة PHP للتعامل معها
$data = json_decode($response, true);
if(isset($data['success']) && $data['success'] === true) {
    echo "API Key: " . $data['data']['api_key'] . "\n";
} else {
    echo "خطأ: " . $data['message'] . "\n";
}
