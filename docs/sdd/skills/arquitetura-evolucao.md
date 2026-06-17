# Skill: Arquitetura e Evolução

## Quando usar

Use esta skill ao evoluir a estrutura do sistema, adicionar novos canais ou revisar fronteiras entre domínio, aplicação e infraestrutura.

## Objetivo

Evitar crescimento acidental do projeto com abstrações inconsistentes.

## Checklist

1. Confirme se a mudança pertence a `domain`, `application` ou `infra`.
2. Verifique se a nova regra de negócio depende de provider concreto.
3. Garanta que contratos novos sejam testáveis com doubles.
4. Evite introduzir strings soltas para conceitos centrais.
5. Atualize `docs/arquitetura.md` e a spec correspondente se houver impacto estrutural.

## Perguntas obrigatórias

- Isso é regra de negócio ou detalhe de integração?
- O payload é genérico demais para o canal?
- O resultado da operação está explícito?
- A mudança aumenta ou reduz acoplamento?

## Saída esperada

- código alinhado à camada correta
- documentação arquitetural atualizada
- critérios da spec revisados
