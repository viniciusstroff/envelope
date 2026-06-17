# O Projeto

## Visão geral

`Envelope` é uma biblioteca PHP para orquestrar envio de notificações por múltiplos canais. Hoje o foco do código está em `email` e `whatsapp`, com contratos já preparados para `sms` e `push`.

O projeto segue uma separação simples entre:

- `composition`: modelagem e validação da intenção de comunicação
- `delivery`: orquestração de envio e resultados de entrega
- `channels`: adapters concretos por canal/provider
- `bootstrap`: montagem do componente

## Problema que o projeto resolve

A proposta do pacote é evitar que uma aplicação cliente precise conhecer detalhes de integração com provedores de comunicação. Em vez disso, a aplicação monta uma `Notification` e delega o envio para um sender composto.

## Estado atual

O repositório já define a espinha dorsal do fluxo:

1. A aplicação cria uma `Notification`.
2. `SendNotificationService` delega para `NotificationSender`.
3. `MultiChannelDispatcher` distribui a notificação por canal.
4. Cada provider concreto executa a integração externa.

Hoje, porém, o projeto ainda está em estágio inicial. Há suporte parcial, pouca cobertura de testes e algumas inconsistências de implementação que precisam ser resolvidas antes de considerar uso em produção.

## Objetivos técnicos implícitos

- Padronizar integrações de comunicação atrás de contratos estáveis.
- Permitir expansão de canais sem reescrever o fluxo principal.
- Isolar detalhes de infraestrutura do domínio de notificação.
- Evoluir para um pacote reutilizável entre aplicações.

## Público-alvo

- Aplicações PHP que precisam de envio transacional multicanal.
- Times que querem desacoplar regra de negócio de APIs de comunicação.
- Projetos que pretendem crescer de um canal único para uma estratégia omnichannel.
