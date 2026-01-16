<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BlogPost\UpdateBlogPostRequest;
use App\Http\Requests\FaqsSection\CreateFaqsSectionRequest;
use App\Http\Requests\FaqsSection\Faqs\CreateFaqsRequest;
use App\Http\Requests\FaqsSection\Faqs\UpdateFaqsRequest;
use App\Http\Requests\FaqsSection\UpdateFaqsSectionRequest;
use App\Http\Resources\FaqsSection\Faqs\FaqsResource;
use App\Models\Faq;
use App\Models\FaqsSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FaqsController extends Controller
{
    /**
     *
     * @OA\Get (
     *    path="/admin/faqs-sections/{sectionId}/faqs",
     *    summary="Get a list of faqs sections",
     *     @OA\Parameter(
     *         name="sectionId",
     *         in="path",
     *         description="ID of the FaqsSection to retrieve its faqs",
     *         required=true,
     *     ),
     *    tags={"Admin", "Admin - FaqsSections - FAQS"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function index(FaqsSection $section, Request $request)
    {
        if ($request->paginate == '0') {
            $faqs = $section->faqs()->get();
        } else {
            $faqs = $section->faqs()->paginate(config('app.pagination_limit'));
        }
        if (!str_contains($request->url(), 'admin')) {
            $faqs = FaqsResource::collection($faqs);
        }
        return success($faqs);
    }

    /**
     *
     * @OA\Get(
     *     path="/admin/faqs-sections/{sectionId}/faqs/{faqId}",
     *     summary="Get Faq By id ",
     *     @OA\Parameter(
     *         name="sectionId",
     *         in="path",
     *         description="ID of the FaqsSection to retrieve its faqs",
     *         required=true,
     *     ),
     *     @OA\Parameter(
     *         name="faqId",
     *         in="path",
     *         description="ID of the Faq to retrieve",
     *         required=true,
     *     ),
     *    tags={"Admin", "Admin - FaqsSections - FAQS"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function show($section, Faq $faq, Request $request)
    {
        if (!str_contains($request->url(), 'admin')) {
            $faq = FaqsResource::make($faq);
        }
        return success($faq);
    }

    /**
     * @OA\Post(
     *    path="/admin/faqs-sections/{sectionId}/faqs",
     *     summary="Register a new FaqsSection",
     *     @OA\Parameter(
     *         name="sectionId",
     *         in="path",
     *         description="ID of the FaqsSection to retrieve its faqs",
     *         required=true,
     *     ),
     *     security={{ "bearerAuth": {} }},
     *    tags={"Admin", "Admin - FaqsSections - FAQS"},
     *     @OA\RequestBody(
     *         required=true,
     *         description="Add new Faq",
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *              required={"title_ar","title_en","content_ar","content_en"},
     *                 @OA\Property(property="title_ar", type="string", example="محتوى عربي"),
     *                 @OA\Property(property="title_en", type="string", example="new faq"),
     *                 @OA\Property(property="content_ar", type="string", example="محتوى عربي"),
     *                 @OA\Property(property="content_en", type="string", example="some content"),
     *                  )
     *         ),
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="new Faq object",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="{new Faq object}")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid"),
     *             @OA\Property(property="errors", type="object", example={"name": {"The name field is required."}})
     *         )
     *     )
     * )
     */
    public function store(CreateFaqsRequest $request, FaqsSection $section)
    {
        $data = [
            'title' => [
                'ar' => $request->title_ar,
                'en' => $request->title_en,
            ],
            'content' => [
                'ar' => $request->content_ar,
                'en' => $request->content_en,
            ],
        ];
        $faq = $section->faqs()->create($data);

        return success($faq, 201);
    }

    /**
     * @OA\Post(
     *    path="/admin/faqs-sections/{sectionId}/faqs/{faqId}",
     *    summary="Update Faq",
     *     @OA\Parameter(
     *         name="sectionId",
     *         in="path",
     *         description="ID of the FaqsSection ",
     *         required=true,
     *     ),
     *     @OA\Parameter(
     *         name="faqId",
     *         in="path",
     *         description="ID of the Faq to update",
     *         required=true,
     *     ),
     *     security={{ "bearerAuth": {} }},
     *    tags={"Admin", "Admin - FaqsSections - FAQS"},
     *     @OA\RequestBody(
     *         required=true,
     *         description="update Faq",
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *              required={"title_ar","title_en","content_ar","content_en","_method"},
     *                 @OA\Property(property="_method", type="string", example="PUT"),
     *                 @OA\Property(property="title_ar", type="string", example="محتوى عربي"),
     *                 @OA\Property(property="title_en", type="string", example="new faq"),
     *                 @OA\Property(property="content_ar", type="string", example="محتوى عربي"),
     *                 @OA\Property(property="content_en", type="string", example="some content"),
     *                  )
     *         ),
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="new Faq object",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="{new Faq object}")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid"),
     *             @OA\Property(property="errors", type="object", example={"name": {"The name field is required."}})
     *         )
     *     )
     * )
     */

    public function update($section, Faq $faq, UpdateFaqsRequest $request)
    {
        $data = [
            'title' => [
                'ar' => $request->title_ar,
                'en' => $request->title_en,
            ],
            'content' => [
                'ar' => $request->content_ar,
                'en' => $request->content_en,
            ],
        ];
        $faq->update($data);
        return success($faq);
    }

    /**
     * @OA\Delete(
     *     path="/admin/faqs-sections/{sectionId}/faqs/{faqId}",
     *     summary="Delete a Faq",
     *     @OA\Parameter(
     *         name="sectionId",
     *         in="path",
     *         description="ID of the FaqsSection ",
     *         required=true,
     *     ),
     *     @OA\Parameter(
     *         name="faqId",
     *         in="path",
     *         description="ID of the Faq to delete",
     *         required=true,
     *     ),
     *    tags={"Admin", "Admin - FaqsSections - FAQS"},
     *     security={{ "bearerAuth": {} }},
     *     @OA\Response(
     *         response=200,
     *         description="FaqsSection deleted successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true)
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="FaqsSection not found"
     *     )
     * )
     */
    public function destroy($section, Faq $faq)
    {
        $faq->delete();
        return success();
    }

}
