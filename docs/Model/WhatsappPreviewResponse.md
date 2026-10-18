# WhatsappPreviewResponse

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**object** | **string** | Object type. Always &#39;whatsapp_preview&#39; |
**dry_run** | **bool** | Always true (preview: no AI call, no charge) |
**credits_charged** | **int** | Always 0 in preview |
**credits_total** | **float** | TOTAL credits &#x3D; exact SUM of the selected conversations (2 decimals, NO rounding up) |
**params** | [**\FalaAI\Model\WhatsappPreviewParams**](WhatsappPreviewParams.md) | Filter parameters actually used (reuse them in the extraction) |
**windows** | [**\FalaAI\Model\WhatsappPreviewWindow[]**](WhatsappPreviewWindow.md) | Explicit windows used (empty when a single start/end range was used) |
**items** | [**\FalaAI\Model\WhatsappPreviewItem[]**](WhatsappPreviewItem.md) | Per-conversation detail (send back as &#x60;windows&#x60; to extract only what you want) |
**warnings** | **string[]** | Human-readable notices about what would be ignored |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
