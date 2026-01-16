<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateSupportMessageRequest;
use App\Models\SupportMessage;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SupportMessageController extends Controller
{
    /**
     *
     * @OA\Get(
     *     path="/admin/support/messages",
     *    summary="Get a list of support messgaes",
     *    tags={"Admin", "Admin - SupportMessages"},
     *    @OA\Parameter(
     *         name="country_id",
     *         in="query",
     *         description="filter by country",
     *         required=false,
     *
     *     ),
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function index(Request $request)
    {
        $messages = SupportMessage::with('country')
            ->orderByDesc('id');
        if ($request->country_id)
            $messages->where('country_id', $request->country_id);
        $messages = $messages->paginate(config('app.pagination_limit'));
        return success($messages);
    }

    /**
     * @OA\Post(
     *      path="/support/messages",
     *      operationId="postSupportMessage",
     *      tags={"App", "App - SupportMessages"},
     *      security={{ "bearerAuth": {} }},
     *      summary="post Support Message",
     *      @OA\RequestBody(
     *          required=true,
     *          description="message data",
     *         @OA\MediaType(
     *              mediaType="multipart/form-data",
     *              @OA\Schema(
     *              required={"country_id", "name", "phone_number",  "email" , "title","message"},
     *              @OA\Property(property="country_id", type="string", example="1"),
     *              @OA\Property(property="email", type="string", format="email", example="johndoe@example.com"),
     *              @OA\Property(property="name", type="string", example="yosof"),
     *              @OA\Property(property="title", type="string", example="title"),
     *              @OA\Property(property="message", type="string", example="message"),
     *              @OA\Property(property="phone_number", type="string", example="123456789"),
     *          ),
     *         ),
     *      ),
     *      @OA\Response(
     *          response=201,
     *          description="message created successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="message", type="string", example="Admin created successfully"),
     *          )
     *      ),
     *      @OA\Response(
     *          response=422,
     *          description="Validation error",
     *          @OA\JsonContent(
     *              @OA\Property(property="message", type="string", example="The given data was invalid."),
     *          )
     *      ),
     * )
     */

    public function store(CreateSupportMessageRequest $request): \Illuminate\Http\JsonResponse
    {
        $data = $request->validated();
        $message = SupportMessage::create($data);
        return success($message, Response::HTTP_CREATED);
    }


    /**
     * @OA\Delete(
     *     path="/admin/support/messages/{id}",
     *     summary="Delete a message",
     *     tags={"Admin", "Admin - SupportMessages"},
     *     security={{ "bearerAuth": {} }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID of the message to delete",
     *         required=true,
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Message deleted successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true)
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Message not found"
     *     )
     * )
     */
    public function destroy(SupportMessage $message)
    {
        $message->delete();
        return success(['success' => true]);
    }

}
