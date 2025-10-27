<?php

namespace App\Http\Requests\Payment;

use App\Repositories\PaymentHandler\PaymentHandlerRepositoryInterface;
use App\Services\PaymentHandler\PaymentHandlerServiceInterface;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;
use stdClass;

class PaymentWebhookRequest extends FormRequest
{
    private array $dynamicRules = [
        PaymentHandlerServiceInterface::PAYMENT_HANDLER_ONZ=>[
            'txid'=>'required|string',
        ],
        PaymentHandlerServiceInterface::PAYMENT_HANDLER_PICPAY_WALLET=>[
            'referenceId'=>'required|string',
        ],
        PaymentHandlerServiceInterface::PAYMENT_HANDLER_PICPAY_PIX=>[
            'id'=>'required|string',
        ],
        PaymentHandlerServiceInterface::PAYMENT_HANDLER_PAGSTAR=>[
            'id'=>'required|string',
        ]
    ];

    public function __construct(
        private readonly PaymentHandlerRepositoryInterface $paymentHandlerRepository
    ){}

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'webhook_secret' => 'nullable|string',
            'handler_slug' => 'nullable'
        ];

        if($this->handler_slug){
            $includeRules = $this->dynamicRules[$this->handler_slug];
            $rules = array_merge($rules,$includeRules);
        }

        return $rules;
    }


    protected function prepareForValidation(): void
    {
        $toMerge = [];
        $webhookSecret = $this->get('webhook_secret');
        if($webhookSecret){
            $handler = $this->paymentHandlerRepository->getByWebhookSecret($webhookSecret);
            if($handler)  $toMerge['handler_slug'] = $handler->slug;
        }
       $this->merge($toMerge);
    }

    public function messages(): array
    {
        return [
            'handler_slug.required'=>__("validation.webhook_not_configure")
        ];
    }
}
