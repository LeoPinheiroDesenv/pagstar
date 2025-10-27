# Payment Processing API Documentation

## Overview

This Laravel-based payment processing API provides comprehensive functionality for managing customers, payment methods, payments, and webhooks. The API supports multiple payment handlers including ONZ, PicPay, and PagStar, with support for various payment methods like credit cards, PIX, and invoices.

## Base URL

```
https://your-domain.com/api
```

## Authentication

The API uses Laravel Sanctum for authentication. All protected endpoints require a Bearer token in the Authorization header.

### Authentication Header
```
Authorization: Bearer {your-token}
```

## API Endpoints

### Authentication Endpoints

#### POST /login
Authenticate a user and receive an access token.

**Request Body:**
```json
{
    "email": "user@example.com",
    "password": "password123"
}
```

**Response:**
```json
{
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "user@example.com",
        "created_at": "2024-01-01T00:00:00.000000Z",
        "updated_at": "2024-01-01T00:00:00.000000Z"
    },
    "access_token": "1|abcdef123456...",
    "token_type": "Bearer"
}
```

#### POST /register
Register a new user and receive an access token.

**Request Body:**
```json
{
    "name": "John Doe",
    "email": "user@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

**Response:**
```json
{
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "user@example.com",
        "created_at": "2024-01-01T00:00:00.000000Z",
        "updated_at": "2024-01-01T00:00:00.000000Z"
    },
    "access_token": "1|abcdef123456...",
    "token_type": "Bearer"
}
```

#### POST /logout
Logout the authenticated user and revoke the current token.

**Headers:**
```
Authorization: Bearer {your-token}
```

**Response:**
```json
{
    "message": "Successfully logged out"
}
```

### Customer Management

#### GET /customers
Retrieve all customers for the authenticated user.

**Headers:**
```
Authorization: Bearer {your-token}
```

**Response:**
```json
[
    {
        "id": 1,
        "name": "Customer Name",
        "url": "https://customer-website.com",
        "user_id": 1,
        "created_at": "2024-01-01T00:00:00.000000Z",
        "updated_at": "2024-01-01T00:00:00.000000Z",
        "deleted_at": null
    }
]
```

#### POST /customers
Create a new customer.

**Headers:**
```
Authorization: Bearer {your-token}
```

**Request Body:**
```json
{
    "name": "Customer Name",
    "url": "https://customer-website.com"
}
```

**Response:**
```json
{
    "id": 1,
    "name": "Customer Name",
    "url": "https://customer-website.com",
    "user_id": 1,
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T00:00:00.000000Z"
}
```

#### GET /customers/{id}
Retrieve a specific customer by ID.

**Headers:**
```
Authorization: Bearer {your-token}
```

**Response:**
```json
{
    "id": 1,
    "name": "Customer Name",
    "url": "https://customer-website.com",
    "user_id": 1,
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T00:00:00.000000Z"
}
```

#### PUT /customers/{id}
Update a specific customer.

**Headers:**
```
Authorization: Bearer {your-token}
```

**Request Body:**
```json
{
    "name": "Updated Customer Name",
    "url": "https://updated-customer-website.com"
}
```

**Response:**
```json
{
    "id": 1,
    "name": "Updated Customer Name",
    "url": "https://updated-customer-website.com",
    "user_id": 1,
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T12:00:00.000000Z"
}
```

#### DELETE /customers/{id}
Delete a specific customer (soft delete).

**Headers:**
```
Authorization: Bearer {your-token}
```

**Response:**
```
HTTP 204 No Content
```

### Payment Methods

#### GET /payment-methods
Retrieve all available payment methods.

**Headers:**
```
Authorization: Bearer {your-token}
```

**Response:**
```json
[
    {
        "id": 1,
        "name": "Credit Card",
        "slug": "credit_card",
        "transparent": true,
        "payment_handler_id": 1,
        "payment_handler": {
            "id": 1,
            "name": "ONZ",
            "slug": "onz",
            "webhook_secret": "secret123",
            "webhook_auto_config": true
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
            "name": "PicPay",
            "slug": "picpay_pix",
            "webhook_secret": "secret456",
            "webhook_auto_config": true
        }
    }
]
```

### Customer Payment Methods

#### GET /customer-payment-methods
Retrieve payment methods associated with a customer.

**Headers:**
```
Authorization: Bearer {your-token}
```

**Query Parameters:**
- `customer_id` (required): The customer ID

**Response:**
```json
[
    {
        "id": 1,
        "customer_id": 1,
        "payment_method_id": 1,
        "payment_method": {
            "id": 1,
            "name": "Credit Card",
            "slug": "credit_card",
            "transparent": true,
            "payment_handler_id": 1
        }
    }
]
```

#### POST /customer-payment-methods
Associate a payment method with a customer.

**Headers:**
```
Authorization: Bearer {your-token}
```

**Request Body:**
```json
{
    "customer_id": 1,
    "payment_method_id": 1
}
```

**Response:**
```json
{
    "id": 1,
    "customer_id": 1,
    "payment_method_id": 1,
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T00:00:00.000000Z"
}
```

### Payment Processing

#### POST /payments
Create a new payment.

**Headers:**
```
Authorization: Bearer {your-token}
Content-Type: application/json
```

**Request Body (Credit Card Payment):**
```json
{
    "value": 100.50,
    "external_id": "order_123",
    "idempotence": "550e8400-e29b-41d4-a716-446655440000",
    "payment_method_id": 1,
    "responsible_name": "John Doe",
    "responsible_document": "12345678901",
    "installments": 1,
    "payment_card": {
        "card_number": "4111111111111111",
        "holder_name": "JOHN DOE",
        "expiration_date": "12/25",
        "security_code": "123",
        "brand": "visa"
    }
}
```

**Request Body (PIX Payment):**
```json
{
    "value": 100.50,
    "external_id": "order_123",
    "idempotence": "550e8400-e29b-41d4-a716-446655440000",
    "payment_method_id": 2,
    "responsible_name": "John Doe",
    "responsible_document": "12345678901",
    "installments": 1,
    "expiration_date": "2024-12-31 23:59:59",
    "due_date": "2024-12-31 23:59:59"
}
```

**Response (Immediate Processing):**
```json
{
    "id": 1,
    "value": 100.50,
    "external_id": "order_123",
    "idempotence": "550e8400-e29b-41d4-a716-446655440000",
    "payment_method_id": 1,
    "payment_handler_id": 1,
    "customer_id": 1,
    "payment_status_id": 1,
    "responsible_name": "John Doe",
    "responsible_document": "12345678901",
    "handler_id": "handler_123",
    "installments": 1,
    "payment_key": "pix_key_123",
    "expiration_date": null,
    "due_date": null,
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T00:00:00.000000Z"
}
```

**Response (Asynchronous Processing):**
```json
{
    "message": "Request accepted. Processing is underway."
}
```

#### GET /payments/{id}
Retrieve a specific payment by ID.

**Headers:**
```
Authorization: Bearer {your-token}
```

**Response:**
```json
{
    "id": 1,
    "value": 100.50,
    "external_id": "order_123",
    "idempotence": "550e8400-e29b-41d4-a716-446655440000",
    "payment_method_id": 1,
    "payment_handler_id": 1,
    "customer_id": 1,
    "payment_status_id": 2,
    "responsible_name": "John Doe",
    "responsible_document": "12345678901",
    "handler_id": "handler_123",
    "installments": 1,
    "payment_key": "pix_key_123",
    "expiration_date": null,
    "due_date": null,
    "payment_method": {
        "id": 1,
        "name": "Credit Card",
        "slug": "credit_card",
        "transparent": true,
        "payment_handler_id": 1
    },
    "payment_handler": {
        "id": 1,
        "name": "ONZ",
        "slug": "onz",
        "webhook_secret": "secret123",
        "webhook_auto_config": true
    },
    "customer": {
        "id": 1,
        "name": "Customer Name",
        "url": "https://customer-website.com",
        "user_id": 1
    },
    "payment_status": {
        "id": 2,
        "name": "Paid"
    },
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T00:00:00.000000Z"
}
```

### Customer Credentials

#### GET /customers-credentials
Retrieve customer credentials for payment handlers.

**Headers:**
```
Authorization: Bearer {your-token}
```

**Query Parameters:**
- `customer_id` (required): The customer ID

**Response:**
```json
[
    {
        "id": 1,
        "customer_id": 1,
        "payment_handler_id": 1,
        "client_id": "client_123",
        "client_secret": "secret_456",
        "pix_key": "pix_key_789",
        "certificate": "certificate_data",
        "certificate_key": "certificate_key_data",
        "webhook_success": "https://webhook-success.com",
        "created_at": "2024-01-01T00:00:00.000000Z",
        "updated_at": "2024-01-01T00:00:00.000000Z"
    }
]
```

#### POST /customers-credentials
Create customer credentials for a payment handler.

**Headers:**
```
Authorization: Bearer {your-token}
```

**Request Body:**
```json
{
    "customer_id": 1,
    "payment_handler_id": 1,
    "client_id": "client_123",
    "client_secret": "secret_456",
    "pix_key": "pix_key_789",
    "certificate": "certificate_data",
    "certificate_key": "certificate_key_data",
    "webhook_success": "https://webhook-success.com"
}
```

**Response:**
```json
{
    "id": 1,
    "customer_id": 1,
    "payment_handler_id": 1,
    "client_id": "client_123",
    "client_secret": "secret_456",
    "pix_key": "pix_key_789",
    "certificate": "certificate_data",
    "certificate_key": "certificate_key_data",
    "webhook_success": "https://webhook-success.com",
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T00:00:00.000000Z"
}
```

#### PUT /customers-credentials
Update customer credentials.

**Headers:**
```
Authorization: Bearer {your-token}
```

**Request Body:**
```json
{
    "id": 1,
    "customer_id": 1,
    "payment_handler_id": 1,
    "client_id": "updated_client_123",
    "client_secret": "updated_secret_456",
    "pix_key": "updated_pix_key_789",
    "certificate": "updated_certificate_data",
    "certificate_key": "updated_certificate_key_data",
    "webhook_success": "https://updated-webhook-success.com"
}
```

**Response:**
```json
{
    "id": 1,
    "customer_id": 1,
    "payment_handler_id": 1,
    "client_id": "updated_client_123",
    "client_secret": "updated_secret_456",
    "pix_key": "updated_pix_key_789",
    "certificate": "updated_certificate_data",
    "certificate_key": "updated_certificate_key_data",
    "webhook_success": "https://updated-webhook-success.com",
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T12:00:00.000000Z"
}
```

### Webhooks

#### POST /payments/webhook
Receive payment status updates from payment handlers.

**Headers:**
```
Content-Type: application/json
```

**Request Body (ONZ Webhook):**
```json
{
    "handler_slug": "onz",
    "txid": "transaction_123",
    "status": "paid",
    "amount": 100.50
}
```

**Request Body (PicPay Webhook):**
```json
{
    "handler_slug": "picpay_pix",
    "id": "payment_456",
    "status": "paid",
    "amount": 100.50
}
```

**Response (Success):**
```json
{
    "message": "Webhook received successfully"
}
```

**Response (Error):**
```json
{
    "message": "Webhook processing failed"
}
```

## Data Models

### Customer
```json
{
    "id": "integer",
    "name": "string",
    "url": "string",
    "user_id": "integer",
    "created_at": "datetime",
    "updated_at": "datetime",
    "deleted_at": "datetime|null"
}
```

### Payment
```json
{
    "id": "integer",
    "value": "decimal(10,2)",
    "external_id": "string",
    "idempotence": "uuid",
    "payment_method_id": "integer",
    "payment_handler_id": "integer",
    "customer_id": "integer",
    "payment_status_id": "integer",
    "responsible_name": "string",
    "responsible_document": "string",
    "handler_id": "string",
    "installments": "integer",
    "payment_key": "string",
    "expiration_date": "datetime|null",
    "due_date": "datetime|null",
    "created_at": "datetime",
    "updated_at": "datetime"
}
```

### PaymentMethod
```json
{
    "id": "integer",
    "name": "string",
    "slug": "string",
    "transparent": "boolean",
    "payment_handler_id": "integer"
}
```

### PaymentHandler
```json
{
    "id": "integer",
    "name": "string",
    "slug": "string",
    "webhook_secret": "string",
    "webhook_auto_config": "boolean"
}
```

### CustomerCredentials
```json
{
    "id": "integer",
    "customer_id": "integer",
    "payment_handler_id": "integer",
    "client_id": "string",
    "client_secret": "string",
    "pix_key": "string",
    "certificate": "text",
    "certificate_key": "text",
    "webhook_success": "string",
    "created_at": "datetime",
    "updated_at": "datetime"
}
```

## Error Handling

The API returns standard HTTP status codes and error messages in JSON format.

### Common Error Responses

#### 400 Bad Request
```json
{
    "message": "Validation failed",
    "errors": {
        "field_name": ["The field name field is required."]
    }
}
```

#### 401 Unauthorized
```json
{
    "message": "Unauthenticated."
}
```

#### 404 Not Found
```json
{
    "message": "Resource not found"
}
```

#### 422 Unprocessable Entity
```json
{
    "message": "The given data was invalid.",
    "errors": {
        "email": ["The email has already been taken."]
    }
}
```

#### 500 Internal Server Error
```json
{
    "message": "Internal server error"
}
```

## Rate Limiting

The API implements rate limiting for authentication endpoints:
- Login attempts: 5 attempts per minute per IP address
- IP whitelist functionality available for bypassing rate limits

## Payment Method Types

### Credit Card
- **Slug:** `credit_card`
- **Required Fields:** `payment_card` object with card details
- **Card Brands:** visa, master, amex
- **Processing:** Asynchronous via job queue

### Debit Card
- **Slug:** `debit_card`
- **Required Fields:** `payment_card` object with card details
- **Card Brands:** visa, master, amex
- **Processing:** Asynchronous via job queue

### PIX
- **Slug:** `pix`
- **Required Fields:** `expiration_date`, `due_date`
- **Processing:** Immediate

### Invoice
- **Slug:** `invoice`
- **Required Fields:** `expiration_date`, `due_date`
- **Processing:** Immediate

## Payment Statuses

- **Generated:** Payment created but not processed
- **Paid:** Payment successfully completed
- **Failed:** Payment processing failed
- **Cancelled:** Payment was cancelled
- **Refunded:** Payment was refunded

## Webhook Integration

The API supports webhooks from multiple payment handlers:

### Supported Handlers
- **ONZ:** Uses `txid` field for payment identification
- **PicPay Wallet:** Uses `referenceId` field for payment identification
- **PicPay PIX:** Uses `id` field for payment identification
- **PagStar:** Uses `id` field for payment identification

### Webhook Processing
- Webhooks are processed asynchronously with a 30-second delay
- Payment status updates are automatically applied
- Failed webhook processing is logged for debugging

## Security Considerations

1. **Authentication:** All protected endpoints require valid Bearer tokens
2. **Rate Limiting:** Login endpoints are rate-limited to prevent brute force attacks
3. **Input Validation:** All inputs are validated using Laravel's validation rules
4. **Idempotence:** Payment creation uses UUID-based idempotence keys
5. **Webhook Security:** Webhook endpoints should be secured with proper authentication

## Examples

### Complete Payment Flow

1. **Register/Login:**
```bash
curl -X POST https://your-domain.com/api/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

2. **Create Customer:**
```bash
curl -X POST https://your-domain.com/api/customers \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "My Store",
    "url": "https://mystore.com"
  }'
```

3. **Get Payment Methods:**
```bash
curl -X GET https://your-domain.com/api/payment-methods \
  -H "Authorization: Bearer {token}"
```

4. **Create Payment:**
```bash
curl -X POST https://your-domain.com/api/payments \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "value": 100.50,
    "external_id": "order_123",
    "idempotence": "550e8400-e29b-41d4-a716-446655440000",
    "payment_method_id": 1,
    "responsible_name": "John Doe",
    "responsible_document": "12345678901",
    "installments": 1,
    "payment_card": {
      "card_number": "4111111111111111",
      "holder_name": "JOHN DOE",
      "expiration_date": "12/25",
      "security_code": "123",
      "brand": "visa"
    }
  }'
```

5. **Check Payment Status:**
```bash
curl -X GET https://your-domain.com/api/payments/1 \
  -H "Authorization: Bearer {token}"
```

This documentation provides comprehensive coverage of all public APIs, functions, and components in the payment processing system, including detailed examples and usage instructions.