<?php /** @noinspection PhpUndefinedMethodInspection */

namespace App\Repositories\PaymentMethod;

use App\DTO\CustomerPaymentMethod\Index;
use App\Models\PaymentMethod;
use Illuminate\Support\Facades\DB;
use stdClass;

class PaymentMethodEloquent implements PaymentMethodRepositoryInterface
{
    public function __construct(
        protected PaymentMethod $model
    ){}

    public function getAll(): array
    {
        return $this->model->with('paymentHandler:id,name,slug')->get()->toArray();
    }

    public function countExistingIds(array $id):int
    {
        return $this->model->whereIn('id',$id)->count();
    }

    public function allPaymentMethodTransparent(array $id):bool
    {
        $result = $this->model->select('transparent')->whereIn('id',$id)->groupBy('transparent')
            ->having(DB::raw('COUNT(DISTINCT transparent)'), '=', 1)->count();
        return $result === 1;
    }

    public function allPaymentMethodDiffType(array $id):bool
    {
        $totalExpected = count($id);
        $result = $this->model->select('slug')->whereIn('id',$id)->groupBy('slug')
            ->having(DB::raw('COUNT(DISTINCT slug)'), '=', 1)->count();
        return $totalExpected === $result;
    }

    public function  getByCustomer(Index $indexCustomerPaymentMethod):array
    {
        return $this->model->select('id','name','slug','transparent','payment_handler_id')->with('paymentHandler:id,name,slug')
        ->whereHas('customerPaymentMethod',function($subQuery) use($indexCustomerPaymentMethod){
            $subQuery->where('customer_id',$indexCustomerPaymentMethod->customerId);
        })->get()->toArray();
    }

    public function getById(int $id): ?stdClass
    {
        $paymentMethod = $this->model->where('id',$id)->with('paymentHandler:id,name,slug')->first();
        if($paymentMethod){
            $paymentMethod = (object) $paymentMethod->toArray();
            $paymentMethod->payment_handler = (object) $paymentMethod->payment_handler;
            return $paymentMethod;
        }
        return $paymentMethod;
    }
}
