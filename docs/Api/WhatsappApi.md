# FalaAI\WhatsappApi



All URIs are relative to https://api01-falaai.action.tec.br, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**extractConversationsV1WhatsappExtractConversationsPost()**](WhatsappApi.md#extractConversationsV1WhatsappExtractConversationsPost) | **POST** /v1/whatsapp/extractConversations | Extract and segment WhatsApp conversations from an export |


## `extractConversationsV1WhatsappExtractConversationsPost()`

```php
extractConversationsV1WhatsappExtractConversationsPost($file, $timezone, $date_format, $start, $end, $windows, $gap_minutes, $min_messages, $voice_note, $expression, $dry_run, $client_reference_id): \FalaAI\Model\ResponseExtractConversationsV1WhatsappExtractconversationsPost
```

Extract and segment WhatsApp conversations from an export

Extracts and segments the conversations of a WhatsApp export (.zip or .txt containing chat.txt in UTF-8 with at least one turn) and, unless it is a preview, resolves each selected conversation with AI by transcribing voice/audio/video notes and describing visual expressions, returning the segmented conversations with speakers, dialogs, counts and usage. Use dry_run=true for a PREVIEW: it validates the file, segments the conversations, counts media and ESTIMATES the credits WITHOUT calling the AI and WITHOUT charging (credits_charged=0), returning object whatsapp_preview with credits_total, the params actually used, the windows, per-conversation items and warnings. The window is given either as a single start/end pair or as windows, a JSON string holding a non-empty list of sub-objects each with start and end; windows must not be combined with start/end, and a windows selection is the deduplicated chronological union of the overlaps, which bypasses the noise filter and keeps conversations that are monologues or below min_messages, while for a single window sending only one of start/end is rejected and empty/all-zeros values select the real period of the export, both being allowed to be omitted in dry_run while outside dry_run both absent is rejected. timezone and date_format are required, where date_format must be day_first, month_first or year_first. gap_minutes is optional (default 720) and splits conversations on idle gaps, min_messages is optional (default 2) and is the minimum messages kept per conversation outside the explicit windows selection, voice_note is optional (default true) and turns voice/audio/video media into text, expression is optional (default true) and describes visual expressions (figurinha, GIF, emoji), and client_reference_id is optional, echoed verbatim, charset A-Za-z0-9 space _/:.- up to 60 chars. Billing outside the preview follows GET /v1/pricing (group whatsapp) - credits per conversation, per figurinha, per GIF, per emoji (only with expression=true) and per second of voice/audio/video (only with voice_note=true) - rounded to 2 decimals with no rounding up, and the preview credits_total is the same exact sum with 2 decimals; files are limited to 1GB and the endpoint is stateless (export and media processed in memory, temporary files removed, nothing persisted), returning object conversations with id (wc-), usage and the conversations (conversation_id, first_at, last_at, duration_seconds, speakers, dialog, message_count, characters) plus meta.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (fai_xxx) authorization: ApiKeyAuth
$config = FalaAI\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new FalaAI\Api\WhatsappApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$file = '/path/to/file.txt'; // \SplFileObject
$timezone = 'timezone_example'; // string
$date_format = 'date_format_example'; // string
$start = 'start_example'; // string | Inicio da janela. Obrigatorio fora do dry_run; no dry_run ausente = primeiro turno do export.
$end = 'end_example'; // string | Fim da janela. Obrigatorio fora do dry_run; no dry_run ausente = ultimo turno do export.
$windows = 'windows_example'; // string | Selecao explicita por varias janelas: JSON [{\\\"start\\\":\\\"...\\\",\\\"end\\\":\\\"...\\\"}]. Nao combinar com 'start'/'end'.
$gap_minutes = 720; // float
$min_messages = 2; // int
$voice_note = true; // bool | Transcrever mensagens de voz/video gravadas na hora?
$expression = true; // bool | Descrever expressoes visuais (figurinha/GIF/imagem)?
$dry_run = false; // bool | So analisa o arquivo: valida, segmenta e ESTIMA os creditos SEM chamar a IA e SEM debitar (credits_charged=0).
$client_reference_id = 'client_reference_id_example'; // string

try {
    $result = $apiInstance->extractConversationsV1WhatsappExtractConversationsPost($file, $timezone, $date_format, $start, $end, $windows, $gap_minutes, $min_messages, $voice_note, $expression, $dry_run, $client_reference_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WhatsappApi->extractConversationsV1WhatsappExtractConversationsPost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **file** | **\SplFileObject****\SplFileObject**|  | |
| **timezone** | **string**|  | |
| **date_format** | **string**|  | |
| **start** | **string**| Inicio da janela. Obrigatorio fora do dry_run; no dry_run ausente &#x3D; primeiro turno do export. | [optional] |
| **end** | **string**| Fim da janela. Obrigatorio fora do dry_run; no dry_run ausente &#x3D; ultimo turno do export. | [optional] |
| **windows** | **string**| Selecao explicita por varias janelas: JSON [{\\\&quot;start\\\&quot;:\\\&quot;...\\\&quot;,\\\&quot;end\\\&quot;:\\\&quot;...\\\&quot;}]. Nao combinar com &#39;start&#39;/&#39;end&#39;. | [optional] |
| **gap_minutes** | **float**|  | [optional] [default to 720] |
| **min_messages** | **int**|  | [optional] [default to 2] |
| **voice_note** | **bool**| Transcrever mensagens de voz/video gravadas na hora? | [optional] [default to true] |
| **expression** | **bool**| Descrever expressoes visuais (figurinha/GIF/imagem)? | [optional] [default to true] |
| **dry_run** | **bool**| So analisa o arquivo: valida, segmenta e ESTIMA os creditos SEM chamar a IA e SEM debitar (credits_charged&#x3D;0). | [optional] [default to false] |
| **client_reference_id** | **string**|  | [optional] |

### Return type

[**\FalaAI\Model\ResponseExtractConversationsV1WhatsappExtractconversationsPost**](../Model/ResponseExtractConversationsV1WhatsappExtractconversationsPost.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: `multipart/form-data`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
