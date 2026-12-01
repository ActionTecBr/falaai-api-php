# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [2.21.273] - 2026-12-01

### Changed

- Regenerated from the FalaAI API OpenAPI contract 2.21.273 (13 routes).
- Documentation aligned with the current contract (WhatsApp examples: preview, single window and multiple windows).

## [1.21.67] - 2026-10-18

### Changed

- Generated from the FalaAI API OpenAPI contract, version 1.21.67.

## [1.21.54] - 2026-10-12

### Changed

- Generated from the FalaAI API OpenAPI contract, version 1.21.54.

## [1.21.51] - 2026-10-04

### Added

- New endpoint `POST /v1/whatsapp/extractConversations` — extract and segment WhatsApp conversations from an export (`.zip`/`.txt`). New `WhatsappApi` + models (`WhatsappConversationsResponse`, `WhatsappConversation`, `WhatsappSpeaker`, `WhatsappUsage`, `WhatsappMeta`).
- Generated from the FalaAI API OpenAPI contract, version 1.21.51.

## [1.21.47] - 2026-09-22

### Added

- Initial public release of the FalaAI API PHP SDK.
- Typed client for the three FalaAI API endpoints:
  - `POST /v1/audio/transcriptions` - audio to text, with speaker separation
  - `POST /v1/analyze/diagnostic` - conversation analysis
  - `POST /v1/analyze/auditoriaRisco` - compliance audit
- Generated from the FalaAI API OpenAPI contract, version 1.21.47.
- End-to-end test suite (19 tests).

[1.21.47]: https://github.com/ActionTecBr/falaai-api-php/releases/tag/v1.21.47
