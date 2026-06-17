# System Design

## Contexto do sistema

`Envelope` deve ser visto como um componente de comunicação reutilizável dentro de uma arquitetura maior. Ele não é a aplicação final; ele é um bloco responsável por transformar uma intenção de notificação em chamadas concretas para provedores externos.

## Context diagram

```text
Aplicação cliente
  -> Envelope
  -> Provedores externos

Provedores externos:
  - SMTP
  - WhatsApp API
  - futuro: SMS API
  - futuro: Push API
```

## Responsabilidades do componente

- receber uma intenção de notificação
- decidir quais canais serão usados
- adaptar o payload para cada provider
- executar envio
- reportar sucesso ou falha

## Não-responsabilidades

- gerenciar preferências de usuário
- decidir conteúdo de negócio da mensagem
- persistir histórico completo de comunicação
- gerenciar filas distribuídas por conta própria

Essas capacidades podem existir no futuro, mas hoje não fazem parte do código.

## Design atual

No estado atual, o design é síncrono e em memória:

1. o cliente cria o payload
2. a biblioteca processa os canais em loop
3. cada provider chama o sistema externo diretamente
4. qualquer erro sobe como exceção

## Design alvo recomendado

### Camadas

- `Command/API layer`: entrada de uso da biblioteca
- `Application orchestration`: validação, políticas e observabilidade
- `Channel adapters`: integração por provider
- `Delivery results`: retorno estruturado
- `Async integration`: fila opcional para throughput e resiliência

### Capacidades desejadas

- envio síncrono e assíncrono
- fallback entre providers
- timeout por canal
- retry com backoff
- idempotência por mensagem
- DLQ para falhas definitivas

## Sequência recomendada para envio futuro

```text
Client
  -> Envelope Command
  -> Validate Notification
  -> Resolve Channels
  -> Render Payload
  -> Dispatch per Channel
  -> Collect Delivery Results
  -> Publish Metrics / Logs
```

## Escalabilidade

### Vertical

O modelo atual suporta baixo volume e baixa complexidade operacional.

### Horizontal

Para escalar, a evolução natural é:

- externalizar envio assíncrono para fila
- processar destinatários em workers
- separar retry da thread principal
- registrar eventos de entrega

## Confiabilidade

O design atual não diferencia:

- falha transitória
- falha permanente
- falha parcial

Essa distinção é obrigatória para operação em produção. Sem isso, não existe estratégia segura de reprocessamento.

## Segurança

Pontos mínimos que o componente deve endereçar:

- secrets fora do repositório
- sanitização de logs
- validação de destinatários
- limitação de conteúdo sensível em erros
- configuração por ambiente

## Observabilidade

O componente ainda não expõe sinais operacionais, mas deveria fornecer:

- logs estruturados
- correlation id
- métricas por canal e provider
- taxa de sucesso/falha
- latência por provider

## Trade-offs

- O design atual é simples e fácil de entender.
- A simplicidade vem ao custo de resiliência, extensibilidade e segurança operacional.
- Para uma biblioteca nascente, isso é aceitável, desde que exista um plano explícito de endurecimento técnico.
