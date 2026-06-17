# Melhorias Futuras

## 1.Prioridade alta

### 1.1 Corrigir inconsistências funcionais

- ajustar `SmtpEmailSender` para trabalhar com o payload real que recebe
- importar corretamente `PHPMailer`
- revisar mapeamento de configs e nomes de propriedades
- remover ou completar arquivos vazios do domínio

### 1.2 Fortalecer o domínio

- criar enum de canais
- separar payloads por tipo de mensagem
- introduzir objeto de resultado de entrega
- validar destinatários por canal

### 1.3 aumentar testabilidade

- criar testes unitários para cada sender
- criar testes de contrato para a factory
- remover testes placeholder
- incluir cenários de erro e falha parcial

## 2. Prioridade média

### 2.1 Evoluir capacidade de produto

- suporte real a `sms`
- suporte real a `push`
- templates de mensagem
- renderização por layout
- internacionalização básica

### 2.2 Melhorar operação

- logs estruturados
- métricas
- timeout configurável
- retry com backoff
- idempotência

## 3. Prioridade estratégica

### 3.1Tornar o pacote production-ready

- fila assíncrona opcional
- persistência de delivery attempts
- fallback entre providers
- abstração para múltiplos providers por canal
- configuração por ambiente sem valores hardcoded

### 3.2 Melhorar ergonomia para clientes

- facade pública estável
- builders para criação de notificações
- documentação de integração com exemplos
- contrato semântico de erros

## 3.3 Backlog técnico sugerido

1. Corrigir bugs e inconsistências do fluxo atual.
2. Fechar modelagem do domínio por canal.
3. Implementar resultados estruturados e testes.
4. Introduzir observabilidade.
5. Adicionar modo assíncrono e políticas de confiabilidade.
