# Payment Gateway Components Documentation

## Table of Contents
1. [Architecture Overview](#architecture-overview)
2. [Service Layer](#service-layer)
3. [Repository Layer](#repository-layer)
4. [Data Transfer Objects (DTOs)](#data-transfer-objects-dtos)
5. [Models and Relationships](#models-and-relationships)
6. [Payment Handlers](#payment-handlers)
7. [Jobs and Queues](#jobs-and-queues)
8. [Observers](#observers)
9. [Middleware](#middleware)
10. [Exception Handling](#exception-handling)

## Architecture Overview

The Payment Gateway follows a layered architecture pattern with clear separation of concerns:

```
Controllers → Services → Repositories → Models
     ↓
   DTOs ← Requests
     ↓
Payment Handlers → External APIs
```

### Key Architectural Principles
- **Service Layer**: Business logic and orchestration
- **Repository Pattern**: Data access abstraction
- **DTO Pattern**: Data transfer and validation
- **Handler Pattern**: External service integration
- **Observer Pattern**: Model event handling
- **Job Queues**: Asynchronous processing

## Service Layer

### Payment Service Interface
```php
interface PaymentServiceInterface
{
    public function store(Create $createPaymentDto, stdClass $paymentMethod, stdClass $requestAllFields): stdClass;
    public function getDataInHandlerService(string $paymentHandlerId, ?array $requestContent = null): stdClass;
    public function findOrFail(int $id): stdClass;
}
```

**Implementation**: `App\Services\Payment\PaymentService`

**Responsibilities**:
- Payment creation and processing
- Integration with payment handlers
- Payment status management
- Data validation and transformation

**Key Methods**:
- `store()`: Creates new payments and delegates to appropriate handlers
- `getDataInHandlerService()`: Retrieves payment data from external handlers
- `findOrFail()`: Retrieves payment by ID with error handling

### Customer Service Interface
```php
interface CustomerServiceInterface
{
    public function getAll(): array;
    public function store(Create $createCustomerDto): stdClass;
    public function findOrFail(int $id): stdClass;
    public function update(int $id, array $data): stdClass;
    public function delete(int $id): void;
    public function getByUserId(int $userId): ?stdClass;
}
```

**Implementation**: `App\Services\Customer\CustomerService`

**Responsibilities**:
- Customer management
- User-customer relationship handling
- Customer data validation

### Payment Method Service Interface
```php
interface PaymentMethodServiceInterface
{
    public function getAll(): array;
    public function getById(int $id): ?stdClass;
    public function allPaymentMethodTransparent(array $ids): bool;
    public function allPaymentMethodDiffType(array $ids): bool;
    public function checkIdsExists(array $ids): bool;
}
```

**Implementation**: `App\Services\PaymentMethod\PaymentMethodService`

**Responsibilities**:
- Payment method management
- Validation of payment method combinations
- Transparency and type checking

### Customer Credentials Service Interface
```php
interface CustomerCredentialsServiceInterface
{
    public function getByCustomer(Index $indexDto): array;
    public function store(Create $createDto): stdClass;
    public function update(Update $updateDto): stdClass;
}
```

**Implementation**: `App\Services\CustomerCredentials\CustomerCredentialsService`

**Responsibilities**:
- Payment handler credentials management
- Secure credential storage and retrieval
- Customer-specific configuration

## Repository Layer

### Repository Interfaces

All repositories follow a consistent interface pattern:

```php
interface RepositoryInterface
{
    public function getAll(): array;
    public function findById(int $id): ?stdClass;
    public function store(array $data): stdClass;
    public function update(int $id, array $data): stdClass;
    public function delete(int $id): void;
}
```

### Key Repositories

#### Payment Repository
- **Interface**: `PaymentRepositoryInterface`
- **Implementation**: `PaymentRepository`
- **Special Methods**:
  - `findByIdempotence(string $idempotence)`
  - `findByHandlerId(string $handlerId)`
  - `updateByHandlerId(string $handlerId, array $data)`

#### Customer Repository
- **Interface**: `CustomerRepositoryInterface`
- **Implementation**: `CustomerRepository`
- **Special Methods**:
  - `findByUserId(int $userId)`

#### Payment Status Repository
- **Interface**: `PaymentStatusRepositoryInterface`
- **Implementation**: `PaymentStatusRepository`
- **Constants**:
  ```php
  const GENERATED = 1;
  const NOT_FINISHED = 2;
  const AUTHORIZED = 3;
  const CONFIRMED = 4;
  const DENIED = 5;
  const ABORTED = 6;
  const REFUNDED = 7;
  const CHARGEDBACK = 8;
  ```

## Data Transfer Objects (DTOs)

### Payment DTOs

#### Payment Create DTO
```php
class Create
{
    public function __construct(
        public float $value,
        public string $externalId,
        public string $idempotence,
        public int $paymentMethodId,
        public int $paymentHandlerId,
        public int $customerId,
        public int $paymentStatusId,
        public string $responsibleName,
        public string $responsibleDocument,
        public int $installments,
        public string|null $instructions,
        public string|null $expirationDate,
        public string|null $dueDate,
    ) {}

    public static function makeFromArray(array $data): self;
}
```

#### Payment Card DTO
```php
class PaymentCard
{
    private string $cardNumber;
    private string $holderName;
    private string $expirationDate;
    private string $securityCode;
    private string $brand;

    public static function makeFromArray(array $data): self;
    
    // Getter methods
    public function getCardNumber(): string;
    public function getHolderName(): string;
    public function getExpirationDate(): string;
    public function getSecurityCode(): string;
    public function getBrand(): string;
}
```

### Customer DTOs

#### Customer Create DTO
```php
class Create
{
    public function __construct(
        public string $name,
        public string $url,
        public string $email,
        public string $password,
    ) {}

    public static function makeFromRequest(StoreCustomerRequest $request): self;
}
```

### Customer Credentials DTOs

#### Customer Credentials Create DTO
```php
class Create
{
    public function __construct(
        public int $customerId,
        public int $paymentHandlerId,
        public string $clientId,
        public string $clientSecret,
        public ?string $pixKey = null,
        public ?string $certificate = null,
        public ?string $certificateKey = null,
    ) {}

    public static function makeFromRequest(StoreCustomerCredentialsRequest $request): self;
}
```

## Models and Relationships

### Customer Model
```php
class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'id', 'name', 'url', 'user_id'
    ];

    // Relationships
    public function user(): BelongsTo;
    public function payments(): HasMany;
    public function customerCredentials(): HasMany;
    public function customerPaymentMethods(): HasMany;
}
```

### Payment Model
```php
class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'value', 'external_id', 'idempotence', 'payment_method_id',
        'payment_handler_id', 'customer_id', 'payment_status_id',
        'responsible_name', 'responsible_document', 'handler_id',
        'installments', 'payment_key', 'expiration_date', 'due_date'
    ];

    // Relationships
    public function paymentMethod(): BelongsTo;
    public function paymentHandler(): BelongsTo;
    public function customer(): BelongsTo;
    public function paymentStatus(): BelongsTo;
}
```

### Payment Method Model
```php
class PaymentMethod extends Model
{
    use HasFactory;

    protected $fillable = [
        'id', 'name', 'slug', 'transparent', 'payment_handler_id'
    ];

    // Relationships
    public function paymentHandler(): BelongsTo;
    public function customerPaymentMethod(): HasMany;
    public function payments(): HasMany;
}
```

### Payment Handler Model
```php
class PaymentHandler extends Model
{
    use HasFactory;

    protected $fillable = [
        'id', 'name', 'slug', 'webhook_secret', 'webhook_auto_config'
    ];

    // Relationships
    public function paymentMethods(): HasMany;
    public function payments(): HasMany;
    public function customerCredentials(): HasMany;
}
```

## Payment Handlers

### Payment Handler Interface
```php
interface PaymentHandlerServiceInterface
{
    // Constants for handler identification
    public const PAYMENT_HANDLER_ONZ = 'onz';
    public const PAYMENT_HANDLER_EFI = 'efi';
    public const PAYMENT_HANDLER_PICPAY_WALLET = 'picpay_wallet';
    public const PAYMENT_HANDLER_PICPAY_PIX = 'picpay_pix';
    public const PAYMENT_HANDLER_PAGSTAR = 'pagstar';

    // Core methods
    public function sendToHandler(stdClass $createdPayment, stdClass $paymentMethod): PaymentHandlerServiceInterface;
    public function sentSuccessfully(): bool;
    public function getHandlerResponse(): array;
    public function handlerStatusToInternalStatus(): int;
    public function getHandlerId(): string;
    public function getFailedMessage(): string;
    public function getDataInHandler(stdClass $createdPayment, ?array $requestContent = null);
    public function getPaymentKey(): string|null;
    public function autoConfigureWebHook(stdClass $customerCredentials): void;
    public function shouldIncludeAdditionalFields(): bool;
    public function includeAdditionalFields(stdClass $response): stdClass;
}
```

### PagStar Payment Handler

**Class**: `App\Services\PaymentHandler\PagStar\PagStarPaymentHandlerService`

**Features**:
- OAuth2 authentication with token caching
- PIX payment support
- QR Code generation
- Automatic webhook configuration
- Comprehensive error handling
- Status mapping between PagStar and internal statuses

**Key Methods**:
```php
public function sendToHandler(stdClass $createdPayment, stdClass $paymentMethod): PaymentHandlerServiceInterface;
public function authenticate(): string; // OAuth2 token retrieval
public function createPixPayment(): array; // PIX payment creation
public function getPaymentStatus(string $paymentId): array; // Status checking
public function cancelPayment(string $paymentId): array; // Payment cancellation
```

**Status Mapping**:
```php
private array $statusMapping = [
    'PENDING' => PaymentStatusRepositoryInterface::AUTHORIZED,
    'PAID' => PaymentStatusRepositoryInterface::CONFIRMED,
    'CANCELED' => PaymentStatusRepositoryInterface::ABORTED,
    'DENIED' => PaymentStatusRepositoryInterface::DENIED,
    'ERROR' => PaymentStatusRepositoryInterface::NOT_FINISHED,
    'FAILED' => PaymentStatusRepositoryInterface::NOT_FINISHED,
    'EXPIRED' => PaymentStatusRepositoryInterface::ABORTED,
    'REFUNDED' => PaymentStatusRepositoryInterface::REFUNDED,
    'CHARGEBACK' => PaymentStatusRepositoryInterface::CHARGEDBACK,
];
```

### ONZ Payment Handler

**Class**: `App\Services\PaymentHandler\ONZ\OnzPaymentHandlerService`

**Features**:
- Credit/Debit card processing
- Token-based authentication
- Installment support
- Card validation

### PicPay Payment Handlers

#### PicPay Wallet Handler
**Class**: `App\Services\PaymentHandler\Picpay\PicpayWalletPaymentHandlerService`

#### PicPay PIX Handler
**Class**: `App\Services\PaymentHandler\Picpay\PicpayPixPaymentHandlerService`

## Jobs and Queues

### ProcessPayment Job
**Class**: `App\Jobs\ProcessPayment`

**Purpose**: Asynchronous payment processing for non-immediate payment methods

**Usage**:
```php
ProcessPayment::dispatch($createPaymentDto, $paymentMethod, $requestData)
    ->delay(now()->addSecond(30));
```

### UpdatePaymentByHandlerId Job
**Class**: `App\Jobs\UpdatePaymentByHandlerId`

**Purpose**: Process webhook updates asynchronously

**Usage**:
```php
UpdatePaymentByHandlerId::dispatch($paymentHandlerId, $webhookData)
    ->delay(now()->addSecond(30));
```

### PaymentProcessedNotification Job
**Class**: `App\Jobs\PaymentProcessedNotification`

**Purpose**: Send notifications after payment processing

## Observers

### CustomerCredentialsObserver
**Class**: `App\Observers\CustomerCredentialsObserver`

**Purpose**: Handle customer credentials lifecycle events

**Events**:
- `created`: Auto-configure webhooks for new credentials
- `updated`: Update webhook configurations
- `deleted`: Clean up external configurations

## Middleware

### Authentication Middleware
- **Sanctum Authentication**: `auth:sanctum`
- **API Token Validation**: Validates Bearer tokens

### Rate Limiting
- **Login Attempts**: 5 attempts per IP
- **IP Whitelisting**: Bypass rate limiting for whitelisted IPs

### CORS Middleware
- **Cross-Origin Requests**: Configured for API access

## Exception Handling

### Custom Exceptions

#### Payment Handler Exceptions
```php
class PaymentHandlerServiceException extends Exception;
class PaymentHandlerServiceNotFound extends Exception;
class HandlerServiceAuthenticationFailed extends Exception;
class PaymentStatusNotMappedInHandlerService extends Exception;
```

#### Customer Exceptions
```php
class CustomerCredentialsNotFound extends Exception;
class CustomerCredentialsIncompleteHandler extends Exception;
class CustomerWebhookException extends Exception;
```

#### Payment Exceptions
```php
class PaymentServiceException extends Exception;
class PaymentIdempotenceException extends Exception;
```

### Exception Handler
**Class**: `App\Exceptions\Handler`

**Features**:
- Structured error responses
- Logging integration
- HTTP status code mapping
- Validation error formatting

### Error Response Format
```json
{
  "success": false,
  "message": "Error description",
  "errors": {
    "field_name": ["Validation error message"]
  },
  "code": "ERROR_CODE"
}
```

## Configuration

### Payment Handler Configuration
**File**: `config/payment_handler.php`

```php
return [
    'pagstar' => [
        'api_url' => env('PAGSTAR_API_URL', 'https://api.pagstar.com/v1/'),
        'token_live' => env('PAGSTAR_TOKEN_LIVE', 300),
    ],
    'onz' => [
        'api_url' => env('ONZ_API_URL'),
        'client_id' => env('ONZ_CLIENT_ID'),
        'client_secret' => env('ONZ_CLIENT_SECRET'),
    ],
    'picpay' => [
        'api_url' => env('PICPAY_API_URL'),
        'token' => env('PICPAY_TOKEN'),
    ],
];
```

### Service Provider Registration
**File**: `app/Providers/AppServiceProvider.php`

```php
public function register(): void
{
    // Payment Handler Services
    $this->app->bind(PaymentHandlerServiceInterface::class . '.onz', OnzPaymentHandlerService::class);
    $this->app->bind(PaymentHandlerServiceInterface::class . '.picpay_wallet', PicpayWalletPaymentHandlerService::class);
    $this->app->bind(PaymentHandlerServiceInterface::class . '.picpay_pix', PicpayPixPaymentHandlerService::class);
    $this->app->bind(PaymentHandlerServiceInterface::class . '.pagstar', PagStarPaymentHandlerService::class);

    // Service Interfaces
    $this->app->bind(PaymentServiceInterface::class, PaymentService::class);
    $this->app->bind(CustomerServiceInterface::class, CustomerService::class);
    $this->app->bind(PaymentMethodServiceInterface::class, PaymentMethodService::class);
    $this->app->bind(CustomerCredentialsServiceInterface::class, CustomerCredentialsService::class);

    // Repository Interfaces
    $this->app->bind(PaymentRepositoryInterface::class, PaymentRepository::class);
    $this->app->bind(CustomerRepositoryInterface::class, CustomerRepository::class);
    $this->app->bind(PaymentMethodRepositoryInterface::class, PaymentMethodRepository::class);
    $this->app->bind(CustomerCredentialsRepositoryInterface::class, CustomerCredentialsRepository::class);
}
```

## Testing

### Unit Tests
- **Payment Handler Tests**: Test external API integration
- **Service Tests**: Test business logic
- **Repository Tests**: Test data access
- **DTO Tests**: Test data transformation

### Test Structure
```
tests/
├── Unit/
│   ├── PagStarPaymentHandlerServiceTest.php
│   ├── PaymentServiceTest.php
│   ├── CustomerServiceTest.php
│   └── ...
└── Feature/
    ├── PaymentApiTest.php
    ├── CustomerApiTest.php
    └── ...
```

### Example Test
```php
class PagStarPaymentHandlerServiceTest extends TestCase
{
    public function test_can_create_pix_payment()
    {
        // Arrange
        $paymentData = $this->createPaymentData();
        $handler = $this->createPagStarHandler();

        // Act
        $result = $handler->sendToHandler($paymentData, $this->paymentMethod);

        // Assert
        $this->assertTrue($result->sentSuccessfully());
        $this->assertNotNull($result->getHandlerId());
    }
}
```

## Performance Considerations

### Caching
- **OAuth Tokens**: Cached to reduce API calls
- **Payment Methods**: Cached for faster retrieval
- **Configuration**: Cached application configuration

### Queue Processing
- **Asynchronous Jobs**: Payment processing and webhooks
- **Retry Logic**: Failed job retry mechanisms
- **Dead Letter Queues**: Failed job handling

### Database Optimization
- **Indexes**: Optimized for common queries
- **Soft Deletes**: Data retention without performance impact
- **Connection Pooling**: Efficient database connections

---

*This documentation provides a comprehensive overview of all components in the Payment Gateway system. Each component is designed to be modular, testable, and maintainable following Laravel best practices.*