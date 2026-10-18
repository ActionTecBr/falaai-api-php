# ResponseExtractConversationsV1WhatsappExtractconversationsPost

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | Unique identifier. Prefix &#39;wc-&#39; + UUID | [optional]
**object** | **string** | Object type. Always &#39;conversations&#39; | [optional]
**usage** | [**\FalaAI\Model\WhatsappUsage**](WhatsappUsage.md) | Usage and processing information | [optional]
**conversations** | [**\FalaAI\Model\WhatsappConversation[]**](WhatsappConversation.md) | Segmented conversations | [optional]
**client_reference_id** | **string** | Client-supplied ID echoed verbatim (if provided) | [optional]
**meta** | [**\FalaAI\Model\WhatsappMeta**](WhatsappMeta.md) | Segmentation parameters and counts | [optional]
**dry_run** | **bool** | Always true (preview: no AI call, no charge) | [optional]
**credits_charged** | **int** | Always 0 in preview | [optional]
**credits_total** | **float** | TOTAL credits &#x3D; exact SUM of the selected conversations (2 decimals, NO rounding up) | [optional]
**params** | [**\FalaAI\Model\WhatsappPreviewParams**](WhatsappPreviewParams.md) | Filter parameters actually used (reuse them in the extraction) | [optional]
**windows** | [**\FalaAI\Model\WhatsappPreviewWindow[]**](WhatsappPreviewWindow.md) | Explicit windows used (empty when a single start/end range was used) | [optional]
**items** | [**\FalaAI\Model\WhatsappPreviewItem[]**](WhatsappPreviewItem.md) | Per-conversation detail (send back as &#x60;windows&#x60; to extract only what you want) | [optional]
**warnings** | **string[]** | Human-readable notices about what would be ignored | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
