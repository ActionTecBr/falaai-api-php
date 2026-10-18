<?php
require __DIR__ . '/../vendor/autoload.php';

use FalaAI\Api\WhatsappApi;
use FalaAI\Configuration;

$config = (new Configuration())
    ->setHost(getenv("FALAAI_BASE_URL") ?: "https://api01-falaai.action.tec.br")
    ->setAccessToken(getenv("FALAAI_API_KEY"));
$whatsapp = new WhatsappApi(null, $config);

// PREVIEW (dry_run) - passo GRATIS: valida/segmenta o export e ESTIMA os creditos, SEM IA e SEM debito.
// SEM start/end: a API usa o periodo REAL do export (fora do preview a janela e obrigatoria).
// REQUIRED: file (.zip/.txt export), timezone, date_format + Authorization
// OPTIONAL: gap_minutes (default 720) | min_messages (default 2) | client_reference_id
[$result] = $whatsapp->extractConversationsV1WhatsappExtractConversationsPostWithHttpInfo(
    new \SplFileObject("demo_whatsapp.zip"),
    "-3",
    "day_first",
    null,
    null,
    null,
    720,
    2,
    true,
    true,
    true,
);

echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), PHP_EOL;
