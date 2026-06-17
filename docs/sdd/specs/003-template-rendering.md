# Spec 003: Template Rendering

## Status

Proposta

## Problema

O repositório já sugere intenção de trabalhar com `layouts` e `renderer`, mas não existe uma estratégia definida para templates.

## Objetivo

Introduzir renderização de mensagem desacoplada do envio.

## Escopo

- contrato de renderer
- suporte inicial a templates de e-mail
- placeholders com dados dinâmicos
- validação de variáveis obrigatórias

## Fora de escopo

- editor visual
- catálogo multi-idioma completo
- versionamento avançado de templates

## Requisitos funcionais

1. O sistema deve renderizar conteúdo a partir de template e contexto.
2. Falhas de renderização devem ocorrer antes do envio.
3. Deve ser possível trocar o renderer sem alterar o caso de uso.

## Critérios de aceite

- existe interface de renderer
- existe implementação inicial de renderer
- e-mails podem ser gerados com template + contexto
- placeholders ausentes geram erro explícito

## Decisão sugerida

Modelar renderização como etapa anterior ao dispatch do canal. Isso evita acoplamento entre template engine e providers.
