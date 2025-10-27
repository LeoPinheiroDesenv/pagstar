# Payment Processing API Integration Guide

## Table of Contents
1. [Getting Started](#getting-started)
2. [Authentication Setup](#authentication-setup)
3. [Payment Flow Integration](#payment-flow-integration)
4. [Webhook Integration](#webhook-integration)
5. [Error Handling](#error-handling)
6. [Testing](#testing)
7. [Production Deployment](#production-deployment)
8. [Troubleshooting](#troubleshooting)

## Getting Started

### Prerequisites
- HTTP client library (cURL, Guzzle, Axios, etc.)
- Valid API credentials
- Understanding of RESTful APIs
- Basic knowledge of webhook handling

### Base Configuration
```javascript
const API_BASE_URL = 'https://your-domain.com/api';
const API_TOKEN = 'your-bearer-token';

const headers = {
    'Authorization': `Bearer ${API_TOKEN}`,
    'Content-Type': 'application/json',
    'Accept': 'application/json'
};
```

## Authentication Setup

### 1. User Registration
```javascript
async function registerUser(userData) {
    const response = await fetch(`${API_BASE_URL}/register`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            name: userData.name,
            email: userData.email,
            password: userData.password,
            password_confirmation: userData.password
        })
    });
    
    if (!response.ok) {
        throw new Error(`Registration failed: ${response.statusText}`);
    }
    
    return await response.json();
}
```

### 2. User Login
```javascript
async function loginUser(credentials) {
    const response = await fetch(`${API_BASE_URL}/login`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            email: credentials.email,
            password: credentials.password
        })
    });
    
    if (!response.ok) {
        throw new Error(`Login failed: ${response.statusText}`);
    }
    
    const data = await response.json();
    // Store the token securely
    localStorage.setItem('api_token', data.access_token);
    return data;
}
```

### 3. Token Management
```javascript
function getAuthHeaders() {
    const token = localStorage.getItem('api_token');
    return {
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json',
        'Accept': 'application/json'
    };
}

async function logoutUser() {
    const response = await fetch(`${API_BASE_URL}/logout`, {
        method: 'POST',
        headers: getAuthHeaders()
    });
    
    if (response.ok) {
        localStorage.removeItem('api_token');
    }
    
    return response.ok;
}
```

## Payment Flow Integration

### 1. Customer Management

#### Create Customer
```javascript
async function createCustomer(customerData) {
    const response = await fetch(`${API_BASE_URL}/customers`, {
        method: 'POST',
        headers: getAuthHeaders(),
        body: JSON.stringify({
            name: customerData.name,
            url: customerData.website
        })
    });
    
    if (!response.ok) {
        const error = await response.json();
        throw new Error(`Customer creation failed: ${error.message}`);
    }
    
    return await response.json();
}
```

#### Get Customer
```javascript
async function getCustomer(customerId) {
    const response = await fetch(`${API_BASE_URL}/customers/${customerId}`, {
        method: 'GET',
        headers: getAuthHeaders()
    });
    
    if (!response.ok) {
        throw new Error(`Failed to fetch customer: ${response.statusText}`);
    }
    
    return await response.json();
}
```

### 2. Payment Method Setup

#### Get Available Payment Methods
```javascript
async function getPaymentMethods() {
    const response = await fetch(`${API_BASE_URL}/payment-methods`, {
        method: 'GET',
        headers: getAuthHeaders()
    });
    
    if (!response.ok) {
        throw new Error(`Failed to fetch payment methods: ${response.statusText}`);
    }
    
    return await response.json();
}
```

#### Associate Payment Method with Customer
```javascript
async function addCustomerPaymentMethod(customerId, paymentMethodId) {
    const response = await fetch(`${API_BASE_URL}/customer-payment-methods`, {
        method: 'POST',
        headers: getAuthHeaders(),
        body: JSON.stringify({
            customer_id: customerId,
            payment_method_id: paymentMethodId
        })
    });
    
    if (!response.ok) {
        const error = await response.json();
        throw new Error(`Failed to add payment method: ${error.message}`);
    }
    
    return await response.json();
}
```

### 3. Payment Processing

#### Credit Card Payment
```javascript
async function processCreditCardPayment(paymentData) {
    const payload = {
        value: paymentData.amount,
        external_id: paymentData.orderId,
        idempotence: generateUUID(), // Generate unique UUID
        payment_method_id: paymentData.paymentMethodId,
        responsible_name: paymentData.cardholderName,
        responsible_document: paymentData.document,
        installments: paymentData.installments || 1,
        payment_card: {
            card_number: paymentData.cardNumber,
            holder_name: paymentData.cardholderName,
            expiration_date: paymentData.expiryDate, // Format: MM/YY
            security_code: paymentData.cvv,
            brand: paymentData.cardBrand // visa, master, amex
        }
    };
    
    const response = await fetch(`${API_BASE_URL}/payments`, {
        method: 'POST',
        headers: getAuthHeaders(),
        body: JSON.stringify(payload)
    });
    
    if (!response.ok) {
        const error = await response.json();
        throw new Error(`Payment failed: ${error.message}`);
    }
    
    return await response.json();
}
```

#### PIX Payment
```javascript
async function processPixPayment(paymentData) {
    const payload = {
        value: paymentData.amount,
        external_id: paymentData.orderId,
        idempotence: generateUUID(),
        payment_method_id: paymentData.paymentMethodId,
        responsible_name: paymentData.customerName,
        responsible_document: paymentData.document,
        installments: 1,
        expiration_date: paymentData.expirationDate, // Format: YYYY-MM-DD HH:mm:ss
        due_date: paymentData.dueDate // Format: YYYY-MM-DD HH:mm:ss
    };
    
    const response = await fetch(`${API_BASE_URL}/payments`, {
        method: 'POST',
        headers: getAuthHeaders(),
        body: JSON.stringify(payload)
    });
    
    if (!response.ok) {
        const error = await response.json();
        throw new Error(`PIX payment failed: ${error.message}`);
    }
    
    return await response.json();
}
```

#### Check Payment Status
```javascript
async function getPaymentStatus(paymentId) {
    const response = await fetch(`${API_BASE_URL}/payments/${paymentId}`, {
        method: 'GET',
        headers: getAuthHeaders()
    });
    
    if (!response.ok) {
        throw new Error(`Failed to fetch payment status: ${response.statusText}`);
    }
    
    return await response.json();
}
```

### 4. Customer Credentials Management

#### Set Up Payment Handler Credentials
```javascript
async function setupCustomerCredentials(credentialsData) {
    const payload = {
        customer_id: credentialsData.customerId,
        payment_handler_id: credentialsData.paymentHandlerId,
        client_id: credentialsData.clientId,
        client_secret: credentialsData.clientSecret,
        pix_key: credentialsData.pixKey,
        certificate: credentialsData.certificate,
        certificate_key: credentialsData.certificateKey,
        webhook_success: credentialsData.webhookSuccessUrl
    };
    
    const response = await fetch(`${API_BASE_URL}/customers-credentials`, {
        method: 'POST',
        headers: getAuthHeaders(),
        body: JSON.stringify(payload)
    });
    
    if (!response.ok) {
        const error = await response.json();
        throw new Error(`Credentials setup failed: ${error.message}`);
    }
    
    return await response.json();
}
```

## Webhook Integration

### 1. Webhook Endpoint Setup
```javascript
// Express.js example
app.post('/webhook/payment', (req, res) => {
    try {
        const webhookData = req.body;
        
        // Validate webhook signature if needed
        if (!validateWebhookSignature(req)) {
            return res.status(401).json({ message: 'Invalid signature' });
        }
        
        // Process webhook data
        processPaymentWebhook(webhookData);
        
        res.status(200).json({ message: 'Webhook received successfully' });
    } catch (error) {
        console.error('Webhook processing error:', error);
        res.status(400).json({ message: 'Webhook processing failed' });
    }
});

function processPaymentWebhook(data) {
    // Extract payment information based on handler
    const handlerSlug = data.handler_slug;
    let paymentId = null;
    
    switch (handlerSlug) {
        case 'onz':
            paymentId = data.txid;
            break;
        case 'picpay_wallet':
            paymentId = data.referenceId;
            break;
        case 'picpay_pix':
        case 'pagstar':
            paymentId = data.id;
            break;
    }
    
    if (paymentId) {
        // Update payment status in your system
        updatePaymentStatus(paymentId, data.status);
    }
}
```

### 2. Webhook Security
```javascript
function validateWebhookSignature(req) {
    const signature = req.headers['x-webhook-signature'];
    const payload = JSON.stringify(req.body);
    const secret = process.env.WEBHOOK_SECRET;
    
    // Implement signature validation based on your payment handler
    const expectedSignature = crypto
        .createHmac('sha256', secret)
        .update(payload)
        .digest('hex');
    
    return signature === expectedSignature;
}
```

## Error Handling

### 1. API Error Handler
```javascript
class PaymentAPIError extends Error {
    constructor(message, status, errors = null) {
        super(message);
        this.name = 'PaymentAPIError';
        this.status = status;
        this.errors = errors;
    }
}

async function handleAPIResponse(response) {
    if (!response.ok) {
        const errorData = await response.json();
        throw new PaymentAPIError(
            errorData.message || 'API request failed',
            response.status,
            errorData.errors
        );
    }
    
    return await response.json();
}
```

### 2. Retry Logic
```javascript
async function retryAPIRequest(requestFn, maxRetries = 3, delay = 1000) {
    for (let attempt = 1; attempt <= maxRetries; attempt++) {
        try {
            return await requestFn();
        } catch (error) {
            if (attempt === maxRetries) {
                throw error;
            }
            
            // Wait before retrying
            await new Promise(resolve => setTimeout(resolve, delay * attempt));
        }
    }
}
```

### 3. Error Logging
```javascript
function logError(error, context = {}) {
    console.error('Payment API Error:', {
        message: error.message,
        status: error.status,
        errors: error.errors,
        context: context,
        timestamp: new Date().toISOString()
    });
    
    // Send to error tracking service
    if (window.errorTracker) {
        window.errorTracker.captureException(error, { extra: context });
    }
}
```

## Testing

### 1. Unit Tests
```javascript
describe('Payment API Integration', () => {
    let authToken;
    
    beforeAll(async () => {
        // Setup test user and get token
        const loginResponse = await loginUser({
            email: 'test@example.com',
            password: 'password123'
        });
        authToken = loginResponse.access_token;
    });
    
    test('should create customer successfully', async () => {
        const customerData = {
            name: 'Test Customer',
            url: 'https://test.com'
        };
        
        const customer = await createCustomer(customerData);
        expect(customer.id).toBeDefined();
        expect(customer.name).toBe(customerData.name);
    });
    
    test('should process credit card payment', async () => {
        const paymentData = {
            amount: 100.50,
            orderId: 'test-order-123',
            paymentMethodId: 1,
            cardholderName: 'John Doe',
            document: '12345678901',
            cardNumber: '4111111111111111',
            expiryDate: '12/25',
            cvv: '123',
            cardBrand: 'visa'
        };
        
        const payment = await processCreditCardPayment(paymentData);
        expect(payment.id).toBeDefined();
        expect(payment.value).toBe(paymentData.amount);
    });
});
```

### 2. Integration Tests
```javascript
describe('Payment Flow Integration', () => {
    test('complete payment flow', async () => {
        // 1. Create customer
        const customer = await createCustomer({
            name: 'Integration Test Customer',
            url: 'https://integration-test.com'
        });
        
        // 2. Get payment methods
        const paymentMethods = await getPaymentMethods();
        const creditCardMethod = paymentMethods.find(pm => pm.slug === 'credit_card');
        
        // 3. Associate payment method
        await addCustomerPaymentMethod(customer.id, creditCardMethod.id);
        
        // 4. Process payment
        const payment = await processCreditCardPayment({
            amount: 50.00,
            orderId: 'integration-test-123',
            paymentMethodId: creditCardMethod.id,
            cardholderName: 'Test User',
            document: '12345678901',
            cardNumber: '4111111111111111',
            expiryDate: '12/25',
            cvv: '123',
            cardBrand: 'visa'
        });
        
        // 5. Verify payment status
        const paymentStatus = await getPaymentStatus(payment.id);
        expect(paymentStatus.payment_status.name).toBeDefined();
    });
});
```

## Production Deployment

### 1. Environment Configuration
```javascript
const config = {
    development: {
        apiBaseUrl: 'http://localhost:8000/api',
        webhookUrl: 'http://localhost:3000/webhook/payment'
    },
    staging: {
        apiBaseUrl: 'https://staging-api.yourdomain.com/api',
        webhookUrl: 'https://staging.yourdomain.com/webhook/payment'
    },
    production: {
        apiBaseUrl: 'https://api.yourdomain.com/api',
        webhookUrl: 'https://yourdomain.com/webhook/payment'
    }
};

const environment = process.env.NODE_ENV || 'development';
export const API_CONFIG = config[environment];
```

### 2. Security Best Practices
```javascript
// Token storage
function storeTokenSecurely(token) {
    // Use secure storage methods
    if (typeof window !== 'undefined') {
        // Browser environment
        sessionStorage.setItem('api_token', token);
    } else {
        // Node.js environment
        process.env.API_TOKEN = token;
    }
}

// Input validation
function validatePaymentData(data) {
    const requiredFields = ['value', 'external_id', 'payment_method_id'];
    const missingFields = requiredFields.filter(field => !data[field]);
    
    if (missingFields.length > 0) {
        throw new Error(`Missing required fields: ${missingFields.join(', ')}`);
    }
    
    // Validate amount
    if (data.value <= 0) {
        throw new Error('Payment amount must be greater than 0');
    }
    
    // Validate external_id format
    if (!/^[a-zA-Z0-9_-]+$/.test(data.external_id)) {
        throw new Error('External ID must contain only alphanumeric characters, hyphens, and underscores');
    }
}
```

### 3. Monitoring and Logging
```javascript
class PaymentAPIMonitor {
    constructor() {
        this.metrics = {
            requests: 0,
            errors: 0,
            successRate: 0
        };
    }
    
    trackRequest(success, duration) {
        this.metrics.requests++;
        if (!success) {
            this.metrics.errors++;
        }
        this.metrics.successRate = (this.metrics.requests - this.metrics.errors) / this.metrics.requests;
        
        // Send metrics to monitoring service
        this.sendMetrics({
            success,
            duration,
            timestamp: new Date().toISOString()
        });
    }
    
    sendMetrics(data) {
        // Implement your monitoring service integration
        console.log('Metrics:', data);
    }
}

const monitor = new PaymentAPIMonitor();
```

## Troubleshooting

### Common Issues

#### 1. Authentication Errors
```javascript
// Problem: 401 Unauthorized
// Solution: Check token validity and refresh if needed
async function ensureValidToken() {
    const token = localStorage.getItem('api_token');
    if (!token) {
        throw new Error('No authentication token found');
    }
    
    // Test token validity
    try {
        await fetch(`${API_BASE_URL}/customers`, {
            headers: getAuthHeaders()
        });
    } catch (error) {
        if (error.status === 401) {
            // Token expired, redirect to login
            localStorage.removeItem('api_token');
            window.location.href = '/login';
        }
        throw error;
    }
}
```

#### 2. Payment Processing Issues
```javascript
// Problem: Payment creation fails
// Solution: Validate all required fields and check payment method availability
async function validatePaymentRequest(paymentData) {
    const errors = [];
    
    // Check required fields
    if (!paymentData.value || paymentData.value <= 0) {
        errors.push('Valid payment amount is required');
    }
    
    if (!paymentData.external_id) {
        errors.push('External ID is required');
    }
    
    if (!paymentData.payment_method_id) {
        errors.push('Payment method ID is required');
    }
    
    // Check payment method availability
    const paymentMethods = await getPaymentMethods();
    const selectedMethod = paymentMethods.find(pm => pm.id === paymentData.payment_method_id);
    
    if (!selectedMethod) {
        errors.push('Selected payment method is not available');
    }
    
    if (errors.length > 0) {
        throw new Error(`Payment validation failed: ${errors.join(', ')}`);
    }
}
```

#### 3. Webhook Processing Issues
```javascript
// Problem: Webhooks not being received
// Solution: Check webhook URL configuration and signature validation
function debugWebhook(req, res) {
    console.log('Webhook received:', {
        headers: req.headers,
        body: req.body,
        method: req.method,
        url: req.url
    });
    
    // Check if webhook URL is accessible
    res.status(200).json({ 
        message: 'Webhook received',
        timestamp: new Date().toISOString()
    });
}
```

### Debug Mode
```javascript
const DEBUG_MODE = process.env.NODE_ENV === 'development';

function debugLog(message, data = null) {
    if (DEBUG_MODE) {
        console.log(`[Payment API Debug] ${message}`, data);
    }
}

// Usage in API calls
async function makeAPICall(url, options) {
    debugLog('Making API call', { url, options });
    
    try {
        const response = await fetch(url, options);
        debugLog('API response', { 
            status: response.status, 
            statusText: response.statusText 
        });
        return response;
    } catch (error) {
        debugLog('API error', error);
        throw error;
    }
}
```

This integration guide provides comprehensive instructions for integrating with the Payment Processing API, including authentication, payment flows, webhook handling, error management, testing, and production deployment considerations.