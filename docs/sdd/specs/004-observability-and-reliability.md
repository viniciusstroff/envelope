# Spec 004: Observability and Reliability

## Status

Proposta

## Problema

O sistema atual não oferece visibilidade nem mecanismos claros de recuperação.

## Objetivo

Adicionar a base de observabilidade e confiabilidade necessária para operação segura.

## Escopo

- logs estruturados
- correlation id
- métricas por canal
- retry policy na camada de aplicação

## Fora de escopo

- tracing distribuído completo
- painel operacional
- persistência analítica

## Requisitos funcionais

1. Cada tentativa de envio deve produzir evento/log identificável.
2. O sistema deve distinguir falha transitória de permanente.
3. Retries devem ser configuráveis por canal.

## Critérios de aceite

- logs não expõem secrets
- métricas de sucesso/falha podem ser coletadas
- retries não ficam embutidos nos providers
- falhas finais retornam contexto suficiente para suporte

## Dependências

- recomenda-se concluir `001` e `002` antes desta spec
