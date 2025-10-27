# Payment Gateway API Documentation

## Table of Contents
1. [Overview](#overview)
2. [Authentication](#authentication)
3. [API Endpoints](#api-endpoints)
4. [Data Models](#data-models)
5. [Error Handling](#error-handling)
6. [Webhooks](#webhooks)
7. [Examples](#examples)
8. [Integration Guide](#integration-guide)

## Overview

This Payment Gateway API is a microservice designed to create, manage, integrate, and provide payment methods for all applications within an organization. It supports multiple payment handlers including ONZ, PicPay, and PagStar.

**Base URL**: `http://your-domain.com/api`

**Supported Payment Methods**:
- Credit Card
- Debit Card  
- PIX (Brazilian instant payment)
- Bank Invoice/Boleto
- Digital Wallets (PicPay)

**Supported Payment Handlers**:
- ONZ
- PicPay (Wallet & PIX)
- PagStar

## Authentication

The API uses Laravel Sanctum for authentication with Bearer tokens.

### Register User
**POST** `/register`

Register a new user in the system.

**Request Body**:
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

**Response** (201):
```json
{
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "created_at": "2024-01-15T10:00:00.000000Z",
    "updated_at": "2024-01-15T10:00:00.000000Z"
  },
  "access_token": "1|abc123def456...",
  "token_type": "Bearer"
}
```

### Login
**POST** `/login`

Authenticate a user and receive an access token.

**Request Body**:
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

**Response** (200):
```json
{
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com"
  },
  "access_token": "1|abc123def456...",
  "token_type": "Bearer"
}
```

### Logout
**POST** `/logout`

Revoke the current access token.

**Headers**:
```
Authorization: Bearer {token}
```

**Response** (200):
```json
{
  "message": "Successfully logged out"
}
```

## API Endpoints

All authenticated endpoints require the `Authorization: Bearer {token}` header.

### Customers

#### List Customers
**GET** `/customers`

**Response** (200):
```json
{
  "data": [
    {
      "id": 1,
      "name": "Customer Name",
      "url": "https://customer-website.com",
      "user_id": 1,
      "created_at": "2024-01-15T10:00:00.000000Z",
      "updated_at": "2024-01-15T10:00:00.000000Z"
    }
  ]
}
```

#### Create Customer
**POST** `/customers`

**Request Body**:
```json
{
  "name": "Customer Name",
  "url": "https://customer-website.com",
  "email": "customer@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

**Validation Rules**:
- `name`: required, string, 3-50 characters
- `url`: required, valid URL, max 255 characters
- `email`: required, valid email, max 255 characters, unique
- `password`: required, confirmed, follows default password rules

#### Get Customer
**GET** `/customers/{id}`

#### Update Customer
**PUT** `/customers/{id}`

**Request Body**:
```json
{
  "name": "Updated Customer Name",
  "url": "https://updated-website.com"
}
```

#### Delete Customer
**DELETE** `/customers/{id}`

### Payment Methods

#### List Payment Methods
**GET** `/payment-methods`

**Response** (200):
```json
{
  "data": [
    {
      "id": 1,
      "name": "Credit Card",
      "slug": "credit_card",
      "transparent": true,
      "payment_handler_id": 1,
      "payment_handler": {
        "id": 1,
        "name": "ONZ",
        "slug": "onz"
      }
    },
    {
      "id": 2,
      "name": "PIX",
      "slug": "pix",
      "transparent": false,
      "payment_handler_id": 2,
      "payment_handler": {
        "id": 2,
        "name": "PicPay PIX",
        "slug": "picpay_pix"
      }
    }
  ]
}
```

### Customer Payment Methods

#### List Customer Payment Methods
**GET** `/customer-payment-methods`

**Query Parameters**:
- `customer_id`: Customer ID (automatically filled from authenticated user)

#### Associate Payment Methods to Customer
**POST** `/customer-payment-methods`

**Request Body**:
```json
{
  "payment_method": [
    {"id": 1},
    {"id": 2}
  ]
}
```

**Validation Rules**:
- All payment methods must be transparent or only one non-transparent method
- All payment methods must be of different types
- Payment method IDs must exist

### Payments

#### Create Payment
**POST** `/payments`

**Request Body for Credit/Debit Card**:
```json
{
  "value": 100.50,
  "external_id": "order_123456",
  "idempotence": "550e8400-e29b-41d4-a716-446655440000",
  "payment_method_id": 1,
  "responsible_name": "John Doe",
  "responsible_document": "12345678901",
  "installments": 1,
  "payment_card": {
    "card_number": "4111111111111111",
    "holder_name": "JOHN DOE",
    "expiration_date": "12/2025",
    "security_code": "123",
    "brand": "visa"
  }
}
```

**Request Body for PIX**:
```json
{
  "value": 100.50,
  "external_id": "order_123456",
  "idempotence": "550e8400-e29b-41d4-a716-446655440000",
  "payment_method_id": 2,
  "responsible_name": "John Doe",
  "responsible_document": "12345678901",
  "installments": 1,
  "expiration_date": "2024-12-31 23:59:59",
  "due_date": "2024-12-31 23:59:59"
}
```

**Validation Rules**:
- `value`: required, decimal with 2 places
- `external_id`: required, string
- `idempotence`: required, unique UUID
- `payment_method_id`: required, integer, must exist
- `responsible_name`: required, string, 4-255 characters
- `responsible_document`: required, string, 11-20 characters (CPF/CNPJ)
- `installments`: required, integer, minimum 1

**For Credit/Debit Cards**:
- `payment_card.card_number`: required, 16 digits
- `payment_card.holder_name`: required, string
- `payment_card.expiration_date`: required, format MM/YYYY
- `payment_card.security_code`: required, 3 digits
- `payment_card.brand`: required, one of: visa, master, amex

**For PIX/Invoice**:
- `expiration_date`: required, format YYYY-MM-DD HH:mm:ss, after today
- `due_date`: required, format YYYY-MM-DD HH:mm:ss, after today

**Response** (200):
```json
{
  "data": {
    "id": 123,
    "value": 100.50,
    "external_id": "order_123456",
    "idempotence": "550e8400-e29b-41d4-a716-446655440000",
    "payment_method_id": 2,
    "payment_handler_id": 2,
    "customer_id": 1,
    "payment_status_id": 3,
    "responsible_name": "John Doe",
    "responsible_document": "12345678901",
    "handler_id": "pagstar_payment_id_123",
    "installments": 1,
    "payment_key": "00020126580014br.gov.bcb.pix...",
    "expiration_date": "2024-12-31 23:59:59",
    "due_date": "2024-12-31 23:59:59",
    "created_at": "2024-01-15T10:00:00.000000Z",
    "updated_at": "2024-01-15T10:00:00.000000Z",
    "payment_status": {
      "id": 3,
      "name": "AUTHORIZED"
    },
    "payment_method": {
      "id": 2,
      "name": "PIX",
      "slug": "pix"
    }
  }
}
```

**Response for Async Processing** (202):
```json
{
  "data": {
    "message": "Payment is being processed"
  }
}
```

#### Get Payment
**GET** `/payments/{id}`

**Response** (200):
```json
{
  "data": {
    "id": 123,
    "value": 100.50,
    "external_id": "order_123456",
    "payment_status": {
      "id": 4,
      "name": "CONFIRMED"
    },
    "payment_method": {
      "id": 2,
      "name": "PIX",
      "slug": "pix"
    },
    "customer": {
      "id": 1,
      "name": "Customer Name"
    }
  }
}
```

### Customer Credentials

Customer credentials are used to store payment handler authentication data for each customer.

#### List Customer Credentials
**GET** `/customers-credentials`

#### Create Customer Credentials
**POST** `/customers-credentials`

**Request Body**:
```json
{
  "payment_handler_id": 4,
  "client_id": "your_pagstar_client_id",
  "client_secret": "your_pagstar_client_secret",
  "pix_key": "your_pix_key@email.com",
  "certificate": "-----BEGIN CERTIFICATE-----\n...",
  "certificate_key": "-----BEGIN PRIVATE KEY-----\n..."
}
```

**Validation Rules**:
- `payment_handler_id`: required, integer, must exist
- `client_id`: required, string, 3-255 characters
- `client_secret`: required, string, 3-255 characters
- `pix_key`: optional, string, 3-255 characters
- `certificate`: optional, string, minimum 10 characters
- `certificate_key`: optional, string, minimum 10 characters

#### Update Customer Credentials
**PUT** `/customers-credentials`

## Data Models

### Customer
```json
{
  "id": 1,
  "name": "Customer Name",
  "url": "https://customer-website.com",
  "user_id": 1,
  "created_at": "2024-01-15T10:00:00.000000Z",
  "updated_at": "2024-01-15T10:00:00.000000Z",
  "deleted_at": null
}
```

### Payment
```json
{
  "id": 1,
  "value": 100.50,
  "external_id": "order_123",
  "idempotence": "uuid",
  "payment_method_id": 1,
  "payment_handler_id": 1,
  "customer_id": 1,
  "payment_status_id": 1,
  "responsible_name": "John Doe",
  "responsible_document": "12345678901",
  "handler_id": "external_payment_id",
  "installments": 1,
  "payment_key": "pix_code_or_card_token",
  "expiration_date": "2024-12-31 23:59:59",
  "due_date": "2024-12-31 23:59:59",
  "created_at": "2024-01-15T10:00:00.000000Z",
  "updated_at": "2024-01-15T10:00:00.000000Z"
}
```

### Payment Method
```json
{
  "id": 1,
  "name": "Credit Card",
  "slug": "credit_card",
  "transparent": true,
  "payment_handler_id": 1
}
```

### Payment Handler
```json
{
  "id": 1,
  "name": "ONZ",
  "slug": "onz",
  "webhook_secret": "secret_key",
  "webhook_auto_config": true
}
```

### Payment Status

| ID | Name | Description |
|----|------|-------------|
| 1 | GENERATED | Payment created but not processed |
| 2 | NOT_FINISHED | Payment processing failed |
| 3 | AUTHORIZED | Payment authorized, awaiting confirmation |
| 4 | CONFIRMED | Payment confirmed and completed |
| 5 | DENIED | Payment denied |
| 6 | ABORTED | Payment cancelled/aborted |
| 7 | REFUNDED | Payment refunded |
| 8 | CHARGEDBACK | Payment charged back |

## Error Handling

The API returns standard HTTP status codes and JSON error responses.

### Error Response Format
```json
{
  "message": "Error description",
  "errors": {
    "field_name": [
      "Validation error message"
    ]
  }
}
```

### Common Status Codes
- `200` - Success
- `201` - Created
- `202` - Accepted (async processing)
- `400` - Bad Request
- `401` - Unauthorized
- `403` - Forbidden
- `404` - Not Found
- `422` - Validation Error
- `500` - Internal Server Error

### Validation Errors (422)
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": [
      "The email field is required."
    ],
    "payment_method_id": [
      "Payment method not found."
    ]
  }
}
```

## Webhooks

### Payment Webhook
**POST** `/payments/webhook`

**Query Parameters**:
- `webhook_secret`: Required webhook secret for validation

**Request Body Examples**:

**ONZ Webhook**:
```json
{
  "handler_slug": "onz",
  "txid": "tx_123456789",
  "status": "approved",
  "amount": 10050,
  "webhook_secret": "your_webhook_secret"
}
```

**PicPay Webhook**:
```json
{
  "referenceId": "picpay_ref_123",
  "status": "paid",
  "amount": 10050
}
```

**PagStar Webhook**:
```json
{
  "id": "pagstar_payment_id",
  "status": "PAID",
  "amount": 10050,
  "currency": "BRL",
  "external_id": "order_123"
}
```

**Response** (200):
```json
{
  "data": {
    "message": "Webhook received successfully"
  }
}
```

### Status Mapping

#### PagStar Status Mapping
| PagStar Status | Internal Status | Description |
|----------------|-----------------|-------------|
| PENDING | AUTHORIZED | Awaiting confirmation |
| PAID | CONFIRMED | Payment confirmed |
| CANCELED | ABORTED | Cancelled |
| DENIED | DENIED | Denied |
| ERROR | NOT_FINISHED | Error occurred |
| FAILED | NOT_FINISHED | Failed |
| EXPIRED | ABORTED | Expired |
| REFUNDED | REFUNDED | Refunded |
| CHARGEBACK | CHARGEDBACK | Chargeback |

## Examples

### Complete Payment Flow Example

#### 1. Register and Login
```bash
# Register
curl -X POST http://your-domain.com/api/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'

# Login
curl -X POST http://your-domain.com/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "password123"
  }'
```

#### 2. Create Customer
```bash
curl -X POST http://your-domain.com/api/customers \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{
    "name": "My Store",
    "url": "https://mystore.com",
    "email": "store@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

#### 3. Set Up Customer Credentials (for PagStar)
```bash
curl -X POST http://your-domain.com/api/customers-credentials \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{
    "payment_handler_id": 4,
    "client_id": "your_pagstar_client_id",
    "client_secret": "your_pagstar_client_secret"
  }'
```

#### 4. Get Available Payment Methods
```bash
curl -X GET http://your-domain.com/api/payment-methods \
  -H "Authorization: Bearer YOUR_TOKEN"
```

#### 5. Associate Payment Methods to Customer
```bash
curl -X POST http://your-domain.com/api/customer-payment-methods \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{
    "payment_method": [
      {"id": 1},
      {"id": 2}
    ]
  }'
```

#### 6. Create PIX Payment
```bash
curl -X POST http://your-domain.com/api/payments \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{
    "value": 100.00,
    "external_id": "order_123456",
    "idempotence": "550e8400-e29b-41d4-a716-446655440000",
    "payment_method_id": 2,
    "responsible_name": "John Doe",
    "responsible_document": "12345678901",
    "installments": 1,
    "expiration_date": "2024-12-31 23:59:59",
    "due_date": "2024-12-31 23:59:59"
  }'
```

#### 7. Check Payment Status
```bash
curl -X GET http://your-domain.com/api/payments/123 \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### Credit Card Payment Example
```bash
curl -X POST http://your-domain.com/api/payments \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{
    "value": 250.75,
    "external_id": "order_789",
    "idempotence": "550e8400-e29b-41d4-a716-446655440001",
    "payment_method_id": 1,
    "responsible_name": "Jane Smith",
    "responsible_document": "98765432100",
    "installments": 3,
    "payment_card": {
      "card_number": "4111111111111111",
      "holder_name": "JANE SMITH",
      "expiration_date": "12/2026",
      "security_code": "456",
      "brand": "visa"
    }
  }'
```

## Integration Guide

### Prerequisites
1. Laravel application with Sanctum authentication
2. Database with required migrations
3. Environment variables configured
4. Payment handler credentials

### Environment Variables
```env
# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=payment_gateway
DB_USERNAME=root
DB_PASSWORD=

# PagStar Configuration
PAGSTAR_API_URL=https://api.pagstar.com/v1/
PAGSTAR_TOKEN_LIVE=300

# Webhook Configuration
WEBHOOK_SECRET=your_secure_webhook_secret
```

### Setup Steps

1. **Install Dependencies**
```bash
composer install
```

2. **Run Migrations**
```bash
php artisan migrate
```

3. **Seed Database**
```bash
php artisan db:seed
php artisan db:seed --class=PagStarSeeder
```

4. **Configure Webhooks**
Set up webhook endpoints in your payment provider dashboards:
- URL: `https://your-domain.com/api/payments/webhook`
- Secret: Use the `WEBHOOK_SECRET` from your environment

### Best Practices

1. **Idempotency**: Always use unique UUIDs for the `idempotence` field to prevent duplicate payments.

2. **Error Handling**: Implement proper error handling for all API responses, especially validation errors (422) and authentication errors (401).

3. **Webhook Security**: Always validate webhook signatures and use HTTPS endpoints.

4. **Rate Limiting**: The API implements rate limiting. Handle 429 responses appropriately.

5. **Logging**: Monitor payment status changes and webhook deliveries.

6. **Testing**: Use the provided test endpoints and sandbox credentials before going live.

### Security Considerations

1. **Authentication**: All payment endpoints require valid Bearer tokens.
2. **HTTPS**: Always use HTTPS in production.
3. **Input Validation**: All inputs are validated server-side.
4. **IP Whitelisting**: Configure IP whitelisting for sensitive operations.
5. **Webhook Validation**: Webhooks include secret validation.

### Support

For technical support or integration questions:
1. Check the API logs for detailed error messages
2. Review the validation rules for request formatting
3. Ensure all required environment variables are set
4. Verify payment handler credentials are correct

---

*This documentation covers the complete Payment Gateway API. For specific payment handler documentation, refer to the individual provider guides (ONZ, PicPay, PagStar).*