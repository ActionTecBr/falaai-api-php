# WhatsappPreviewItem

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**conversation_id** | **string** | Stable id: yyyymmddhhmm-&lt;first speaker&gt;[-xN for &gt;2 speakers] |
**first_at** | **string** | Conversation start (ISO) |
**last_at** | **string** | Conversation end (ISO) |
**duration_minutes** | **float** | Conversation duration in minutes |
**messages** | **int** | Messages in this conversation |
**characters** | **int** | Characters of this conversation (estimate: media text is only replaced by tokens on extraction) |
**media** | [**\FalaAI\Model\WhatsappPreviewItemMedia**](WhatsappPreviewItemMedia.md) | Media of this conversation |
**credits** | [**\FalaAI\Model\WhatsappPreviewItemCredits**](WhatsappPreviewItemCredits.md) | Credits of this conversation |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
