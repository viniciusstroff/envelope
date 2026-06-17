# Design Patterns

## Padrões já presentes

### Strategy

Os providers concretos de envio funcionam como estratégias de integração por canal:

- `SmtpEmailSender`
- `MetaWhatsappSender`

Cada um encapsula o detalhe técnico do canal correspondente.

### Factory

`NotificationProviderFactory` centraliza a criação do sender principal e das dependências concretas de canal.

Esse padrão reduz acoplamento no ponto de uso, mas hoje ainda mistura montagem com decisões estáticas de feature enablement.

### Composite / Dispatcher

`MultiChannelDispatcher` atua como despachante composto. Ele recebe uma notificação com múltiplos canais e distribui para o sender correto.

Na prática, ele também representa uma forma simples de `composite orchestration`.

### Ports and Adapters

Os contratos em `src/delivery` e `src/channels/*` funcionam como portas. As classes concretas em `src/channels/*` são adapters.

Esse é o padrão mais estrutural do projeto e o que mais contribui para evolução segura.

## Padrões recomendados para a próxima fase

### Result Object

Em vez de métodos `void`, os senders deveriam retornar um objeto de resultado contendo:

- canal
- destinatário
- status
- provider
- erro normalizado
- timestamp

Isso reduz ambiguidade e melhora auditabilidade.

### Policy / Retry Strategy

Retries não devem ficar espalhados nos providers. A política precisa ser configurável e aplicada de forma consistente por canal.

### Template Method ou Renderer Pipeline

Se o projeto evoluir para templates, faz sentido separar:

1. renderização
2. validação do payload
3. envio

### Builder

Um builder para `Notification` ou `Message` ajudaria a evitar construtores frágeis quando a modelagem crescer.

### Null Object ou Feature Toggle Adapter

Para canais desativados, um adapter explícito pode comunicar indisponibilidade com comportamento previsível, em vez de deixar código comentado.

## Anti-patterns e pontos de atenção

- `Primitive obsession`: subject, message e address ainda são primitivos demais para regras futuras.
- `Hidden coupling`: a factory depende do formato exato do array de configuração.
- `Commented code as roadmap`: código comentado para `sms` e `push` não substitui abstrações prontas.
