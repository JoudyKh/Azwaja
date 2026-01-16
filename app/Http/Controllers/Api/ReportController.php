<?php

namespace App\Http\Controllers\Api;

use App\Constants\Constants;
use App\Http\Controllers\Controller;
use App\Http\Requests\Report\CreateReportRequest;
use App\Http\Requests\Report\ReportReplyRequest;
use App\Http\Resources\ReportRecourse;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ReportController extends Controller
{
    /**
     *
     * @OA\Get(
     *     path="/admin/reports",
     *    summary="Get a list of reports",
     *    tags={"Admin", "Admin - Reports"},
     *     @OA\Parameter(
     *     name="reported_by_id",
     *     in="query",
     *     description="to get the reports that this user has sent .",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *     @OA\Parameter(
     *     name="accused_id",
     *     in="query",
     *     description="to get the counter reports that related to this user .",
     *     required=false,
     *     @OA\Schema(
     *         type="string"
     *     )
     * ),
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function index(Request $request)
    {
        $reports = Report::with(['accusedMessage', 'accused', 'reporter']);

        if ($request->reported_by_id) {
            $reports->where('reported_by', $request->reported_by);
        }
        if ($request->accused_id) {
            $reports->where('accused_id', $request->accused_id);
        }
        $authAdmin = auth('sanctum')->user();
        if ($authAdmin->role->name != Constants::SUPER_ADMIN_ROLE) {
            $reports->whereHas('accused', function ($q) use ($authAdmin) {
                $q->where('gender', $authAdmin->gender);
            });
        }
        $reports = $reports->orderByDesc('id')->paginate(config('app.pagination_limit'));
        return success($reports);
    }

    /**
     * @OA\Post(
     *      path="/reports",
     *      operationId="postReport",
     *      tags={"App", "App - Reports"},
     *      security={{ "bearerAuth": {} }},
     *      summary="post Report",
     *      @OA\RequestBody(
     *          required=true,
     *          description="report data",
     *         @OA\MediaType(
     *              mediaType="multipart/form-data",
     *              @OA\Schema(
     *              required={ "accused_id", "accused_message_id","reason"},
     *              @OA\Property(property="accused_id", type="integer", example="1",description="the id of the accused user "),
     *              @OA\Property(property="accused_message_id", type="integer", example="1",description="the id of the accused user message  "),
     *              @OA\Property(property="reason", type="integer", example="idk",description="the reason written by reporter ."),
     *          ),
     *         ),
     *      ),
     *      @OA\Response(
     *          response=201,
     *          description="Report created successfully",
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

    public function store(CreateReportRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['reported_by'] = request()->user()->id;
        $report = Report::create($data);
        $accused = User::find($request->accused_id);
        $description = [
            'ar' => __('notifications.new_report_description', [], 'ar'),
            'en' => __('notifications.new_report_description', [], 'en'),
        ];
        $title = [
            'ar' => __('notifications.new_report_title', [], 'ar'),
            'en' => __('notifications.new_report_title', [], 'en'),
        ];
        User::where(function ($q) use ($accused) {
            $q->whereHas('role', function ($q) use ($accused) {
                $q->where('name', Constants::ADMIN_ROLE);
            })->where('gender', $accused->gender);
        })
            ->orWhereHas('role', function ($q) {
                $q->where('name', Constants::SUPER_ADMIN_ROLE);
            })
            ->get()->map(function ($admin) use ($title, $description, $accused) {
                pushNotification(
                    $title,
                    $description,
                    Constants::NEW_REPORT_NOTIFICATION_TYPE,
                    Constants::NEW_REPORT_NOTIFICATION_STATE,
                    $admin,
                    class_basename($accused),
                    $accused->id,
                );
            });

        return success($report, Response::HTTP_CREATED);
    }


    /**
     * @OA\Post(
     *      path="/admin/reports/{id}/reply",
     *      operationId="replyReport",
     *      tags={"Admin", "Admin - Reports"},
     *      security={{ "bearerAuth": {} }},
     *      summary="post Report Reply",
     *      @OA\Parameter(
     *     name="id",
     *     in="path",
     *     description="report id ",
     *     required=true,
     *     @OA\Schema(
     *         type="string"
     *     )
     *      ),
     *      @OA\RequestBody(
     *          required=true,
     *          description="reply data",
     *         @OA\MediaType(
     *              mediaType="multipart/form-data",
     *              @OA\Schema(
     *              required={ "message"},
     *              @OA\Property(property="message", type="integer", example="reply",description="message to reply "),
     *          ),
     *         ),
     *      ),
     *      @OA\Response(
     *          response=201,
     *          description="Reply created successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="message", type="string", example="Admin Reply successfully"),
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
    public function reportReply(ReportReplyRequest $request, Report $report): JsonResponse
    {
        //todo send notification
        return success();
    }

    /**
     * @OA\Delete(
     *     path="/admin/reports/{id}",
     *     summary="Delete a report",
     *     tags={"Admin", "Admin - Reports"},
     *     security={{ "bearerAuth": {} }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID of the Reports to delete",
     *         required=true,
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Reports deleted successfully",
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
    public function destroy(Report $report)
    {
        $report->delete();
        return success(['success' => true]);
    }
}
