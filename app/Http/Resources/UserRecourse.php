<?php

namespace App\Http\Resources;

use App\Constants\Constants;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Routing\Route;

class UserRecourse extends JsonResource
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

        return array_merge([
            'login_details' => [
                'id' => $this->id,
                'username' => $this->username,
                'created_at' => $this->created_at,
                //todo make this line better
                'email' =>(auth('sanctum')->user()&&$this->id!=auth('sanctum')->user()->id&&auth('sanctum')->user()->role->name==Constants::USER_ROLE)?null: $this->email,
            ],
            'nationality_residence' => [
                'country' => [
                    'id' => $this->country->id,
                    'name' => $this->country->name,
                ],
                'nationality' => [
                    'id' => $this->nationality->id,
                    'name' => $this->nationality->name,
                ],
                'city' => [
                    'id' => $this->city->id,
                    'name' => $this->city->name,
                ],

            ],
            'social_status' => [
                'marriage_status' => [
                    'id' => $this->marriageStatus->id,
                    'name' => $this->marriageStatus->name,
                ],
                'social_status' => [
                    'id' => $this->socialStatus->id,
                    'name' => $this->socialStatus->name,
                ],
                'age' => $this->age,
                'children' => $this->children,
            ],
            'my_specifications' => [
                'weight' => $this->weight,
                'height' => $this->height,
                'skin_color' => [
                    'id' => $this->skinColor->id,
                    'name' => $this->skinColor->name,
                ],
                'physique_status' => [
                    'id' => $this->physiqueStatus->id,
                    'name' => $this->physiqueStatus->name,
                ],
            ],
            'religious_commitment' => [
                'religiosity_status' => [
                    'id' => $this->religiosityStatus->id,
                    'name' => $this->religiosityStatus->name,
                ],
                'prayer_status' => [
                    'id' => $this->prayerStatus->id,
                    'name' => $this->prayerStatus->name,
                ],
                'smoking_status' => [
                    'id' => $this->smokingStatus->id,
                    'name' => $this->smokingStatus->name,
                ],
                'beard_status' => $this->gender == Constants::MALE_GENDER ? [
                    'id' => $this->beardStatus->id,
                    'name' => $this->beardStatus->name,
                ] : null,
                'hijab_status' => $this->gender == Constants::FEMALE_GENDER ? [
                    'id' => $this->hijabStatus->id,
                    'name' => $this->hijabStatus->name,
                ] : null
            ],
            'study_work' => [
                'educational_level' => [
                    'id' => $this->educationalLevel->id,
                    'name' => $this->educationalLevel->name,
                ],
                'financial_status' => [
                    'id' => $this->financialStatus->id,
                    'name' => $this->financialStatus->name,
                ],
                'employment_status' => [
                    'id' => $this->employmentStatus->id,
                    'name' => $this->employmentStatus->name,
                ],
                'job' => [
                    'id' => $this->job->id,
                    'name' => $this->job->name,
                ], 'monthly_income_range' => [
                    'id' => $this->monthlyIncomeRange->id,
                    'name' => $this->monthlyIncomeRange->name,
                ],
                'health_status' => [
                    'id' => $this->healthStatus->id,
                    'name' => $this->healthStatus->name,
                ],


            ],
            'own_props' => $this->own_props,
            'future_wife_props' => $this->future_wife_props,
            'secret_data' => [
                'name' => $this->name,
                'phone_number' => $this->phone_number,
            ],
            'gender' => $this->gender,
            'images' => $this->images,
            'is_caring' => $this->is_caring,
            'is_ignoring' => $this->is_ignoring,
            'is_active' => $this->is_active,
            'is_online' => $this->is_online,
            'avatar_id'=>$this->avatar_id,
            'registered_since' => $this->registered_since,
            'last_active_at' => $this->last_seen,
            'has_profile_pic_privilege' => $this->has_profile_pic_privilege,
            'facebook'=>$this->facebook,
            'instagram'=>$this->instagram,
            'twitter'=>$this->twitter,
            'tiktok'=>$this->tiktok,
        ],
            (str_contains($request->url(), 'admin') ? ['counter_reports_count' => $this->counter_reports_count ?? 0] : []),
            ($this->pivot?['pivot_created_at'=>diffForHumans($this->pivot->created_at)]:[]),
        );
    }
}
