# Integração PagStar - Gateway de Pagamento

## Visão Geral

O gateway PagStar foi integrado ao sistema de pagamentos seguindo o mesmo padrão arquitetural dos outros gateways existentes (ONZ, EFI, PicPay). A integração permite processar pagamentos PIX através da API da PagStar.

## Configuração

### Variáveis de Ambiente

Adicione as seguintes variáveis ao seu arquivo `.env`:

```env
# PagStar API Configuration
PAGSTAR_API_URL=https://api.pagstar.com/v1/
PAGSTAR_TOKEN_LIVE=300
```

### Credenciais do Cliente

Para cada cliente que deseja usar o PagStar, é necessário configurar as credenciais através do endpoint de Customer Credentials:

```json
{
    "payment_handler_id": 4, // ID do handler PagStar
    "client_id": "seu_client_id_pagstar",
    "client_secret": "seu_client_secret_pagstar"
}
```

## Funcionalidades Implementadas

### 1. Criação de Pagamentos PIX
- Geração de QR Code PIX
- Configuração de data de expiração
- Suporte a CPF e CNPJ
- Metadados customizados

### 2. Webhooks
- Recebimento de notificações de status de pagamento
- Configuração automática de webhooks
- Suporte aos eventos: `payment.created`, `payment.updated`, `payment.completed`, `payment.failed`

### 3. Cancelamento de Pagamentos
- Cancelamento de pagamentos pendentes
- Suporte a diferentes motivos de cancelamento

### 4. Consulta de Status
- Verificação de status de pagamentos
- Sincronização com status internos do sistema

## Mapeamento de Status

| Status PagStar | Status Interno | Descrição |
|----------------|----------------|-----------|
| PENDING | AUTHORIZED | Pagamento autorizado, aguardando confirmação |
| PAID | CONFIRMED | Pagamento confirmado e processado |
| CANCELED | ABORTED | Pagamento cancelado |
| DENIED | DENIED | Pagamento negado |
| ERROR | NOT_FINISHED | Erro no processamento |
| FAILED | NOT_FINISHED | Falha no processamento |
| EXPIRED | ABORTED | Pagamento expirado |
| REFUNDED | REFUNDED | Pagamento estornado |
| CHARGEBACK | CHARGEDBACK | Chargeback |

## Endpoints Utilizados

### Autenticação
- `POST /oauth/token` - Obtenção de token de acesso

### Pagamentos
- `POST /payments` - Criação de pagamento PIX
- `GET /payments/{id}` - Consulta de pagamento
- `POST /payments/{id}/cancel` - Cancelamento de pagamento

### Webhooks
- `POST /webhooks` - Configuração de webhook

## Exemplo de Uso

### 1. Criar Credenciais do Cliente

```bash
POST /api/customer-credentials
{
    "payment_handler_id": 4,
    "client_id": "seu_client_id",
    "client_secret": "seu_client_secret"
}
```

### 2. Criar Pagamento

```bash
POST /api/payments
{
    "value": 100.00,
    "external_id": "pedido_123",
    "idempotence": "uuid-unico",
    "payment_method_id": 1, // PIX
    "responsible_name": "João Silva",
    "responsible_document": "12345678901",
    "customer_id": 1,
    "installments": 1,
    "expiration_date": "2024-12-31 23:59:59",
    "due_date": "2024-12-31 23:59:59"
}
```

### 3. Resposta do Pagamento

```json
{
    "id": 123,
    "value": 100.00,
    "payment_key": "00020126580014br.gov.bcb.pix...",
    "handler_id": "pagstar_payment_id",
    "payment_status": {
        "id": 3,
        "name": "AUTHORIZED"
    },
    "payment_method": {
        "id": 1,
        "name": "PIX",
        "slug": "pix"
    }
}
```

## Webhook

O sistema recebe webhooks no endpoint:
```
POST /api/payments/webhook?webhook_secret=seu_webhook_secret
```

### Estrutura do Webhook

```json
{
    "id": "pagstar_payment_id",
    "status": "PAID",
    "amount": 10000,
    "currency": "BRL",
    "external_id": "pedido_123",
    "created_at": "2024-01-01T10:00:00Z",
    "updated_at": "2024-01-01T10:05:00Z"
}
```

## Tratamento de Erros

O sistema trata os seguintes tipos de erro:

- **CustomerCredentialsNotFound**: Cliente não possui credenciais configuradas
- **CustomerCredentialsIncompleteHandler**: Credenciais incompletas
- **HandlerServiceAuthenticationFailed**: Falha na autenticação com PagStar
- **PaymentStatusNotMappedInHandlerService**: Status não mapeado
- **PaymentHandlerServiceException**: Erro geral do handler

## Logs

Todos os eventos são logados no sistema Laravel:
- Criação de pagamentos
- Falhas de autenticação
- Erros de processamento
- Webhooks recebidos

## Segurança

- Autenticação OAuth2 com client_id/client_secret
- Validação de webhook através de webhook_secret
- Cache de tokens de acesso para otimização
- Validação de dados de entrada

## Monitoramento

O sistema monitora:
- Taxa de sucesso de pagamentos
- Tempo de resposta da API
- Falhas de autenticação
- Webhooks recebidos vs processados

## Suporte

Para dúvidas sobre a integração PagStar:
1. Consulte a documentação oficial: https://docs.pagstar.com
2. Entre em contato com o suporte técnico da PagStar
3. Verifique os logs do sistema para diagnóstico de problemas
