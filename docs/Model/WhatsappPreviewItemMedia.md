# WhatsappPreviewItemMedia

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**figurinha** | **int** | Figurinha occurrences in this conversation (0 quando expression&#x3D;false) |
**gif** | **int** | GIF occurrences in this conversation (0 quando expression&#x3D;false) |
**emoji** | **int** | Emoji occurrences in this conversation (0 quando expression&#x3D;false) |
**ptt** | **int** | Voice/audio/video turns in this conversation (cobra 1.6/segundo SO quando voice_note&#x3D;true, piso 5 s) |
**ptt_seconds** | **float** | Voice/video SECONDS counted in this conversation (0 quando voice_note&#x3D;false) |
**anexos** | **int** | Image/document turns in this conversation (ANEXO: nunca cobrado) |
**by_type** | **array<string,int>** | Media turns by type in THIS conversation (voz/audio/video/imagem/figurinha/gif/arquivo/oculta/chamada) |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
