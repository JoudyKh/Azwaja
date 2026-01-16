<?php

namespace App\Services\Payment;

use App\Constants\Constants;
use App\Models\Coupon;

class PaymentService
{

    public  function checkCoupon($coupon)
    {
        $coupon = Coupon::where('code', $coupon)
            ->where('expiration_date', '>', now())
            ->first();
        if (!$coupon ||
            $coupon->payments()->where('status', Constants::ORDER_STATUSES[1])->count() >= $coupon->usage_count) {
            throw new \Exception(__('messages.can_not_use_coupon'));
        }
        return $coupon;

    }

}
