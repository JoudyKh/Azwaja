<?php

namespace App\Http\Controllers\Api\Payment;

use App\Http\Controllers\Controller;

use App\Http\Requests\Payment\CreatePaymentOrderRequest;
use App\Services\Payment\Stripe\StripePaymentService;
use Illuminate\Http\Request;


class StripeController extends Controller
{
    protected $stripePaymentService;

    /**
     * Inject the StripePaymentService into the controller.
     *
     * @param StripePaymentService $stripePaymentService
     */
    public function __construct(StripePaymentService $stripePaymentService)
    {
        $this->stripePaymentService = $stripePaymentService;
    }

    /**
     * Create a Stripe Payment Intent.
     *
     * @OA\Post(
     *     path="/payment/stripe/payment-intent",
     *     tags={"App - Payments"},
     *     security={{ "bearerAuth": {}, "Accept": "json/application" }},
     *     summary="Create a Stripe Payment Intent",
     *     description="Creates a payment intent using Stripe for purchasing a package.",
     *     operationId="createPaymentIntent",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="package_id", type="integer", description="Package ID", example=2)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Payment intent created successfully",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Success"),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="client_secret", type="string", example="pi_1Hb0FsHLCyT2Br0jR9QjQEp0_secret_YzIwbGRF0PaPboXn")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Error occurred while creating payment intent",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="error", type="string", example="Error creating payment intent")
     *         )
     *     )
     * )
     *
     * @param CreatePaymentOrderRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function createPaymentIntent(CreatePaymentOrderRequest $request)
    {
        try {
            $paymentData = $this->stripePaymentService->createPaymentIntent($request);
            return success($paymentData);
        } catch (\Exception $e) {
            return error( ['error' => $e->getMessage()],$e->getMessage(), 500);
        }
    }



    public function handleWebhook(Request $request)
    {
        try {
            $result = $this->stripePaymentService->handleWebhook($request);
            return success($result);
        } catch (\Exception $e) {
            return error(['error' => $e->getMessage()],$e->getMessage(),  $e->getCode());
        }
    }
}
