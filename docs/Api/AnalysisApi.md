# FalaAI\AnalysisApi



All URIs are relative to https://api01-falaai.action.tec.br, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**createDiagnosticV1AnalyzeDiagnosticPost()**](AnalysisApi.md#createDiagnosticV1AnalyzeDiagnosticPost) | **POST** /v1/analyze/diagnostic | Analyze a call transcript — 5 parallel analyses |
| [**createRiskAuditV1AnalyzeRiskAuditPost()**](AnalysisApi.md#createRiskAuditV1AnalyzeRiskAuditPost) | **POST** /v1/analyze/riskAudit | Compliance Risk Audit — conversation compliance analysis |


## `createDiagnosticV1AnalyzeDiagnosticPost()`

```php
createDiagnosticV1AnalyzeDiagnosticPost($diagnostic_request): \FalaAI\Model\DiagnosticResponse
```

Analyze a call transcript — 5 parallel analyses

Analyzes a call transcript and returns six structured blocks: dialogue summary, contact reason, identified action, theme label, predominant sentiment and identified participants with roles, names, confidence and evidence; use it for a fast, generic diagnosis of what happened in a call, and use /v1/analyze/riskAudit instead when the goal is compliance violation auditing. Provide at least one of dialog (primary source: diarized transcript in the format 'Speaker 1: [00:00:00.540 - 00:00:01.139] text', speaker labels accepted in any case as Speaker, Interlocutor, Hablante, Locutor or Orador plus number) or text (plain transcript fallback), each up to 300,000 characters; when dialog is used duration_seconds is required by the schema and, when provided, must be >= the last turn end time. Required: language; optional: model (always 'falaai-diagnostic-1'), audio_events, response_language (language of the results, defaulting to language), participants (up to 10 with interlocutor and optional name and role agent/client/bot/agent_requester/agent_custodian as an EN-US token, ground truth when the role is informed and otherwise inferred), call_direction (inferred when omitted), client_reference_id (echoed verbatim, charset [A-Za-z0-9 _/:.-], max 60). Returns id, object 'analysis', response_language, analysis with the six blocks, usage (characters, credits_consumed, processing_ms) and html_report (base64 gzip) only when dialog is provided; with text-only input the participant roles are forced to confidence 'low'. Credits are charged per character of the transcript (see GET /v1/pricing, group diagnostic: rate and minimum; counted without speaker labels, timestamps and inline expression tokens) plus a fixed 10.0 credits per audio event (see GET /v1/pricing, group diagnostic: credits_per_audio_event) and the amount charged is returned in usage.credits_consumed. Stateless: neither the transcript nor the analysis is persisted (only billing and usage metadata is logged), protecting personal data under LGPD.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (fai_xxx) authorization: ApiKeyAuth
$config = FalaAI\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new FalaAI\Api\AnalysisApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$diagnostic_request = new \FalaAI\Model\DiagnosticRequest(); // \FalaAI\Model\DiagnosticRequest

try {
    $result = $apiInstance->createDiagnosticV1AnalyzeDiagnosticPost($diagnostic_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalysisApi->createDiagnosticV1AnalyzeDiagnosticPost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **diagnostic_request** | [**\FalaAI\Model\DiagnosticRequest**](../Model/DiagnosticRequest.md)|  | |

### Return type

[**\FalaAI\Model\DiagnosticResponse**](../Model/DiagnosticResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createRiskAuditV1AnalyzeRiskAuditPost()`

```php
createRiskAuditV1AnalyzeRiskAuditPost($risk_audit_request): \FalaAI\Model\RiskAuditV2Response
```

Compliance Risk Audit — conversation compliance analysis

Runs a compliance risk audit on a diarized call transcript, detecting violations and positives, applying the ISO 31000 risk matrix, classifying the conversation into a level and returning the verdict with the applied actions and the NIST/OWASP risk framework enquadramento; use it for compliance and quality audits of company-agent-to-client calls, not for generic conversation summarization. Required fields: dialog (diarized transcript in the format 'Speaker 1: [00:00:00.540 - 00:00:01.139] text', speaker labels accepted in any case as Speaker, Interlocutor, Hablante, Locutor or Orador plus number; plain text is not accepted; max 300,000 characters), duration_seconds (total audio duration in seconds, must be >= the last turn end time) and language plus response_language (only pt-BR, en-US or es-ES). Optional: model (always 'falaai-risk-audit-1'), audio_events (up to 500, each requiring event and start_s), participants (up to 10 with interlocutor and role agent/client/bot/agent_requester/agent_custodian as an EN-US token, ground truth when provided, else inferred), call_direction (inbound/outbound, inferred when omitted), response_format (only 'v2'), client_reference_id (echoed verbatim, charset [A-Za-z0-9 _/:.-], max 60). Returns response (V2) with meta+usage, participants, verdict with level and applied actions, scores, detections (violations, positives, client alerts), analysis frameworks, timeline, categories_summary, executive summary, scoring explanation and an HTML report (gzip+base64). Credits are charged per character of the spoken transcript (see GET /v1/pricing, group risk_audit: rate and minimum; counted without speaker labels and inline expression tokens) plus a fixed 30.0 credits per audio event (see GET /v1/pricing, group risk_audit: credits_per_audio_event) and a minimum-cost guard may raise the final amount, so response.meta.usage.credits_consumed is the amount actually charged. Stateless: neither the transcript nor the analysis is persisted (only billing and usage metadata is logged), protecting personal data under LGPD.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (fai_xxx) authorization: ApiKeyAuth
$config = FalaAI\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new FalaAI\Api\AnalysisApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$risk_audit_request = new \FalaAI\Model\RiskAuditRequest(); // \FalaAI\Model\RiskAuditRequest

try {
    $result = $apiInstance->createRiskAuditV1AnalyzeRiskAuditPost($risk_audit_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalysisApi->createRiskAuditV1AnalyzeRiskAuditPost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **risk_audit_request** | [**\FalaAI\Model\RiskAuditRequest**](../Model/RiskAuditRequest.md)|  | |

### Return type

[**\FalaAI\Model\RiskAuditV2Response**](../Model/RiskAuditV2Response.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
