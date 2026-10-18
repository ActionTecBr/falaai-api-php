<?php
require __DIR__ . '/../vendor/autoload.php';

use FalaAI\Api\WhatsappApi;
use FalaAI\Configuration;

$config = (new Configuration())
    ->setHost(getenv("FALAAI_BASE_URL") ?: "https://api01-falaai.action.tec.br")
    ->setAccessToken(getenv("FALAAI_API_KEY"));
$whatsapp = new WhatsappApi(null, $config);

// EXTRACAO real (debita creditos) por VARIAS janelas - selecao = UNIAO das sobreposicoes (dedup).
// windows NAO combina com start/end (400 invalid_windows); a 2a janela e um exemplo.
// REQUIRED: file (.zip/.txt export), windows, timezone, date_format + Authorization
// OPTIONAL: gap_minutes (default 720) | min_messages (default 2) | client_reference_id
[$result] = $whatsapp->extractConversationsV1WhatsappExtractConversationsPostWithHttpInfo(
    new \SplFileObject("demo_whatsapp.zip"),
    "-3",
    "day_first",
    null,
    null,
    '[{"start":"2024-01-01 00:00","end":"2024-12-31 23:59"},{"start":"06/03/2024 09:00","end":"06/03/2024 12:00"}]',
    720,
    2,
    true,
    true,
);

echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), PHP_EOL;
