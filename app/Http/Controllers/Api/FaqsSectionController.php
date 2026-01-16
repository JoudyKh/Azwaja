<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BlogPost\UpdateBlogPostRequest;
use App\Http\Requests\FaqsSection\CreateFaqsSectionRequest;
use App\Http\Requests\FaqsSection\GetFaqsSectionRequest;
use App\Http\Requests\FaqsSection\UpdateFaqsSectionRequest;
use App\Http\Resources\Blog\BlogSectionResource;
use App\Http\Resources\FaqsSection\FaqsSectionResource;
use App\Http\Resources\FaqsSection\SingleFaqsSectionResource;
use App\Models\FaqsSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FaqsSectionController extends Controller
{
    /**
     *
     * @OA\Get (
     *    path="/admin/faqs-sections",
     *    summary="Get a list of faqs sections",
     *    @OA\Parameter(
     *         name="type",
     *         in="query",
     *         description="type =  FAQS or HELP_CENTER ",
     *         required=true,
     *     ),
     *    tags={"Admin", "Admin - FaqsSections"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function index(GetFaqsSectionRequest $request)
    {
        $sections = FaqsSection::with('faqs')
            ->where('type', $request->type)
            ->paginate(config('app.pagination_limit'));
        if (!str_contains($request->url(), 'admin')) {
            $sections = FaqsSectionResource::collection($sections);
        }
        return success($sections);
    }

    /**
     *
     * @OA\Get(
     *     path="/admin/faqs-sections/{id}",
     *     summary="Get FaqsSection By id ",
     *      @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID of the FaqsSection to retrieve",
     *         required=true,
     *     ),
     *    tags={"Admin", "Admin - FaqsSections"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function show(FaqsSection $section, Request $request)
    {
        $section = $section->load('faqs');
        if (!str_contains($request->url(), 'admin')) {
            $section = SingleFaqsSectionResource::collection($section);
        }
        return success($section);
    }

    /**
     * @OA\Post(
     *     path="/admin/faqs-sections",
     *     summary="Register a new FaqsSection",
     *     security={{ "bearerAuth": {} }},
     *    tags={"Admin", "Admin - FaqsSections"},
     *     @OA\RequestBody(
     *         required=true,
     *         description="Add new FaqsSection",
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *              required={"name_ar","name_en","image_ar","image_en","type"},
     *                 @OA\Property(property="name_ar", type="string", example="قسم جديد"),
     *                 @OA\Property(property="name_en", type="string", example="new section"),
     *                 @OA\Property(property="type", type="string", example="FAQS OR HELP_CENTER"),
     *                 @OA\Property(
     *                     property="image_ar",
     *                     type="string",
     *                     format="binary",
     *                     description="Image file to upload in Ar mode"
     *                 ),
     *                 @OA\Property(
     *                     property="image_en",
     *                     type="string",
     *                     format="binary",
     *                     description="Image file to upload in En mode"
     *                 ),
     *                  )
     *         ),
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="new FaqsSection object",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="{new FaqsSection object}")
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
    public function store(CreateFaqsSectionRequest $request)
    {
        $data = [
            'image' => [
                'ar' => $request->file('image_ar')->storePublicly('faqs-sections/ar', 'public'),
                'en' => $request->file('image_en')->storePublicly('faqs-sections/en', 'public'),
            ],
            'name' => [
                'ar' => $request->name_en,
                'en' => $request->name_ar,
            ],
            'type' => $request->type,

        ];
        $section = FaqsSection::create($data);
        return success($section,201);
    }

    /**
     * @OA\Post(
     *     path="/admin/faqs-sections/{id}",
     *     summary="Update FaqsSection",
     *      @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID of the FaqsSection to update",
     *         required=true,
     *     ),
     *     security={{ "bearerAuth": {} }},
     *    tags={"Admin", "Admin - FaqsSections"},
     *     @OA\RequestBody(
     *         required=true,
     *         description="update FaqsSection",
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                required={"name_ar","name_en","type","_method"},
     *                 @OA\Property(property="_method", type="string", example="PUT"),
     *                 @OA\Property(property="name_ar", type="string", example="قسم جديد"),
     *                 @OA\Property(property="name_en", type="string", example="new section"),
     *                 @OA\Property(property="type", type="string", example="FAQS OR HELP_CENTER"),
     *                 @OA\Property(
     *                     property="image_ar",
     *                     type="string",
     *                     format="binary",
     *                     description="Image file to upload in Ar mode"
     *                 ),
     *                 @OA\Property(
     *                     property="image_en",
     *                     type="string",
     *                     format="binary",
     *                     description="Image file to upload in En mode"
     *                 ),
     *                  )
     *         ),
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="updated FaqsSection object",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="{updated FaqsSection object}")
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

    public function update(FaqsSection $section, UpdateFaqsSectionRequest $request)
    {
        $data = [
            'name' => [
                'ar' => $request->name_en,
                'en' => $request->name_ar,
            ],
            'type' => $request->type,
        ];
        if ($request->hasFile('image_ar')) {
            $data['image']['ar'] = $request->file('image_ar')->storePublicly('faqs-sections/ar', 'public');
            if (Storage::exists('public/' . $section->getTranslation('image', 'ar'))) {
                Storage::delete('public/' . $section->getTranslation('image', 'ar'));
            }
        }
        if ($request->hasFile('image_en')) {
            $data['image']['en'] = $request->file('image_en')->storePublicly('faqs-sections/en', 'public');
            if (Storage::exists('public/' . $section->getTranslation('image', 'en'))) {
                Storage::delete('public/' . $section->getTranslation('image', 'en'));
            }
        }
        $section->update($data);
        return success($section);
    }

    /**
     * @OA\Delete(
     *     path="/admin/faqs-sections/{id}",
     *     summary="Delete a FaqsSection",
     *    tags={"Admin", "Admin - FaqsSections"},
     *     security={{ "bearerAuth": {} }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID of the FaqsSection to delete",
     *         required=true,
     *     ),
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
    public function destroy(FaqsSection $section)
    {
        $section->delete();
        return success();
    }

}
