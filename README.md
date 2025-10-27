# Payment Gateway Microservice

A comprehensive payment processing microservice built with Laravel, designed to create, manage, integrate, and provide payment methods for all applications within an organization.

## 🚀 Features

- **Multi-Provider Support**: ONZ, PicPay (Wallet & PIX), PagStar
- **Payment Methods**: Credit Card, Debit Card, PIX, Bank Invoice/Boleto
- **Secure Authentication**: Laravel Sanctum with Bearer tokens
- **Webhook Integration**: Real-time payment status updates
- **Asynchronous Processing**: Queue-based payment processing
- **Comprehensive API**: RESTful endpoints with full CRUD operations
- **Idempotency**: Prevent duplicate payments
- **Rate Limiting**: Built-in protection against abuse
- **Extensive Documentation**: Complete API and component documentation

## 📚 Documentation

This project includes comprehensive documentation:

- **[API Documentation](API_DOCUMENTATION.md)** - Complete API reference with examples
- **[Components Documentation](COMPONENTS_DOCUMENTATION.md)** - Internal architecture and components
- **[Usage Guide](USAGE_GUIDE.md)** - Step-by-step integration guide
- **[Implementation Summary](IMPLEMENTATION_SUMMARY.md)** - PagStar integration details
- **[PagStar Integration](PAGSTAR_INTEGRATION.md)** - Specific PagStar setup guide

## 🛠️ Quick Start

### Prerequisites

- PHP 8.1+
- MySQL 8.0+
- Composer
- Redis (optional, for queues)

### Installation

1. **Clone and setup**
```bash
git clone <repository-url>
cd payment-gateway
composer install
cp .env.example .env
php artisan key:generate
```

2. **Configure database**
```bash
# Update .env with your database credentials
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=payment_gateway
DB_USERNAME=root
DB_PASSWORD=
```

3. **Run migrations and seeders**
```bash
php artisan migrate
php artisan db:seed
php artisan db:seed --class=PagStarSeeder
```

4. **Start the application**
```bash
php artisan serve
```

### First API Call

1. **Register a user**
```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

2. **Create a payment**
```bash
curl -X POST http://localhost:8000/api/payments \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{
    "value": 100.00,
    "external_id": "order_123",
    "idempotence": "550e8400-e29b-41d4-a716-446655440000",
    "payment_method_id": 2,
    "responsible_name": "John Doe",
    "responsible_document": "12345678901",
    "installments": 1,
    "expiration_date": "2024-12-31 23:59:59",
    "due_date": "2024-12-31 23:59:59"
  }'
```

## 🏗️ Architecture

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   Controllers   │───▶│    Services     │───▶│  Repositories   │
└─────────────────┘    └─────────────────┘    └─────────────────┘
         │                       │                       │
         ▼                       ▼                       ▼
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   Requests/     │    │      DTOs       │    │     Models      │
│  Validation     │    │                 │    │                 │
└─────────────────┘    └─────────────────┘    └─────────────────┘
         │                       │
         ▼                       ▼
┌─────────────────┐    ┌─────────────────┐
│ Payment Handlers│    │   Jobs/Queues   │
│  (ONZ, PicPay,  │    │                 │
│   PagStar)      │    │                 │
└─────────────────┘    └─────────────────┘
```

## 🔌 API Endpoints

### Authentication
- `POST /api/register` - Register new user
- `POST /api/login` - User login
- `POST /api/logout` - User logout

### Customers
- `GET /api/customers` - List customers
- `POST /api/customers` - Create customer
- `GET /api/customers/{id}` - Get customer
- `PUT /api/customers/{id}` - Update customer
- `DELETE /api/customers/{id}` - Delete customer

### Payments
- `POST /api/payments` - Create payment
- `GET /api/payments/{id}` - Get payment details

### Payment Methods
- `GET /api/payment-methods` - List available payment methods
- `GET /api/customer-payment-methods` - List customer's payment methods
- `POST /api/customer-payment-methods` - Associate payment methods

### Credentials
- `GET /api/customers-credentials` - List credentials
- `POST /api/customers-credentials` - Create credentials
- `PUT /api/customers-credentials` - Update credentials

### Webhooks
- `POST /api/payments/webhook` - Receive payment webhooks

## 💳 Supported Payment Methods

### PIX (Brazilian Instant Payment)
```json
{
  "value": 100.00,
  "payment_method_id": 2,
  "expiration_date": "2024-12-31 23:59:59",
  "due_date": "2024-12-31 23:59:59"
}
```

### Credit/Debit Card
```json
{
  "value": 100.00,
  "payment_method_id": 1,
  "installments": 3,
  "payment_card": {
    "card_number": "4111111111111111",
    "holder_name": "JOHN DOE",
    "expiration_date": "12/2025",
    "security_code": "123",
    "brand": "visa"
  }
}
```

## 🔧 Configuration

### Environment Variables
```env
# Payment Handlers
PAGSTAR_API_URL=https://api.pagstar.com/v1/
PAGSTAR_TOKEN_LIVE=300

ONZ_API_URL=https://api.onz.com/
ONZ_CLIENT_ID=your_client_id
ONZ_CLIENT_SECRET=your_client_secret

PICPAY_API_URL=https://api.picpay.com/
PICPAY_TOKEN=your_token

# Webhooks
WEBHOOK_SECRET=your_secure_secret
```

### Payment Handler Setup

1. **PagStar (PIX)**
```bash
php artisan db:seed --class=PagStarSeeder
```

2. **Configure credentials via API**
```bash
curl -X POST /api/customers-credentials \
  -d '{"payment_handler_id": 4, "client_id": "...", "client_secret": "..."}'
```

## 🧪 Testing

### Run Tests
```bash
# All tests
php artisan test

# Specific handler
php artisan test tests/Unit/PagStarPaymentHandlerServiceTest.php

# With coverage
php artisan test --coverage
```

### API Collection
Import the included `insomnia-collection.json` into Insomnia or Postman for complete API testing.

## 🚀 Production Deployment

### Server Requirements
- PHP 8.1+ with extensions: PDO, MySQL, Redis
- MySQL 8.0+
- Redis (for queues and caching)
- Nginx/Apache with SSL

### Deployment Steps
```bash
# Install dependencies
composer install --optimize-autoloader --no-dev

# Configure environment
cp .env.production .env

# Run migrations
php artisan migrate --force

# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Start queue workers
php artisan queue:work redis --daemon
```

### Queue Worker Service
```ini
[Unit]
Description=Payment Gateway Queue Worker

[Service]
ExecStart=/usr/bin/php /var/www/payment-gateway/artisan queue:work redis
Restart=always
User=www-data

[Install]
WantedBy=multi-user.target
```

## 🔒 Security Features

- **Authentication**: Laravel Sanctum with Bearer tokens
- **Rate Limiting**: Configurable per endpoint
- **Input Validation**: Comprehensive request validation
- **HTTPS**: SSL/TLS encryption required
- **Webhook Validation**: Secret-based webhook verification
- **IP Whitelisting**: Optional IP-based access control
- **Idempotency**: Prevent duplicate transactions

## 📊 Monitoring

### Logs
```bash
# Application logs
tail -f storage/logs/laravel.log

# Payment-specific logs
grep "Payment" storage/logs/laravel.log

# Webhook logs
grep "Webhook" storage/logs/laravel.log
```

### Health Checks
- Database connectivity
- Queue worker status
- Payment handler availability
- Redis connection

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests for new functionality
5. Ensure all tests pass
6. Submit a pull request

## 📄 License

This project is licensed under the MIT License.

## 🆘 Support

For support and questions:

1. **Documentation**: Check the comprehensive docs in this repository
2. **Logs**: Review application logs for detailed error information
3. **Tests**: Run the test suite to verify functionality
4. **Issues**: Create GitHub issues for bugs or feature requests

## 🔄 API Versioning

Current API version: `v1`
Base URL: `/api/v1` (future versions will use `/api/v2`, etc.)

## 📈 Performance

- **Caching**: Redis-based caching for configuration and tokens
- **Queues**: Asynchronous processing for webhooks and notifications
- **Database**: Optimized queries with proper indexing
- **Rate Limiting**: Prevents API abuse

---

**Built with ❤️ using Laravel Framework**
