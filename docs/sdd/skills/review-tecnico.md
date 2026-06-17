# Skill: Review Técnico

## Quando usar

Use esta skill para revisar PRs, refactors e entregas de features do `Envelope`.

## Foco da revisão

1. corretude funcional
2. coerência de modelagem
3. acoplamento arquitetural
4. cobertura de testes
5. riscos operacionais

## Checklist

- o sender recebe o tipo correto de payload?
- a configuração é validada cedo?
- falhas são tratadas de forma consistente?
- existe vazamento de detalhes do provider para o domínio?
- há código comentado representando feature incompleta?
- os testes cobrem fluxo feliz e falhas?

## Saída esperada

- bugs priorizados por severidade
- gaps de arquitetura apontados com clareza
- recomendações vinculadas à spec correta
