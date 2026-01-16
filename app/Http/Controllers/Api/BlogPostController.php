<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BlogPost\CreateBlogPostRequest;
use App\Http\Requests\BlogPost\UpdateBlogPostRequest;
use App\Http\Resources\Blog\BlogPostResource;
use App\Models\BlogPost;
use App\Models\BlogSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Tags;
use Symfony\Component\Console\Input\Input;

class BlogPostController extends Controller
{
    /**
     *
     * @OA\Get (
     *    path="/admin/blog/sections/{sectionId}/posts",
     *    summary="Get a list of blog posts",
     *    @OA\Parameter(
     *         name="sectionId",
     *         in="path",
     *         description="ID of the BlogSection ",
     *         required=true,
     *     ),
     *    tags={"Admin", "Admin - BlogSections - Posts"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function index( Request $request)
    
    {

        if($request->has('title')){
            $post = BlogPost::where('title', 'like', '%' . $request->title . '%')->first();

            if (! $post) {
                return response()->json(['message' => 'Post not found'], 404);
            }

        $post = BlogPostResource::make($post);
        return $post;
        }
        $tagIds = null;

        if ($request->has('tags')) {
            
            $rawTags = $request->input('tags');
    
            if (!empty($rawTags) && preg_match('/^(\d+,)*\d+$/', $rawTags)) {
                $tagIds = array_map('intval', explode(',', $rawTags));
            }
        }
    
        $filters = [
            'tag_ids' => $tagIds,
            'tag' => $request->tags, 
            'lang'    => $request->input('lang'),
            'section_id' => $request->input('section_id')
        ];
        $posts = [];
        BlogPostResource::$withRelated = false;
        $query = BlogPost::getBlogPosts( $filters);
        
        if($query != null){
        
        $posts=  $query->paginate(config('app.pagination_limit'));
        }

            return BlogPostResource::collection($posts);    
    
        // return success(BlogPostResource::collection($posts));

        //      if (!str_contains($request->url(), 'admin')) {
        //         $posts = BlogPostResource::collection($posts);
        //    }
    }

    /**
     *
     * @OA\Get(
     *    path="/admin/blog/sections/{sectionId}/posts/{postId}",
     *     summary="Get BlogPost By id ",
     *      @OA\Parameter(
     *         name="sectionId",
     *         in="path",
     *         description="ID of the BlogSection ",
     *         required=true,
     *     ),
     *     @OA\Parameter(
     *         name="postId",
     *         in="path",
     *         description="ID of the Post to retrieve",
     *         required=true,
     *     ),
     *    tags={"Admin", "Admin - BlogSections - Posts"},
     *    security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */

    public function show(BlogPost $post, Request $request)
    {
        // $post['related_posts'] = $post->relatedPosts($request);
        // if (!str_contains($request->url(), 'admin')) {
        $post = BlogPostResource::make($post);
        //   }
        // $post = BlogPostResource::make(parameters: $post);

        return success($post);
    }

    public function show2(Request $request)
    {
        // $post['related_posts'] = $post->relatedPosts($request);
        // if (!str_contains($request->url(), 'admin')) {
            $post = BlogPost::where('title', 'like', '%' . $request->title . '%')->first();

        $post = BlogPostResource::make($post);

        //   }
        // $post = BlogPostResource::make(parameters: $post);

        return success($post);
    }

    /**
     * @OA\Post(
     *    path="/admin/blog/sections/{sectionId}/posts",
     *    summary="Register a new BlogPost",
     *    @OA\Parameter(
     *         name="sectionId",
     *         in="path",
     *         description="ID of the BlogSection",
     *         required=true
     *     ),
     *    security={{"bearerAuth": {}}},
     *    tags={"Admin", "Admin - BlogSections - Posts"},
     *    @OA\RequestBody(
     *        required=true,
     *        description="Add new BlogPost",
     *        @OA\MediaType(
     *            mediaType="multipart/form-data",
     *            @OA\Schema(
     *                required={"title_ar","title_en","content_ar","content_en","meta_tags_ar","meta_tags_en","image_ar","image_en"},
     *                @OA\Property(property="title_ar", type="string", example="مقال جديد"),
     *                @OA\Property(property="title_en", type="string", example="new article"),
     *                @OA\Property(property="is_special", type="boolean", example="1"),
     *                @OA\Property(property="content_ar", type="string", example="نص تجريبي"),
     *                @OA\Property(property="content_en", type="string", example="some lorem upsom"),
     *                @OA\Property(property="meta_tags_ar", type="string", example="تقنية,نصائح.. ( فاصلة بين كل عنصر )"),
     *                @OA\Property(property="meta_tags_en", type="string", example="tech,advices.. ( as comma separated)"),
     *                @OA\Property(
     *                    property="image_ar",
     *                    type="string",
     *                    format="binary",
     *                    description="Image file to upload in Arabic mode"
     *                ),
     *                @OA\Property(
     *                    property="image_en",
     *                    type="string",
     *                    format="binary",
     *                    description="Image file to upload in English mode"
     *                )
     *             )
     *         )
     *     ),
     *    @OA\Response(
     *        response=200,
     *        description="new BlogPost object",
     *        @OA\JsonContent(
     *            @OA\Property(property="message", type="string", example="{new BlogPost object}")
     *        )
     *    ),
     *    @OA\Response(
     *        response=422,
     *        description="Validation error",
     *        @OA\JsonContent(
     *            @OA\Property(property="message", type="string", example="The given data was invalid"),
     *            @OA\Property(property="errors", type="object", example={"name": {"The name field is required."}})
     *        )
     *    )
     * )
     */

    public function store(CreateBlogPostRequest $request, BlogSection $section)
    {


        // foreach ($request->tags as $tagData) {
        //     $slug = "slugdata";
        //     if($request->lan == 'ar'){
        //         $slug = $this->arabicSlug($tagData['name']);

        //     }else{
        //         $slug = Str::slug(title: $tagData['name']);
        //     }



        //     // Find tag by slug or create if not exists
        //     $tag = Tags::firstOrCreate(
        //         ['name' => $tagData['name'],],
        //         [
        //             'name' => $tagData['name'],
        //             'type' => $tagData['type'],
        //             'slug' => $slug,
        //             'lan' => $request->lan
        //         ]
        //     );

        //     $tagIds[] = $tag->id;
        // }
        $data = [
            'image' => $request->file('image')->storePublicly('blog-posts', 'public'),
            'title' => $request->title,
            'content' => $request->content,
            'lang' => $request->lan,
            'is_special' => is_string($request->is_special) ? 0 : 1,
            'blog_section_id' => $request->section_id
        ];


        $post = BlogPost::create($data); 
        // $post = $section->posts()->create($data);

        $post->tags()->attach($this->storeTag($request->tags, $request->lan));


        return success($post);
    }

    /**
     * @OA\Post(
     *    path="/admin/blog/sections/{sectionId}/posts/{postId}",
     *     summary="Update BlogPost",
     *     @OA\Parameter(
     *         name="postId",
     *         in="path",
     *         description="ID of the Post to update",
     *         required=true,
     *     ),
     *     @OA\Parameter(
     *         name="sectionId",
     *         in="path",
     *         description="ID of the BlogSection ",
     *         required=true,
     *     ),
     *     security={{ "bearerAuth": {} }},
     *    tags={"Admin", "Admin - BlogSections - Posts"},
     *     @OA\RequestBody(
     *         required=true,
     *         description="Update BlogPost",
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *              required={"title_ar","title_en","content_ar","content_ar","content_en","meta_tags_ar","meta_tags_en"},
     *                 @OA\Property(property="title_ar", type="string", example="مقال جديد"),
     *                 @OA\Property(property="title_en", type="string", example="new article"),
     *                 @OA\Property(property="content_ar", type="string", example="نص تجريبي "),
     *                 @OA\Property(property="content_en", type="string", example="some lorem upsom"),
     *                 @OA\Property(property="is_special", type="boolean", example="1"),
     *                 @OA\Property(property="meta_tags_ar", type="string", example="تقنية,نصائح.. ( فاصلة بين كل عنصر ) "),
     *                 @OA\Property(property="meta_tags_en", type="string", example="tech,advices.. ( as comma seprated) "),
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
     * ),
     *         ),
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="updated BlogPost object",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="{updated BlogPost object}")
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

    public function update(BlogPost $post, UpdateBlogPostRequest $request)
    {


        $data = [

            'title' => $request->title,
            'content' => $request->content,
            'lang' => $request->lan,
            'is_special' => is_string($request->is_special) ? 0 : 1, 
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->storePublicly('blog-posts', 'public');
            if (Storage::exists('public/' . $post->image)) {
                Storage::delete('public/' . $post->image);
            }
        }

        $post->update($data);

        

        $post->tags()->sync($this->storeTag($request->tags, $request->lan));

        return success($post);
    }

    /**
     * @OA\Delete(
     *    path="/admin/blog/sections/{sectionId}/posts/{postId}",
     *     summary="Delete a BlogPost",
     *    tags={"Admin", "Admin - BlogSections - Posts"},
     *     security={{ "bearerAuth": {} }},
     *     @OA\Parameter(
     *         name="postId",
     *         in="path",
     *         description="ID of the BlogPost to delete",
     *         required=true,
     *     ),
     *     @OA\Parameter(
     *         name="sectionId",
     *         in="path",
     *         description="ID of the BlogPostSection",
     *         required=true,
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="BlogPost deleted successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true)
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="BlogPost not found"
     *     )
     * )
     */
    public function destroy(BlogPost $post)
    {
        $post->delete();
        return success();
    }




    function arabicSlug($string)
    {
        // Replace spaces and underscores with hyphens
        $slug = preg_replace('/[\s_]+/', '-', $string);

        // Remove unwanted characters except Arabic letters, numbers, and hyphens
        $slug = preg_replace('/[^\p{Arabic}\p{N}\-]+/u', '', $slug);

        return mb_strtolower($slug);
    }

    function storeTag($tags, $lan)
    {

        if ($tags) {
            foreach ($tags as $tagData) {
                $slug = "slugdata";
                if ($lan == 'ar') {
                    $slug = $this->arabicSlug($tagData['name']);

                } else {
                    $slug = Str::slug(title: $tagData['name']);
                }

                // Find tag by slug or create if not exists
                $tag = Tags::firstOrCreate(
                    ['name' => $tagData['name'],'type' => $tagData['type']],
                    [
                        'name' => $tagData['name'],
                        'type' => $tagData['type'],
                        'slug' => $slug,
                        'lang' => $lan
                    ]
                );

                $tagIds[] = $tag->id;
            }
            return $tagIds;

        }
        return [];



    }


}
