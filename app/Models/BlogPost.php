<?php

namespace App\Models;

use App\Http\Resources\Blog\BlogPostResource;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;
use App\Models\Tags;

class BlogPost extends Model
{
    use HasFactory, SoftDeletes;

    // protected function asJson($value): bool|string
    // {
    //     return json_encode($value, JSON_UNESCAPED_UNICODE);
    // }

    // public $translatable = ['title', 'content', 'meta_tags','image','is_special'];

    protected $casts = [
        'created_at' => 'date:Y-m-d',
        'updated_at' => 'date:Y-m-d h:i a',
    ];
    protected $fillable = [
        'title',
        'content',
        'image',
        'meta_tags',
        'blog_section_id',
        'lang',
        'is_special'
    ];


    public static function getBlogPosts($filters)
    {
       
        $query = self::query();
        if (!empty($filters['section_id'])) {
            $query = self::where('blog_section_id', $filters['section_id']);
        }

        if (!empty($filters['tag_ids'])) {
            
            $query->whereHas('tags', function ($q) use ($filters) {
                $q->whereIn('tags.id', $filters['tag_ids']);
            });
        }else if(!empty($filters["tag"])){
          
            if ($query->where("title", "like", '%' . $filters["tag"] . '%')->exists()) {
                $query->where("title", "like", '%' . $filters["tag"] . '%');
            } else {
                $query->whereHas('tags', function ($q) use ($filters) {
                    $q->where('name', 'like', '%' . $filters['tag'] . '%');
                });
            }
        }

        if (!empty($filters['lang'])) {
            $query->where('lang', $filters['lang']);
        }

        return $query;

    }

    public function relatedPosts($request)
    {
        $metaTags = explode(',', $this->meta_tags);
        $relatedPosts = $this->where(function ($query) use ($metaTags) {
            foreach ($metaTags as $tag) {
                $query->orWhere('meta_tags', 'like', '%' . trim($tag) . '%');
            }
        })->where('id', '!=', $this->id)->limit(7)->get();
        if (!str_contains($request->url(), needle: 'admin')) {
            $relatedPosts = BlogPostResource::collection($relatedPosts);
        }
        return $relatedPosts;
    }


    public function tags()
    {
        return $this->belongsToMany(Tags::class, 'post_tag', 'post_id', 'tag_id');
    }

}
