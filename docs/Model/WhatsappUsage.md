# WhatsappUsage

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**conversations** | **int** | Number of conversations returned |
**characters** | **int** | Total characters across conversations |
**expressions** | **int** | Chargeable expression occurrences (figurinha+GIF+emoji); 0 quando expression&#x3D;false |
**expressions_figurinha** | **int** | Figurinha occurrences (cobra 0.8 cada quando expression&#x3D;true) |
**expressions_gif** | **int** | GIF occurrences (cobra 0.8 cada quando expression&#x3D;true) |
**expressions_emoji** | **int** | Emoji occurrences (cobra 0.5 cada quando expression&#x3D;true) |
**voice_notes** | **int** | Voice notes (PTT) resolved to text |
**conversation_credits** | **float** | Credits for conversations (0.8 each) |
**expression_credits** | **float** | Credits for expressions (figurinha 0.8 / GIF 0.8 / emoji 0.5) |
**audio_credits** | **float** | Credits for transcribed voice seconds (1.6 per second, piso 5 s so quando ha audio; 0 quando voice_note&#x3D;false) |
**credits_consumed** | **float** | Total credits &#x3D; round(conversation_credits + expression_credits + audio_credits, 2) |
**processing_ms** | **int** | Total processing time in milliseconds |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
