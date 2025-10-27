<?php
namespace App\Services\PaymentHandler;
use App\Http\Requests\Payment\StorePaymentRequest;
use stdClass;

interface PaymentHandlerServiceInterface
{

    public const PAYMENT_HANDLER_ONZ = 'onz';
    public const PAYMENT_HANDLER_EFI = 'efi';
    public const PAYMENT_HANDLER_PICPAY_WALLET = 'picpay_wallet';
    public const PAYMENT_HANDLER_PICPAY_PIX = 'picpay_pix';
    public const PAYMENT_HANDLER_PAGSTAR = 'pagstar';

    public function sendToHandler(stdClass $createdPayment, stdClass $paymentMethod):PaymentHandlerServiceInterface;
    public function sentSuccessfully():bool;
    public function getHandlerResponse():array;
    public function handlerStatusToInternalStatus():int;
    public function getHandlerId():string;
    public function getFailedMessage():string;
    public function getDataInHandler(stdClass $createdPayment,?array $requetContent = null);
    public function getPaymentKey():string|null;
    public function autoConfigureWebHook(stdClass $customerCredentials):void;
    public function shouldIncludeAdditionalFields():bool;
    public function includeAdditionalFields(stdClass $response):stdClass;
}
