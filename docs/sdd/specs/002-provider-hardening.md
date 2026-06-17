# Spec 002: Provider Hardening

## Status

Proposta

## Problema

Os providers atuais fazem integração direta, mas sem políticas mínimas de robustez operacional.

## Objetivo

Endurecer os adapters de provider para reduzir falhas silenciosas e preparar o sistema para uso real.

## Escopo

- timeout configurável
- normalização de erros
- validação mínima de configuração
- resultado estruturado por envio

## Fora de escopo

- persistência de auditoria
- fila distribuída
- fallback cross-provider

## Requisitos funcionais

1. Cada provider deve validar sua configuração na inicialização.
2. Toda falha externa deve ser convertida para erro interno consistente.
3. O resultado do envio deve indicar sucesso ou falha por destinatário.

## Requisitos não funcionais

- nenhuma credencial deve aparecer em mensagens de erro
- providers devem ser testáveis por doubles
- timeouts não devem ficar hardcoded

## Critérios de aceite

- config inválida falha cedo
- timeouts são configuráveis por provider
- erros são encapsulados em exceções de domínio/infra próprias
- existem testes cobrindo falha de provider

## Riscos

- endurecimento excessivo no provider pode invadir a camada de aplicação

## Notas

Se o pacote continuar síncrono, essa spec é o mínimo necessário para não propagar integrações frágeis para clientes.
