# Payment Gateway Usage Guide

## Table of Contents
1. [Quick Start](#quick-start)
2. [Authentication Setup](#authentication-setup)
3. [Customer Management](#customer-management)
4. [Payment Method Configuration](#payment-method-configuration)
5. [Payment Processing](#payment-processing)
6. [Webhook Integration](#webhook-integration)
7. [Error Handling](#error-handling)
8. [Testing](#testing)
9. [Production Deployment](#production-deployment)
10. [Troubleshooting](#troubleshooting)

## Quick Start

### 1. Installation and Setup

```bash
# Clone the repository
git clone <repository-url>
cd payment-gateway

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database in .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=payment_gateway
DB_USERNAME=root
DB_PASSWORD=

# Run migrations
php artisan migrate

# Seed the database
php artisan db:seed
php artisan db:seed --class=PagStarSeeder
```

### 2. Environment Configuration

Add these variables to your `.env` file:

```env
# PagStar Configuration
PAGSTAR_API_URL=https://api.pagstar.com/v1/
PAGSTAR_TOKEN_LIVE=300

# ONZ Configuration (if using)
ONZ_API_URL=https://api.onz.com/
ONZ_CLIENT_ID=your_onz_client_id
ONZ_CLIENT_SECRET=your_onz_client_secret

# PicPay Configuration (if using)
PICPAY_API_URL=https://api.picpay.com/
PICPAY_TOKEN=your_picpay_token

# Webhook Configuration
WEBHOOK_SECRET=your_secure_webhook_secret_here
```

### 3. Start the Application

```bash
# Start the development server
php artisan serve

# Start queue worker (for async processing)
php artisan queue:work
```

## Authentication Setup

### Register a New User

```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "SecurePassword123!",
    "password_confirmation": "SecurePassword123!"
  }'
```

**Response:**
```json
{
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "created_at": "2024-01-15T10:00:00.000000Z",
    "updated_at": "2024-01-15T10:00:00.000000Z"
  },
  "access_token": "1|abc123def456ghi789...",
  "token_type": "Bearer"
}
```

### Login and Get Token

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "SecurePassword123!"
  }'
```

**Save the token for subsequent requests:**
```bash
export API_TOKEN="1|abc123def456ghi789..."
```

## Customer Management

### Create a Customer

```bash
curl -X POST http://localhost:8000/api/customers \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $API_TOKEN" \
  -d '{
    "name": "My E-commerce Store",
    "url": "https://mystore.com",
    "email": "store@mystore.com",
    "password": "StorePassword123!",
    "password_confirmation": "StorePassword123!"
  }'
```

### List All Customers

```bash
curl -X GET http://localhost:8000/api/customers \
  -H "Authorization: Bearer $API_TOKEN"
```

### Get Specific Customer

```bash
curl -X GET http://localhost:8000/api/customers/1 \
  -H "Authorization: Bearer $API_TOKEN"
```

### Update Customer

```bash
curl -X PUT http://localhost:8000/api/customers/1 \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $API_TOKEN" \
  -d '{
    "name": "Updated Store Name",
    "url": "https://updated-store.com"
  }'
```

## Payment Method Configuration

### List Available Payment Methods

```bash
curl -X GET http://localhost:8000/api/payment-methods \
  -H "Authorization: Bearer $API_TOKEN"
```

**Response Example:**
```json
{
  "data": [
    {
      "id": 1,
      "name": "Credit Card",
      "slug": "credit_card",
      "transparent": true,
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
      "payment_handler": {
        "id": 4,
        "name": "PagStar",
        "slug": "pagstar"
      }
    }
  ]
}
```

### Associate Payment Methods to Customer

```bash
curl -X POST http://localhost:8000/api/customer-payment-methods \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $API_TOKEN" \
  -d '{
    "payment_method": [
      {"id": 1},
      {"id": 2}
    ]
  }'
```

### Setup Payment Handler Credentials

For PagStar (PIX payments):
```bash
curl -X POST http://localhost:8000/api/customers-credentials \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $API_TOKEN" \
  -d '{
    "payment_handler_id": 4,
    "client_id": "your_pagstar_client_id",
    "client_secret": "your_pagstar_client_secret",
    "pix_key": "your_pix_key@email.com"
  }'
```

For ONZ (Credit/Debit cards):
```bash
curl -X POST http://localhost:8000/api/customers-credentials \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $API_TOKEN" \
  -d '{
    "payment_handler_id": 1,
    "client_id": "your_onz_client_id",
    "client_secret": "your_onz_client_secret"
  }'
```

## Payment Processing

### PIX Payment

```bash
curl -X POST http://localhost:8000/api/payments \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $API_TOKEN" \
  -d '{
    "value": 150.75,
    "external_id": "order_2024_001",
    "idempotence": "550e8400-e29b-41d4-a716-446655440000",
    "payment_method_id": 2,
    "responsible_name": "Maria Silva",
    "responsible_document": "12345678901",
    "installments": 1,
    "expiration_date": "2024-12-31 23:59:59",
    "due_date": "2024-12-31 23:59:59"
  }'
```

**Response:**
```json
{
  "data": {
    "id": 123,
    "value": 150.75,
    "external_id": "order_2024_001",
    "idempotence": "550e8400-e29b-41d4-a716-446655440000",
    "payment_method_id": 2,
    "payment_handler_id": 4,
    "customer_id": 1,
    "payment_status_id": 3,
    "responsible_name": "Maria Silva",
    "responsible_document": "12345678901",
    "handler_id": "pagstar_payment_123456",
    "installments": 1,
    "payment_key": "00020126580014br.gov.bcb.pix0136123e4567-e12b-12d3-a456-42665544000052040000530398654041.505802BR5913Maria Silva6008SAOPAULO62070503***6304A1B2",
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

### Credit Card Payment

```bash
curl -X POST http://localhost:8000/api/payments \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $API_TOKEN" \
  -d '{
    "value": 299.99,
    "external_id": "order_2024_002",
    "idempotence": "550e8400-e29b-41d4-a716-446655440001",
    "payment_method_id": 1,
    "responsible_name": "João Santos",
    "responsible_document": "98765432100",
    "installments": 3,
    "payment_card": {
      "card_number": "4111111111111111",
      "holder_name": "JOAO SANTOS",
      "expiration_date": "12/2026",
      "security_code": "123",
      "brand": "visa"
    }
  }'
```

### Check Payment Status

```bash
curl -X GET http://localhost:8000/api/payments/123 \
  -H "Authorization: Bearer $API_TOKEN"
```

## Webhook Integration

### Setup Webhook Endpoint

Configure your payment provider to send webhooks to:
```
https://your-domain.com/api/payments/webhook?webhook_secret=your_webhook_secret
```

### Test Webhook Locally

For testing, you can use ngrok to expose your local server:

```bash
# Install ngrok
npm install -g ngrok

# Expose local server
ngrok http 8000

# Use the generated URL for webhook configuration
# Example: https://abc123.ngrok.io/api/payments/webhook?webhook_secret=your_webhook_secret
```

### Webhook Examples

#### PagStar Webhook
```json
{
  "id": "pagstar_payment_123456",
  "status": "PAID",
  "amount": 15075,
  "currency": "BRL",
  "external_id": "order_2024_001"
}
```

#### ONZ Webhook
```json
{
  "handler_slug": "onz",
  "txid": "onz_tx_789123",
  "status": "approved",
  "amount": 29999
}
```

### Process Webhook Manually (for testing)

```bash
curl -X POST "http://localhost:8000/api/payments/webhook?webhook_secret=your_webhook_secret" \
  -H "Content-Type: application/json" \
  -d '{
    "id": "pagstar_payment_123456",
    "status": "PAID",
    "amount": 15075,
    "currency": "BRL",
    "external_id": "order_2024_001"
  }'
```

## Error Handling

### Common Error Responses

#### Validation Error (422)
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": ["The email field is required."],
    "payment_method_id": ["Payment method not found."]
  }
}
```

#### Authentication Error (401)
```json
{
  "message": "Unauthenticated."
}
```

#### Not Found Error (404)
```json
{
  "message": "No query results for model [App\\Models\\Payment] 999"
}
```

### Error Handling in Code

#### JavaScript Example
```javascript
async function createPayment(paymentData) {
  try {
    const response = await fetch('/api/payments', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${token}`,
      },
      body: JSON.stringify(paymentData)
    });

    if (!response.ok) {
      const errorData = await response.json();
      
      if (response.status === 422) {
        // Handle validation errors
        console.log('Validation errors:', errorData.errors);
        displayValidationErrors(errorData.errors);
      } else if (response.status === 401) {
        // Handle authentication error
        redirectToLogin();
      } else {
        // Handle other errors
        console.error('Payment creation failed:', errorData.message);
      }
      return;
    }

    const paymentResult = await response.json();
    console.log('Payment created:', paymentResult.data);
    
    // Display payment key (PIX code) or success message
    if (paymentResult.data.payment_key) {
      displayPixCode(paymentResult.data.payment_key);
    }
    
  } catch (error) {
    console.error('Network error:', error);
  }
}
```

#### PHP Example
```php
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;

class PaymentService
{
    private $client;
    private $token;

    public function __construct($baseUrl, $token)
    {
        $this->client = new Client(['base_uri' => $baseUrl]);
        $this->token = $token;
    }

    public function createPayment(array $paymentData)
    {
        try {
            $response = $this->client->post('/api/payments', [
                'headers' => [
                    'Authorization' => "Bearer {$this->token}",
                    'Content-Type' => 'application/json',
                ],
                'json' => $paymentData
            ]);

            return json_decode($response->getBody()->getContents(), true);

        } catch (ClientException $e) {
            $statusCode = $e->getResponse()->getStatusCode();
            $errorBody = json_decode($e->getResponse()->getBody()->getContents(), true);

            if ($statusCode === 422) {
                // Handle validation errors
                throw new ValidationException($errorBody['errors']);
            } elseif ($statusCode === 401) {
                // Handle authentication error
                throw new AuthenticationException('Invalid token');
            } else {
                // Handle other errors
                throw new PaymentException($errorBody['message']);
            }
        }
    }
}
```

## Testing

### Unit Testing

Run the test suite:
```bash
# Run all tests
php artisan test

# Run specific test class
php artisan test tests/Unit/PagStarPaymentHandlerServiceTest.php

# Run with coverage
php artisan test --coverage
```

### API Testing with Postman/Insomnia

Import the provided collection:
```bash
# The repository includes an insomnia-collection.json file
# Import it into Insomnia or convert it for Postman
```

### Manual Testing Checklist

1. **Authentication Flow**
   - [ ] User registration
   - [ ] User login
   - [ ] Token validation
   - [ ] User logout

2. **Customer Management**
   - [ ] Create customer
   - [ ] List customers
   - [ ] Update customer
   - [ ] Delete customer

3. **Payment Methods**
   - [ ] List payment methods
   - [ ] Associate methods to customer
   - [ ] Validate method combinations

4. **Payment Processing**
   - [ ] PIX payment creation
   - [ ] Credit card payment creation
   - [ ] Payment status retrieval
   - [ ] Idempotency validation

5. **Webhooks**
   - [ ] Webhook reception
   - [ ] Status updates
   - [ ] Error handling

## Production Deployment

### Environment Setup

1. **Server Requirements**
   - PHP 8.1+
   - MySQL 8.0+
   - Redis (for queues and caching)
   - Nginx/Apache

2. **Environment Variables**
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-production-domain.com

DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_PORT=3306
DB_DATABASE=payment_gateway_prod
DB_USERNAME=prod_user
DB_PASSWORD=secure_password

REDIS_HOST=your-redis-host
REDIS_PASSWORD=redis_password
REDIS_PORT=6379

QUEUE_CONNECTION=redis
CACHE_DRIVER=redis
SESSION_DRIVER=redis

# Payment Handler Credentials (Production)
PAGSTAR_API_URL=https://api.pagstar.com/v1/
PAGSTAR_TOKEN_LIVE=300

# Webhook Security
WEBHOOK_SECRET=very_secure_webhook_secret_production
```

3. **Deployment Steps**
```bash
# Clone repository
git clone <repository-url> /var/www/payment-gateway
cd /var/www/payment-gateway

# Install dependencies
composer install --optimize-autoloader --no-dev

# Set permissions
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache

# Run migrations
php artisan migrate --force

# Seed production data
php artisan db:seed --class=ProductionSeeder

# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Start queue workers
sudo systemctl start payment-gateway-worker
sudo systemctl enable payment-gateway-worker
```

4. **Queue Worker Configuration**

Create systemd service `/etc/systemd/system/payment-gateway-worker.service`:
```ini
[Unit]
Description=Payment Gateway Queue Worker
After=network.target

[Service]
Type=simple
User=www-data
WorkingDirectory=/var/www/payment-gateway
ExecStart=/usr/bin/php /var/www/payment-gateway/artisan queue:work redis --sleep=3 --tries=3 --max-time=3600
Restart=always
RestartSec=30

[Install]
WantedBy=multi-user.target
```

5. **Nginx Configuration**
```nginx
server {
    listen 80;
    listen 443 ssl;
    server_name your-domain.com;
    root /var/www/payment-gateway/public;

    ssl_certificate /path/to/ssl/cert.pem;
    ssl_certificate_key /path/to/ssl/private.key;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### Monitoring and Logging

1. **Application Logs**
```bash
# Monitor Laravel logs
tail -f storage/logs/laravel.log

# Monitor queue logs
tail -f storage/logs/queue.log
```

2. **Performance Monitoring**
   - Use Laravel Telescope for development
   - Implement APM tools (New Relic, Datadog)
   - Monitor database performance
   - Track API response times

3. **Health Checks**
```bash
# Create health check endpoint
curl https://your-domain.com/api/health

# Monitor queue status
php artisan queue:monitor redis:default --max=100
```

## Troubleshooting

### Common Issues

#### 1. Authentication Problems

**Issue**: "Unauthenticated" error
**Solution**:
```bash
# Check token format
curl -H "Authorization: Bearer YOUR_TOKEN" http://localhost:8000/api/customers

# Verify token in database
php artisan tinker
>>> \Laravel\Sanctum\PersonalAccessToken::find(1)
```

#### 2. Payment Creation Fails

**Issue**: Validation errors or handler failures
**Solution**:
```bash
# Check logs
tail -f storage/logs/laravel.log

# Verify credentials
php artisan tinker
>>> App\Models\CustomerCredentials::where('customer_id', 1)->get()

# Test handler connection
php artisan test tests/Unit/PagStarPaymentHandlerServiceTest.php
```

#### 3. Webhooks Not Working

**Issue**: Webhooks not being received or processed
**Solution**:
```bash
# Check webhook URL accessibility
curl -X POST "https://your-domain.com/api/payments/webhook?webhook_secret=test" \
  -H "Content-Type: application/json" \
  -d '{"test": "data"}'

# Verify queue is running
php artisan queue:work --once

# Check webhook logs
grep "Webhook" storage/logs/laravel.log
```

#### 4. Database Connection Issues

**Issue**: Database connection errors
**Solution**:
```bash
# Test database connection
php artisan tinker
>>> DB::connection()->getPdo()

# Check database configuration
php artisan config:show database

# Verify migrations
php artisan migrate:status
```

#### 5. Queue Jobs Not Processing

**Issue**: Jobs stuck in queue
**Solution**:
```bash
# Check failed jobs
php artisan queue:failed

# Retry failed jobs
php artisan queue:retry all

# Clear queue
php artisan queue:clear

# Restart queue worker
sudo systemctl restart payment-gateway-worker
```

### Debug Mode

Enable debug mode for troubleshooting:
```env
APP_DEBUG=true
LOG_LEVEL=debug
```

### Performance Issues

1. **Slow API Responses**
```bash
# Enable query logging
DB_LOG_QUERIES=true

# Check slow queries
tail -f storage/logs/laravel.log | grep "Slow query"

# Optimize database
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
```

2. **Memory Issues**
```bash
# Check memory usage
php artisan tinker
>>> memory_get_usage(true)

# Increase memory limit
ini_set('memory_limit', '512M')
```

### Getting Help

1. **Check Documentation**
   - API Documentation: `API_DOCUMENTATION.md`
   - Component Documentation: `COMPONENTS_DOCUMENTATION.md`
   - Implementation Summary: `IMPLEMENTATION_SUMMARY.md`

2. **Log Analysis**
```bash
# Search for specific errors
grep -r "PaymentHandlerServiceException" storage/logs/

# Monitor real-time logs
tail -f storage/logs/laravel.log | grep ERROR
```

3. **Database Inspection**
```bash
php artisan tinker
>>> App\Models\Payment::with(['paymentStatus', 'paymentMethod'])->latest()->take(5)->get()
```

---

*This usage guide provides comprehensive instructions for implementing and using the Payment Gateway API. Follow the steps sequentially for the best results, and refer to the troubleshooting section when encountering issues.*