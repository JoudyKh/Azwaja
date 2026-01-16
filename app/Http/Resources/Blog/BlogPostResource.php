<?php

namespace App\Http\Resources\Blog;

use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BlogPostResource extends JsonResource
{


    public static  $withRelated = true;

    // public function withRelated($value = true)
    // {
    //     $this->withRelated = $value;
    //     return $this;
    // }

    /**
     * Transform the resource into an array.
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public static function collection($data)
    {
        /*
        This simply checks if the given data is and instance of Laravel's paginator classes
         and if it is,
        it just modifies the underlying collection and returns the same paginator instance
        */
        if (is_a($data, \Illuminate\Pagination\AbstractPaginator::class)) {
            $data->setCollection(
                $data->getCollection()->map(function ($listing) {
                    return new static($listing);
                })
            );
            return $data;
        }

        return parent::collection($data);
    }

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = [
            'id' => $this->id,
            'title' => $this->title,
            'content' => $this->content,
            'image' => $this->image,
            'lang' => $this->lang,
            'is_special'=> $this->is_special,
            'tags' => $this->tags->map(function ($tag) {
                return [
                    'id' => $tag->id,
                    'name' => $tag->name,
                    'slug' => $tag->slug,
                    'lang' => $tag->lang,
                    'type'=>$tag->type

                ];
            }),
            'section_id' => $this->blog_section_id,
        ];
        if (BlogPostResource::$withRelated) {
        
            $tagsIds = $this->tags->map(function ($tag) {
                return $tag->id;
            });
            $filters['tag_ids'] =  $tagsIds;
            $data['related_posts'] = BlogPost::getBlogPosts( $filters)->
            where('id', '!=', $this->id)
            ->latest()->take(10)->get();
            
        }
        return $data;
    }
}
