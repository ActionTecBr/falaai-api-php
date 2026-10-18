# sdks/php/examples - exemplos php (canonicos)

@version 1.4.0 | criado: 15/10/2026 18:54 | atualizado: 18/10/2026 00:31

## O que e
Os 7 exemplos php (.php) - 4 endpoints + 3 variantes do WhatsApp - EXPORTADOS DA LANDING PAGE (fonte unica
de verdade). Nunca editados a mao.

## Fonte unica de verdade
- FalaAI_landing/lib/sandbox-examples.ts -> SANDBOX_EXAMPLES[<endpoint>].php
- que INTERPOLA FalaAI_landing/lib/sandbox-json-example.ts (SANDBOX_JSON_EXAMPLE = dados reais).

## Script (ferramenta)
_generate_php_examples.mjs (prefixo _ = ferramenta, nao exemplo)

| Comando                                      | Acao                                                      |
|----------------------------------------------|-----------------------------------------------------------|
| node _generate_php_examples.mjs             | Exporta (escreve os php a partir da landing + README)     |
| node _generate_php_examples.mjs --check     | Verifica (compara php x landing; exit 1 se divergir)      |

- Roda de QUALQUER pasta (resolve a landing pelo proprio caminho).
- Pre-requisito: Node (v22+).
- NUNCA edite os php nem este README a mao: edite a landing e reexecute o script.

## Ordem obrigatoria (regra)
1. Altere a FONTE (landing / SANDBOX_JSON_EXAMPLE).
2. Valide o cURL primeiro:  node _generate_php_examples.mjs --check   (exit 0 = ok)
3. So depois espelhe nas linguagens.
4. Cadeia integrada no pipeline: scripts/regenerate_all.py (T11) exporta via node.

## Relatorio da ultima execucao
| Data | Modo | Resultado |
|------|------|-----------|
| 18/10/2026 00:31 | exportacao | OK - 7 exemplos php exportados da landing. |

| Arquivo | Endpoint | Status | Gerado em |
|---------|----------|--------|-----------|
| health.php | GET  /v1/health | exportado (372 chars) | 18/10/2026 00:31 |
| transcribe.php | POST /v1/audio/transcriptions | exportado (820 chars) | 18/10/2026 00:31 |
| diagnose.php | POST /v1/analyze/diagnostic | exportado (4502 chars) | 18/10/2026 00:31 |
| audit.php | POST /v1/analyze/riskAudit | exportado (3312 chars) | 18/10/2026 00:31 |
| whatsapp_preview.php | POST /v1/whatsapp/extractConversations | exportado (999 chars) | 18/10/2026 00:31 |
| whatsapp_periodo.php | POST /v1/whatsapp/extractConversations | exportado (992 chars) | 18/10/2026 00:31 |
| whatsapp_janelas.php | POST /v1/whatsapp/extractConversations | exportado (1090 chars) | 18/10/2026 00:31 |

## Datas
- Criacao:     15/10/2026 18:54
- Atualizacao: 18/10/2026 00:31

Gerado automaticamente por _generate_php_examples.mjs - NAO edite a mao.
