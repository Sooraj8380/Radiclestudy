<?php

/**
 * Quick WhatsApp Test Script — MSG91
 * Tests sending a demo enquiry message to a given number.
 * Run: php test_whatsapp.php
 */

$authKey          = '568925Apzx7sh0kxB6ab20d09P1';
$integratedNumber = '919946212346';
$namespace        = '12fc6f6b_d1b3_47fe_8d17_5df991485d78';

// ✅ Target phone number (India — 91 prefix added)
$phone = '918089118380';

// Template: student_enquiry_thankyou
// Placeholders: body_1 = Student Name
$payload = [
    'integrated_number' => $integratedNumber,
    'content_type'      => 'template',
    'payload'           => [
        'messaging_product' => 'whatsapp',
        'type'              => 'template',
        'template'          => [
            'name'      => 'student_enquiry_thankyou',
            'language'  => [
                'code'   => 'en',
                'policy' => 'deterministic',
            ],
            'namespace' => $namespace,
            'to_and_components' => [
                [
                    'to'         => [$phone],
                    'components' => [
                        'body_1' => [
                            'type'  => 'text',
                            'value' => 'Test Student',
                        ],  
                    ],  
                ],
            ],
        ],
    ],
];

$apiUrl = 'https://api.msg91.com/api/v5/whatsapp/whatsapp-outbound-message/bulk/';

$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'authkey: ' . $authKey,
    'Content-Type: application/json',
    'Accept: application/json',
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

echo "=== MSG91 WhatsApp Test ===\n";
echo "To: $phone\n";
echo "Template: student_enquiry_thankyou\n";
echo "HTTP Code: $httpCode\n";

if ($curlError) {
    echo "CURL Error: $curlError\n";
} else {
    $decoded = json_decode($response, true);
    echo "Response:\n";
    echo json_encode($decoded, JSON_PRETTY_PRINT) . "\n";

    if ($httpCode === 200 && isset($decoded['type']) && $decoded['type'] === 'success') {
        echo "\n✅ MESSAGE SENT SUCCESSFULLY!\n";
    } else {
        echo "\n❌ FAILED — Check response above.\n";
    }
}
