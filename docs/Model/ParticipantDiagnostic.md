# ParticipantDiagnostic

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**interlocutor** | **string** | Exact speaker label from the dialog (e.g. &#39;Speaker 1&#39;) |
**role** | **string** | Role (always EN-US token): agent | client | bot | agent_requester | agent_custodian (null when not informed/inferred) | [optional]
**name** | **string** | Participant name if mentioned in the dialogue | [optional]
**confidence** | **string** | high | medium | low | [optional]
**source** | **string** | Role source (input/inferred) | [optional]
**evidence** | **string** | Primeira evidencia valida (compatibilidade; no timestamps) | [optional]
**evidences** | **string[]** | Ate 3 evidencias literais discriminantes do papel | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
