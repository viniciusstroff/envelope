# Spec 001: Core Notification Pipeline

## Status

Concluida parcialmente

## Problema

O fluxo principal de envio existia com inconsistências entre payload, canais e adapters concretos. A base do pipeline já foi estabilizada, mas ainda faltam completar canais e endurecer contratos operacionais.

## Objetivo

Estabilizar o pipeline principal de notificação para que o envio multicanal funcione com contratos coerentes.

## Escopo

- revisar o modelo base de `Notification`
- definir enum ou catálogo central para canais
- alinhar payload recebido pelos senders
- remover referências a variáveis inexistentes
- padronizar nomenclatura das entidades de mensagem

## Fora de escopo

- fila assíncrona
- múltiplos providers por canal
- métricas completas

## Requisitos funcionais

1. O sistema deve aceitar uma notificação com um ou mais canais válidos.
2. O sender multicanal deve despachar somente para canais suportados.
3. O envio inválido deve falhar com erro claro e consistente.
4. O payload consumido pelos senders deve refletir o tipo de dado realmente passado pelo fluxo.

## Requisitos não funcionais

- código testável sem dependência de APIs externas reais
- contratos explícitos e semanticamente consistentes
- baixo acoplamento entre domínio e provider

## Critérios de aceite

- `SendNotificationService` cobre o fluxo principal com testes
- `MultiChannelDispatcher` possui testes de dispatch por canal
- sender de e-mail não usa variável inexistente
- canais inválidos retornam erro padronizado
- arquivos vazios do domínio foram removidos ou implementados

## Riscos

- refatoração pode quebrar chamadas existentes
- o design ideal depende da decisão entre payload genérico e payload por canal

## Decisão arquitetural sugerida

Escolher entre duas estratégias e registrar em ADR:

1. `Notification` única com payloads opcionais por canal
2. `Notification` como envelope de `message payloads` tipados

A segunda opção tende a escalar melhor.
