# SDD

## Objetivo

Esta pasta organiza a evolução do projeto com uma abordagem `Specification-Driven Development`.

A ideia é simples:

1. descrever claramente a capacidade desejada
2. explicitar regras, restrições e critérios de aceite
3. implementar em ciclos curtos
4. revisar o sistema contra a spec, não contra memória informal

## Estrutura

- `specs/`: especificações incrementais
- `skills/`: guias operacionais para execução e revisão

## Como usar neste projeto

### Antes de implementar

- escolha ou crie uma spec
- defina escopo pequeno e observável
- liste critérios de aceite verificáveis

### Durante a implementação

- mantenha o código alinhado à spec
- registre desvios de modelagem
- não trate código comentado como feature pronta

### Depois da implementação

- valide critérios de aceite
- atualize a documentação arquitetural se houver mudança estrutural
- mova itens residuais para o backlog de melhorias

## Sequência recomendada de execução

1. `001-core-notification-pipeline.md`
2. `002-provider-hardening.md`
3. `003-template-rendering.md`
4. `004-observability-and-reliability.md`
