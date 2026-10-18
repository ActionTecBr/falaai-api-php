# WhatsappMeta

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**file** | **string** | Uploaded file name |
**chat_txt** | **string** | chat.txt entry name inside the export |
**format** | **string** | Detected format: Android | iOS |
**date_format** | **string** | Date order used |
**timezone** | **string** | Timezone informed |
**start** | **string** | Window start (ISO) |
**end** | **string** | Window end (ISO) |
**gap_minutes** | **float** | Gap used to split conversations |
**min_messages** | **int** | Minimum messages per conversation |
**turns** | **int** | Total parsed turns |
**system_lines** | **int** | System lines ignored |
**conversations_total** | **int** | Conversations before window filter |
**conversations_in_window** | **int** | Conversations overlapping the window |
**monologues_dropped** | **int** | Single-speaker conversations dropped |
**conversations_selected** | **int** | Final conversations returned |
**voice_note** | **bool** | Voice/video medias were transcribed |
**expression** | **bool** | Visual expressions were described |
**windows** | **int** | Explicit windows used (0 &#x3D; simple start/end range) |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
