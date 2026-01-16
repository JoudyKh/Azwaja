<?php

namespace App\Http\Resources\Package;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserPackageResource extends JsonResource
{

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

        $user = auth('sanctum')->user();

        return [
        
            'id' => $this->id,
            'name' => $this->name,
            'image' => $this->image,
            'features' => $this->features,
            'duration' => $this->duration,
            'messages_count'=>$this->messages_count,
            'old_price' => $this->old_price,
            'new_price' => $this->new_price,
            'valid_until' => $this->pivot->active_until,

            'user_package_id' => $this->pivot->id,
            'remaining_messages' =>$this->pivot->messages_count - $this->pivot->used_messages
             
        ];
    }
}
