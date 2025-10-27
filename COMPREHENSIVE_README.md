# Payment Processing API - Comprehensive Documentation

## Overview

This Laravel-based payment processing API provides a robust, scalable solution for handling various payment methods and payment handlers. The system supports multiple payment processors including ONZ, PicPay, and PagStar, with comprehensive webhook integration and customer management capabilities.

## 📚 Documentation Structure

This repository contains comprehensive documentation organized as follows:

### 1. [API Documentation](./API_DOCUMENTATION.md)
Complete reference for all API endpoints, including:
- Authentication endpoints
- Customer management
- Payment processing
- Payment methods
- Webhook integration
- Data models and schemas
- Error handling
- Rate limiting

### 2. [Integration Guide](./INTEGRATION_GUIDE.md)
Step-by-step integration instructions including:
- Getting started setup
- Authentication flows
- Payment processing examples
- Webhook implementation
- Error handling strategies
- Testing approaches
- Production deployment

### 3. [Implementation Summary](./IMPLEMENTATION_SUMMARY.md)
Technical implementation details and architecture overview.

## 🚀 Quick Start

### Prerequisites
- PHP 8.1+
- Laravel 10+
- MySQL/PostgreSQL
- Composer
- Node.js (for frontend integration)

### Installation

1. **Clone the repository**
```bash
git clone <repository-url>
cd payment-processing-api
```

2. **Install dependencies**
```bash
composer install
npm install
```

3. **Environment setup**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Database setup**
```bash
php artisan migrate
php artisan db:seed
```

5. **Start the server**
```bash
php artisan serve
```

## 🔧 API Features

### Core Functionality
- **Multi-payment handler support** (ONZ, PicPay, PagStar)
- **Multiple payment methods** (Credit Card, PIX, Invoice)
- **Customer management** with soft deletes
- **Payment processing** with idempotence
- **Webhook integration** for real-time updates
- **Credential management** for payment handlers
- **Rate limiting** and security features

### Payment Methods Supported
- **Credit Card** - Visa, Mastercard, American Express
- **Debit Card** - Visa, Mastercard, American Express  
- **PIX** - Brazilian instant payment system
- **Invoice** - Boleto-style payments

### Payment Handlers
- **ONZ** - Primary payment processor
- **PicPay** - Wallet and PIX processing
- **PagStar** - Alternative payment processor

## 📋 API Endpoints Summary

### Authentication
- `POST /api/login` - User authentication
- `POST /api/register` - User registration
- `POST /api/logout` - User logout

### Customer Management
- `GET /api/customers` - List customers
- `POST /api/customers` - Create customer
- `GET /api/customers/{id}` - Get customer
- `PUT /api/customers/{id}` - Update customer
- `DELETE /api/customers/{id}` - Delete customer

### Payment Processing
- `POST /api/payments` - Create payment
- `GET /api/payments/{id}` - Get payment status

### Payment Methods
- `GET /api/payment-methods` - List available payment methods
- `GET /api/customer-payment-methods` - List customer payment methods
- `POST /api/customer-payment-methods` - Add payment method to customer

### Credentials Management
- `GET /api/customers-credentials` - List customer credentials
- `POST /api/customers-credentials` - Create credentials
- `PUT /api/customers-credentials` - Update credentials

### Webhooks
- `POST /api/payments/webhook` - Payment status updates
- `POST /api/payments/webhook/pix` - PIX-specific webhooks

## 🔐 Authentication

The API uses Laravel Sanctum for token-based authentication:

```bash
# Login to get token
curl -X POST https://your-domain.com/api/login \
  -H "Content-Type: application/json" \
  -d '{"email": "user@example.com", "password": "password"}'

# Use token in subsequent requests
curl -X GET https://your-domain.com/api/customers \
  -H "Authorization: Bearer your-token-here"
```

## 💳 Payment Processing Flow

### 1. Basic Payment Flow
```mermaid
graph TD
    A[Client] --> B[Authenticate]
    B --> C[Create Customer]
    C --> D[Get Payment Methods]
    D --> E[Create Payment]
    E --> F[Process Payment]
    F --> G[Receive Webhook]
    G --> H[Update Status]
```

### 2. Credit Card Payment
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

### 3. PIX Payment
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

## 🔗 Webhook Integration

### Webhook Endpoints
- **General**: `POST /api/payments/webhook`
- **PIX Specific**: `POST /api/payments/webhook/pix`

### Supported Handlers
- **ONZ**: Uses `txid` field
- **PicPay Wallet**: Uses `referenceId` field  
- **PicPay PIX**: Uses `id` field
- **PagStar**: Uses `id` field

### Webhook Processing
Webhooks are processed asynchronously with a 30-second delay to ensure reliable processing and avoid race conditions.

## 🛡️ Security Features

### Authentication & Authorization
- Laravel Sanctum token-based authentication
- Rate limiting on authentication endpoints
- IP whitelist support for bypassing rate limits

### Data Protection
- Input validation on all endpoints
- SQL injection protection via Eloquent ORM
- XSS protection through Laravel's built-in features
- CSRF protection for web routes

### Payment Security
- Idempotence keys prevent duplicate payments
- Secure credential storage
- Webhook signature validation support

## 📊 Monitoring & Logging

### Built-in Logging
- Payment processing logs
- Webhook reception logs
- Error tracking and reporting
- API request/response logging

### Metrics Available
- Payment success rates
- Processing times
- Error frequencies
- Webhook delivery status

## 🧪 Testing

### Test Structure
```
tests/
├── Feature/          # Integration tests
├── Unit/            # Unit tests
├── CRUDTest.php     # CRUD operation tests
└── TestCase.php     # Base test class
```

### Running Tests
```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Feature

# Run with coverage
php artisan test --coverage
```

## 🚀 Deployment

### Production Checklist
- [ ] Environment variables configured
- [ ] Database migrations run
- [ ] SSL certificates installed
- [ ] Webhook URLs configured
- [ ] Payment handler credentials set
- [ ] Monitoring configured
- [ ] Backup strategy implemented

### Docker Support
```bash
# Build and run with Docker
docker-compose up -d

# Run migrations
docker-compose exec app php artisan migrate

# Run seeds
docker-compose exec app php artisan db:seed
```

## 📈 Performance Considerations

### Optimization Features
- Database query optimization
- Eager loading for relationships
- Queue-based payment processing
- Caching for frequently accessed data

### Scalability
- Horizontal scaling support
- Database connection pooling
- Load balancer ready
- Microservice architecture compatible

## 🔧 Configuration

### Environment Variables
```env
# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=payment_api
DB_USERNAME=root
DB_PASSWORD=

# Payment Handlers
ONZ_CLIENT_ID=your_onz_client_id
ONZ_CLIENT_SECRET=your_onz_secret
PICPAY_CLIENT_ID=your_picpay_client_id
PICPAY_CLIENT_SECRET=your_picpay_secret

# Webhooks
WEBHOOK_SECRET=your_webhook_secret
```

### Payment Handler Configuration
Each payment handler can be configured through the admin interface or directly in the database:

```php
// Example: Configure ONZ handler
PaymentHandler::create([
    'name' => 'ONZ',
    'slug' => 'onz',
    'webhook_secret' => 'your_secret',
    'webhook_auto_config' => true
]);
```

## 📞 Support

### Getting Help
1. Check the [API Documentation](./API_DOCUMENTATION.md) for endpoint details
2. Review the [Integration Guide](./INTEGRATION_GUIDE.md) for implementation help
3. Check the [Implementation Summary](./IMPLEMENTATION_SUMMARY.md) for technical details
4. Review existing issues in the repository

### Common Issues
- **Authentication errors**: Verify token validity and format
- **Payment failures**: Check payment method configuration and credentials
- **Webhook issues**: Verify webhook URL accessibility and signature validation
- **Rate limiting**: Implement proper retry logic with exponential backoff

## 🤝 Contributing

### Development Setup
1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests for new functionality
5. Ensure all tests pass
6. Submit a pull request

### Code Standards
- Follow PSR-12 coding standards
- Write comprehensive tests
- Document new features
- Update API documentation

## 📄 License

This project is licensed under the MIT License - see the LICENSE file for details.

## 🔄 Changelog

### Version 1.0.0
- Initial release
- Multi-payment handler support
- Webhook integration
- Customer management
- Payment processing
- Comprehensive documentation

---

For detailed implementation information, please refer to the individual documentation files:
- [API Documentation](./API_DOCUMENTATION.md) - Complete API reference
- [Integration Guide](./INTEGRATION_GUIDE.md) - Implementation instructions
- [Implementation Summary](./IMPLEMENTATION_SUMMARY.md) - Technical details