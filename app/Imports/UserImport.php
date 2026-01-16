<?php

namespace App\Imports;

use App\Constants\Constants;
use App\Constants\DropdownConstants;
use App\Models\DropdownList;
use App\Models\DropdownListItem;
use App\Models\Role;
use App\Models\User;
use App\Traits\HandlesValidationErrorsTrait;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\Importable;

class UserImport implements ToCollection, WithChunkReading
{
    use HandlesValidationErrorsTrait, SkipsFailures, Importable;

    protected $chunkSize = 1000;

    /**
     * Process each chunk of imported rows.
     *
     * @param Collection $rows
     */
    public function collection(Collection $rows)
    {
        DB::transaction(function () use ($rows) {
            $roleId = Role::where('name', Constants::USER_ROLE)->first()->id;

            foreach ($rows as $index => $row) {
                // Skip the header row
                if ($index === 0) {
                    continue;
                }

                $validator = Validator::make($row->toArray(), $this->rules(), $this->customValidationMessages());

                if ($validator->fails()) {  
                    // Capture the validation errors  
                    $errors = $validator->errors()->all();  

                    // Format error messages to include row index  
                    $formattedErrors = [];  
                    foreach ($errors as $error) {  
                        $formattedErrors[] = "في السطر " . ($index + 1) . ": " . $error; // +1 for 1-based index  
                    }  

                    // Throw a response with formatted errors  
                    throw new HttpResponseException(response()->json(  
                        [  
                            'message' => $formattedErrors[0] . ((count($formattedErrors) > 1)  
                                ? __('messages.more_errors', ['number' => count($formattedErrors) - 1]) : ''),  
                            'errors' => $formattedErrors,  
                        ],  
                        422  
                    ));  
                }   

                // Convert dropdown values to IDs
                $countryId = $this->getDropdownItemIdByValue(DropdownConstants::COUNTRIES, $row[2]);
                $cityId = $this->getDropdownItemIdByValue(DropdownConstants::CITIES, $row[3]);
                $nationalityId = $this->getDropdownItemIdByValue(DropdownConstants::NATIONALITIES, $row[4]);
                $marriageStatusId = $this->getDropdownItemIdByValue(DropdownConstants::MARRIAGE_STATUSES, $row[5]);
                $socialStatusId = $this->getDropdownItemIdByValue(DropdownConstants::SOCIALS_STATUSES, $row[6]);
                $skinColorId = $this->getDropdownItemIdByValue(DropdownConstants::SKIN_COLORS, $row[11]);
                $physiqueStatusId = $this->getDropdownItemIdByValue(DropdownConstants::PHYSIQUES_STATUSES, $row[12]);
                $religiosityStatusId = $this->getDropdownItemIdByValue(DropdownConstants::RELIGIOSITY_STATUSES, $row[13]);
                $prayerStatusId = $this->getDropdownItemIdByValue(DropdownConstants::PRAYER_STATUSES, $row[14]);
                $smokingStatusId = $this->getDropdownItemIdByValue(DropdownConstants::SMOKING_STATUSES, $row[15]);
                $beardStatusId = $row[28] === Constants::MALE_GENDER ? $this->getDropdownItemIdByValue(DropdownConstants::BEARD_STATUSES, $row[16]) : null;
                $hijabStatusId = $row[28] === Constants::FEMALE_GENDER ? $this->getDropdownItemIdByValue(DropdownConstants::HIJAB_STATUSES, $row[17]) : null;
                $educationalLevelId = $this->getDropdownItemIdByValue(DropdownConstants::EDUCATION_LEVELS, $row[18]);
                $financialStatusId = $this->getDropdownItemIdByValue(DropdownConstants::FINANCIAL_STATUSES, $row[19]);
                $employmentStatusId = $this->getDropdownItemIdByValue(DropdownConstants::EMPLOYMENT_STATUSES, $row[20]);
                $jobId = $this->getDropdownItemIdByValue(DropdownConstants::JOBS, $row[21]);
                $monthlyIncomeRangeId = $this->getDropdownItemIdByValue(DropdownConstants::MONTHLY_INCOME_RANGES, $row[22]);
                $healthStatusId = $this->getDropdownItemIdByValue(DropdownConstants::HEALTHS_STATUSES, $row[23]);

                // Build user data
                $userData = [
                    'username' => $row[0],
                    'email' => $row[1],
                    'country_id' => $countryId,
                    'city_id' => $cityId,
                    'nationality_id' => $nationalityId,
                    'marriage_status_id' => $marriageStatusId,
                    'social_status_id' => $socialStatusId,
                    'age' => $row[7],
                    'children' => $row[8],
                    'weight' => $row[9],
                    'height' => $row[10],
                    'skin_color_id' => $skinColorId,
                    'physique_status_id' => $physiqueStatusId,
                    'religiosity_status_id' => $religiosityStatusId,
                    'prayer_status_id' => $prayerStatusId,
                    'smoking_status_id' => $smokingStatusId,
                    'beard_status_id' => $beardStatusId,
                    'hijab_status_id' => $hijabStatusId,
                    'educational_level_id' => $educationalLevelId,
                    'financial_status_id' => $financialStatusId,
                    'employment_status_id' => $employmentStatusId,
                    'job_id' => $jobId,
                    'monthly_income_range_id' => $monthlyIncomeRangeId,
                    'health_status_id' => $healthStatusId,
                    'own_props' => $row[24],
                    'future_wife_props' => $row[25],
                    'name' => $row[26],
                    'phone_number' => $row[27],
                    'gender' => $row[28],
                    'password' => Hash::make($row[29]),
                    'role_id' => $roleId,
                    'facebook' => $row[30] ?? null,
                    'instagram' => $row[31] ?? null,
                    'twitter' => $row[32] ?? null,
                    'tiktok' => $row[33] ?? null,
                    'avatar_id' => ($row[28] === Constants::FEMALE_GENDER) ? '1' : '5',
                ];

              

                // Create the user
                $user = User::create($userData);
                $user->settings()->create();
            }
        });
    }

    /**
     * Define the validation rules.
     *
     * @return array
     */
    private function rules(): array
    {
        return [
            '0' => 'required|string|max:255|unique:users,username',
            '1' => 'required|email|max:255|unique:users,email',
            '2' => 'required|string',
            '3' => 'required|string',
            '4' => 'required|string',
            '5' => 'required|string',
            '6' => 'required|string',
            '7' => 'required|integer|min:0',
            '8' => 'required|integer|min:0',
            '9' => 'required|numeric|min:0',
            '10' => 'required|numeric|min:0',
            '11' => 'required|string',
            '12' => 'required|string',
            '13' => 'required|string',
            '14' => 'required|string',
            '15' => 'required|string',
            '16' => 'nullable|string|required_if:28,MALE',
            '17' => 'nullable|string|required_if:28,FEMALE',
            '18' => 'required|string',
            '19' => 'required|string',
            '20' => 'required|string',
            '21' => 'required|string',
            '22' => 'required',
            '23' => 'required|string',
            '24' => 'required|string',
            '25' => 'required|string',
            '26' => 'required|string|max:255',
            '27' => 'required|max:255',
            '28' => 'required|string|in:MALE,FEMALE',
            '29' => 'required|string|min:8',
            '30' => 'nullable|url',
            '31' => 'nullable|url',
            '32' => 'nullable|url',
            '33' => 'nullable|url',
        ];
    }

    /**
     * Define custom validation messages.
     *
     * @return array
     */
    private function customValidationMessages(): array
    {
        return [
            '0.required' => __('validation.required', ['attribute' => 'اسم المستخدم']),
            '0.unique' => __('validation.unique', ['attribute' => 'اسم المستخدم']),
            '1.required' => __('validation.required', ['attribute' => 'البريد الإلكتروني']),
            '1.unique' => __('validation.unique', ['attribute' => 'البريد الإلكتروني']),
            '1.email' => __('validation.email', ['attribute' => 'البريد الإلكتروني']),
            '2.required' => __('validation.required', ['attribute' => 'البلد']),
            '3.required' => __('validation.required', ['attribute' => 'المدينة']),
            '4.required' => __('validation.required', ['attribute' => 'الجنسية']),
            '5.required' => __('validation.required', ['attribute' => 'نوع الزواج']),
            '6.required' => __('validation.required', ['attribute' => 'الحالة العائلية']),
            '7.required' => __('validation.required', ['attribute' => 'العمر']),
            '7.integer' => __('validation.integer', ['attribute' => 'العمر']),
            '7.min' => __('validation.min', ['attribute' => 'العمر']),
            '8.required' => __('validation.required', ['attribute' => 'عدد الأطفال']),
            '8.integer' => __('validation.integer', ['attribute' => 'عدد الأطفال']),
            '8.min' => __('validation.min', ['attribute' => 'عدد الأطفال']),
            '9.required' => __('validation.required', ['attribute' => 'الوزن']),
            '9.numeric' => __('validation.numeric', ['attribute' => 'الوزن']),
            '9.min' => __('validation.min', ['attribute' => 'الوزن']),
            '10.required' => __('validation.required', ['attribute' => 'الطول']),
            '10.numeric' => __('validation.numeric', ['attribute' => 'الطول']),
            '10.min' => __('validation.min', ['attribute' => 'الطول']),
            '11.required' => __('validation.required', ['attribute' => 'لون البشرة']),
            '12.required' => __('validation.required', ['attribute' => 'بنية الجسم']),
            '13.required' => __('validation.required', ['attribute' => 'التدين']),
            '14.required' => __('validation.required', ['attribute' => 'الصلاة']),
            '15.required' => __('validation.required', ['attribute' => 'التدخين']),
            '16.required_if' => __('validation.required_if', ['attribute' => 'اللحية', 'value' => 'MALE']),
            '17.required_if' => __('validation.required_if', ['attribute' => 'الحجاب', 'value' => 'FEMALE']),
            '18.required' => __('validation.required', ['attribute' => 'مستوى التعليم']),
            '19.required' => __('validation.required', ['attribute' => 'الحالة المالية']),
            '20.required' => __('validation.required', ['attribute' => 'مجال العمل']),
            '21.required' => __('validation.required', ['attribute' => 'عنوان الوظيفة']),
            '22.required' => __('validation.required', ['attribute' => 'الدخل الشهري']),
            '23.required' => __('validation.required', ['attribute' => 'الحالة الصحية']),
            '24.required' => __('validation.required', ['attribute' => 'نبذة']),
            '25.required' => __('validation.required', ['attribute' => 'مواصفات الشريك']),
            '26.required' => __('validation.required', ['attribute' => 'الاسم الكامل']),
            '26.max' => __('validation.max.string', ['attribute' => 'الاسم الكامل']),
            '27.required' => __('validation.required', ['attribute' => 'رقم الهاتف']),
            '28.required' => __('validation.required', ['attribute' => 'الجنس']),
            '28.in' => __('validation.in', ['attribute' => 'الجنس']),
            '29.required' => __('validation.required', ['attribute' => 'كلمة المرور']),
            '29.min' => __('validation.min.string', ['attribute' => 'كلمة المرور']),
            '30.url' => __('validation.url', ['attribute' => 'رابط حساب فيسبوك']),
            '31.url' => __('validation.url', ['attribute' => 'رابط حساب انستاغرام']),
            '32.url' => __('validation.url', ['attribute' => 'رابط حساب تويتر']),
            '33.url' => __('validation.url', ['attribute' => 'رابط حساب تيك توك']),
        ];
    }

    /**
     * Get the ID of a dropdown item by its value.
     *
     * @param string $dropdownName
     * @param string $value
     * @return int
     */
    private function getDropdownItemIdByValue(string $dropdownName, string $value): int
    {
        $dropdownList = DropdownList::where('name', $dropdownName)->first();

        $dropdownItem = DropdownListItem::firstOrCreate(
            ['dropdown_list_id' => $dropdownList->id, 'name->ar' => $value],
            ['name' => ['ar' => $value, 'en' => $value], 'type' => DropdownConstants::DROPDOWN_ITEM_ALL_TYPE]
        );

        return $dropdownItem->id;
    }

    public function chunkSize(): int
    {
        return $this->chunkSize;
    }
}
