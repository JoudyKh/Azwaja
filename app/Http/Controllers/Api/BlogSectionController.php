<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BlogSection\CreateBlogSectionRequest;
use App\Http\Requests\BlogSection\UpdateBlogSectionRequest;
use App\Http\Resources\Blog\BlogSectionResource;
use App\Models\BlogSection;
use Illuminate\Http\Request;

class BlogSectionController extends Controller
{


    /**
     *
     * @OA\Get(
     *     path="/admin/blog/sections",
     *    summary="Get a list of blog sections",
     *    tags={"Admin", "Admin - BlogSections"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function index(Request $request)
    {
        if ($request->paginate == '0')
            $sections = BlogSection::get();

        else
            $sections = BlogSection::paginate(config('app.pagination_limit'));
        if (!str_contains($request->url(), 'admin')) {
            $sections = BlogSectionResource::collection($sections);
        }
        return success($sections);
    }

    /**
     * @OA\Get(
     *     path="/admin/blog/sections/{id}",
     *     summary="Get BlogSection By id ",
     *      @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID of the BlogSection to retrieve",
     *         required=true,
     *     ),
     *    tags={"Admin", "Admin - BlogSections"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function show(BlogSection $section, Request $request)
    {
        if (!str_contains($request->url(), 'admin')) {
            $section = BlogSectionResource::collection($section);
        }
        return success($section);
    }

    /**
     * @OA\Post(
     *     path="/admin/blog/sections",
     *     summary="Register a new BlogSection",
     *     security={{ "bearerAuth": {} }},
     *    tags={"Admin", "Admin - BlogSections"},
     *     @OA\RequestBody(
     *         required=true,
     *         description="Add new BlogSection",
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *             required={"name_ar","name_en"},
     *                 @OA\Property(property="name_ar", type="string", example="اسم القسم"),
     *                 @OA\Property(property="name_en", type="string", example="name")
     *              ),
     *         ),
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="new BlogSection object",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="{new BlogSection object}")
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
    public function store(CreateBlogSectionRequest $request)
    {
        $section = BlogSection::create([
            'name' => [
                'ar' => $request->name_ar,
                'en' => $request->name_en,
            ]
        ]);
        return success($section, 201);
    }

    /**
     * @OA\Post(
     *     path="/admin/blog/sections/{id}",
     *     summary="Update BlogSection",
     *      @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID of the BlogSection to update",
     *         required=true,
     *     ),
     *     security={{ "bearerAuth": {} }},
     *    tags={"Admin", "Admin - BlogSections"},
     *     @OA\RequestBody(
     *         required=true,
     *         description="Update BlogSection",
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *             required={"name_ar","name_en","_method"},
     *                 @OA\Property(property="_method", type="string", example="PUT"),
     *                 @OA\Property(property="name_ar", type="string", example="اسم القسم"),
     *                 @OA\Property(property="name_en", type="string", example="name")
     *             ),
     *         ),
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="updated BlogSection object",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="{updated BlogSection object}")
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
    public function update(UpdateBlogSectionRequest $request, BlogSection $section)
    {
        $section->update([
            'name' => [
                'ar' => $request->name_ar,
                'en' => $request->name_en,
            ]
        ]);
        return success($section);
    }

    /**
     * @OA\Delete(
     *     path="/admin/blog/sections/{id}",
     *     summary="Delete a BlogSection",
     *    tags={"Admin", "Admin - BlogSections"},
     *     security={{ "bearerAuth": {} }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID of the BlogSection to delete",
     *         required=true,
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="BlogSection deleted successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true)
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="BlogSection not found"
     *     )
     * )
     */
    public function destroy(BlogSection $section)
    {
        $section->delete();
        return success();
    }

}
