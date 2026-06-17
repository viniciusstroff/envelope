# Arquitetura

## Estilo arquitetural

O projeto adota uma variação enxuta de `Clean Architecture` / `Hexagonal Architecture`, mas organizada em `vertical slices` por capacidade. Em vez de usar `domain/application/infra` como topo da árvore, o código agora é agrupado por responsabilidade funcional.

## Estrutura atual

### Composition

Responsável por representar o núcleo do problema:

- `Notification`: carga principal da notificação
- `Recipient`, `EmailAddress`, `Attachment`: value objects
- `EmailMessage`, `SmsMessage`, `WhatsappMessage`, `PushMessage`: payloads tipados

Observações importantes do estado atual:

- `Notification` carrega `subject`, `message`, `recipients` e `channels`.
- Os canais agora usam `NotificationChannel`.
- O contexto também concentra validação de destinatário por canal.

### Delivery

Responsável por coordenar o caso de uso:

- `SendNotificationService`: recebe uma `Notification` e delega o envio
- `NotificationSender`: contrato principal de entrega
- `MultiChannelDispatcher`: faz o dispatch por canal
- `DeliveryResult` e `DeliveryAttempt`: representam o resultado do envio

Hoje essa camada é propositalmente fina. Isso é aceitável enquanto o caso de uso for simples, mas a tendência é ela crescer quando existirem validações, fallback, retry, auditoria e observabilidade.

### Channels

Responsável por detalhes concretos de integração:

- `SmtpEmailSender`
- `MetaWhatsappSender`
- contratos por canal
- classes de configuração por provider
- transports isolados para facilitar testes

Essa camada também contém sinais de evolução planejada:

- contratos para `sms` e `push` já existem, mas as implementações ainda não
- `templates` e `operations` já existem como slices reservados para evolução

## Fluxo principal

```text
Cliente
  -> Notification
  -> SendNotificationService
  -> NotificationSender
  -> MultiChannelDispatcher
  -> Provider por canal
  -> API externa / SMTP
```

## Decisões arquiteturais visíveis

- Uso de interfaces para separar domínio e integração externa.
- Orquestração por composição no sender multicanal.
- Factory para montagem do grafo de dependências sem container.
- Configuração externa por arrays e DTOs de config.
- Estrutura top-level orientada a capacidade, não a tecnologia.

## Limitações da arquitetura atual

### Tipagem e modelagem

- `sms` e `push` já estão modelados, mas ainda não estão ativos no dispatcher.
- `Notification` ainda mantém `subject` e `message` legados junto dos payloads tipados.
- Ainda não existe uma política formal para versionamento de payload por canal.

### Confiabilidade

- Não há retries, circuit breaker, timeout configurável ou fila assíncrona.
- Falhas de um canal interrompem o fluxo inteiro.
- Não há resultado estruturado por destinatário e por canal.

### Operação

- `operations` já foi reservado no desenho, mas ainda não participa do fluxo real.
- Não existe tracing, idempotência ou auditoria efetiva.
- Não há estratégia de persistência para reprocessamento.

## Estado atual do slice model

- `composition`, `delivery`, `channels` e `bootstrap` já estão efetivos.
- `templates` e `operations` existem como pontos de expansão, ainda sem comportamento integrado.
- O projeto continua incremental: a estrutura nova já está pronta, mas a profundidade funcional ainda é maior em `email` e `whatsapp`.

## Direção recomendada

- Consolidar um modelo de domínio orientado a `message payloads` por canal.
- Introduzir resultados de envio tipados.
- Mover políticas transversais para a camada de aplicação.
- Evoluir a montagem manual para DI mais explícita ou builders testáveis.
