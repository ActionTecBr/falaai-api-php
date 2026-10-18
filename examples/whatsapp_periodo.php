<?php
require __DIR__ . '/../vendor/autoload.php';

use FalaAI\Api\WhatsappApi;
use FalaAI\Configuration;

$config = (new Configuration())
    ->setHost(getenv("FALAAI_BASE_URL") ?: "https://api01-falaai.action.tec.br")
    ->setAccessToken(getenv("FALAAI_API_KEY"));
$whatsapp = new WhatsappApi(null, $config);

// EXTRACAO real (debita creditos) - janela UNICA: start/end OBRIGATORIAS fora do dry_run.
// Datas no formato do date_format (ex. day_first -> 05/03/2024 00:00).
// REQUIRED: file (.zip/.txt export), start, end, timezone, date_format + Authorization
// OPTIONAL: gap_minutes (default 720) | min_messages (default 2) | client_reference_id
[$result] = $whatsapp->extractConversationsV1WhatsappExtractConversationsPostWithHttpInfo(
    new \SplFileObject("demo_whatsapp.zip"),
    "-3",
    "day_first",
    "2024-01-01 00:00",
    "2024-12-31 23:59",
    null,
    720,
    2,
    true,
    true,
);

echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), PHP_EOL;
