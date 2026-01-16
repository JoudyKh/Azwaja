<?php

namespace App\Services\Payment\Stripe;

use App\Constants\Constants;
use App\Constants\Notifications;
use App\Models\Coupon;
use App\Models\Info;
use App\Models\UserPayment;

use App\Services\App\Package\PackageService;
use App\Services\Notification\NotificationService;
use App\Services\Payment\PaymentService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Stripe\PaymentIntent;
use Stripe\Stripe;
use App\Models\Package;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

use Stripe\Webhook;

class StripePaymentService extends PaymentService
{
    protected $endpointSecret;
    protected string $currencyCode;

    public function __construct(protected NotificationService $notificationService)
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));
        $this->endpointSecret = env('STRIPE_WEBHOOK_SECRET');
        $this->currencyCode = 'USD';

    }

    /**
     * Create a payment intent for a package.
     *
     * @param User $user
     * @param Package $package
     * @return array
     */
    public function createPaymentIntent($request): array
    {
        try {
            $user = auth('sanctum')->user();
            $package = Package::find($request->package_id);
            $amount = $package->new_price;
            // if ($request->coupon) {
            //     $coupon = $this->checkCoupon($request->coupon);
            //     $discount = ($coupon->discount_percentage / 100) * $package->new_price;
            //     $amount -= $discount;
            // }

            $paymentIntent = PaymentIntent::create([
                'amount' => $amount * 100,
                'currency' => $this->currencyCode,
                'payment_method_types' => ['card'],
            ]);
            $this->savePayment($user, $paymentIntent->client_secret, $package, Constants::ORDER_STATUSES[0], $amount, $coupon ?? null);

            return [
                'client_secret' => $paymentIntent->client_secret,
            ];
        } catch (\Exception $e) {
            throw new \Exception('Error creating payment intent: ' . $e->getMessage());
        }
    }

    /**
     * Save payment information for the user.
     *
     * @param User $user
     * @param string $paypalOrderId
     * @param Package $package
     * @param string $status
     * @return void
     */
    protected function savePayment($user, string $stripeClientSecret, Package $package, string $status, float $discountedPrice, $coupon = null): void
    {
        $package->payments()->create([
            'user_id' => $user->id,
            'stripe_client_secret' => $stripeClientSecret,
            'payment_method' => Constants::PAYMENT_METHODS[0],
            'status' => $status,
            'price' => $discountedPrice,
            'discount_coupon_id' => $coupon?->id,
        ]);
    }


    /**
     * Handle the Stripe webhook event.
     *
     * @param Request $request
     * @return array
     * @throws \Exception
     */
    public function handleWebhook(Request $request)
    {

    
        $payload = @file_get_contents('php://input');

        $sigHeader = $_SERVER['HTTP_STRIPE_SIGNATURE'];

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $this->endpointSecret);
            Log::info('Stripe Payment Event:', (array) $event);

            // Handle different event types
            if ($event['type'] === 'payment_intent.succeeded') {
                $paymentIntent = $event['data']['object'];
                $amount = $paymentIntent['amount'];
                $clientSecret = $paymentIntent['client_secret'];
                $currency = $paymentIntent['currency'];
                $userPayment = UserPayment::where('stripe_client_secret', $clientSecret)->first();
                if(!$userPayment){
                    return ["status" => "ok"];
                }
                if (!($amount / 100 == $userPayment->price && strtolower($currency) == strtolower($this->currencyCode))) {
                    Log::info('faild stripe', ["f" . $amount]);
                    Log::info('faild stripe', ["f" . $currency]);
                    throw new \Exception("Stripe Capture Order Error: the order $clientSecret can not be completed .");
                }

                $this->updatePaymentStatus($userPayment, Constants::ORDER_STATUSES[1], $event);
                // $this->buyPackage($userPayment);
                $this->subscribe($userPayment);
                return ['status' => 'success'];
            }

            return ['status' => 'event not handled'];

        } catch (\UnexpectedValueException $e) {
            throw new \Exception('Invalid payload', 400);
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            throw new \Exception('Invalid signature', 400);
        }
    }

    /**
     * Update the payment status after capturing the PayPal order.
     *
     * @param string $paypalOrderId
     * @param object $order
     * @param string $status
     * @return void
     */
    protected function updatePaymentStatus(UserPayment &$userPayment, string $status, $event)
    {
        $userPayment->update([
            'status' => $status,
            'stripe_webhook_payload' => json_encode($event),
        ]);
    }



    public function subscribe(UserPayment $userPayment)
    {
        $user = $userPayment->user;
        $package = $userPayment->model;// this is the package .

        

        $messages_count = intval($package->messages_count ?? 0);
        $data = [
            'created_at' => Carbon::now(),
            'messages_count' => $messages_count,
            'user_payment_id' => $userPayment->id,
            'used_messages' => 0,
            'active_until' => Carbon::now()->addDays($package->duration ?? 30),
        ];
        $user->packages()->attach($package->id, $data);
        $userPackage = DB::table('user_package')
        ->where('user_id', $user->id)
        ->where('package_id', $package->id)
        ->where('user_payment_id', $userPayment->id)
        ->first();

        $this->notificationService->pushAdminsNotifications(Notifications::SUCCESSFUL_PURCHASE, $userPackage);
        $userFcmTokens = $user->fcmTokens()->pluck('fcm_token');

        foreach ($userFcmTokens as $fcmToken) {
            pushFirebaseNotification($fcmToken, __('notification.successful_purchase_title'), __('notification.successful_purchase_body'), [
                'type' => Notifications::SUCCESSFUL_PURCHASE['TYPE'],
                'state' => Notifications::SUCCESSFUL_PURCHASE['STATE'],
            ]);
        }
        return true;
    }


    public function buyPackage(UserPayment $userPayment)
    {
        $user = $userPayment->user;
        $package = $userPayment->model;// this is the package .
        $myPackage = $user->packages()->first;

        if($myPackage){
            $data = [
                'updated_at' => Carbon::now(),
                'messages_count' => $package->message_count + $myPackage->message_count,
                'active_until'=>Carbon::now()->addDays($package->duration),
            ];
            $myPackage->update($myPackage);
        }else{

        $data = [
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
            'user_payment_id' => $userPayment->id,
            'messages_count' => $package->message_count,
            'active_until'=>Carbon::now()->addDays($package->duration),
            
        ];
        $user->packages()->attach($package->id, $data);
        $userPackage = DB::table('user_package')
            ->where('user_id', $user->id)
            ->where('package_id', $package->id)
            ->where('user_payment_id', $userPayment->id)
            ->first();
    }

        $this->notificationService->pushAdminsNotifications(Notifications::SUCCESSFUL_PURCHASE, $userPackage);
        $userFcmTokens = $user->fcmTokens()->pluck('fcm_token');

        foreach ($userFcmTokens as $fcmToken) {
            pushFirebaseNotification($fcmToken, __('notification.successful_purchase_title'), __('notification.successful_purchase_body'), [
                'type' => Notifications::SUCCESSFUL_PURCHASE['TYPE'],
                'state' => Notifications::SUCCESSFUL_PURCHASE['STATE'],
            ]);
        }
        return true;
    }
}
