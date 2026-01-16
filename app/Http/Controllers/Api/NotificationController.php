<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationRecourse;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{

    /**
     * @OA\Get(
     *     path="/admin/notifications",
     *     summary="Notifications list ",
     *    tags={"Admin", "Admin - Notifications"},
     *    security={{ "bearerAuth": {} }},
     *    @OA\Response(response=200, description="Successful operation"),
     * )
     */
    public function getNotifications(Request $request): JsonResponse
    {
        $user = auth('sanctum')->user();
        $notifications = $user->notifications()
            ->orderBy('id', 'DESC')
            ->paginate(config('app.pagination_limit'));
        // Notification::whereIn('id', $notifications->pluck('id'))
        //     ->update(['has_read' => 1]);
        if(!$request->show)
        $user->notifications()->update(['has_read' => 1]);
        return success(NotificationRecourse::collection($notifications));
    }
}
