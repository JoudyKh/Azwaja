<?php

namespace App\Exports;

use App\Constants\Constants;
use App\Models\Role;
use App\Models\User;
use App\Models\DropdownListItem;
use App\Services\UserService;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UserExport implements FromCollection, WithHeadings
{
    protected $request;
    protected UserService $userService;
    public function __construct($request, UserService $userService)
    {
        $this->request = $request;
        $this->userService = $userService;
    }
    /**
     * Return the collection of data for export.
     *
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $userRoleId = Role::where('name', Constants::USER_ROLE)->value('id');

        // Fetch users with related data
        $users = User::where('role_id', $userRoleId)
        ->with([
            'country:id,name',
            'nationality:id,name',
            'city:id,name',
            'marriageStatus:id,name',
            'socialStatus:id,name',
            'skinColor:id,name',
            'physiqueStatus:id,name',
            'religiosityStatus:id,name',
            'prayerStatus:id,name',
            'smokingStatus:id,name',
            'beardStatus:id,name',
            'hijabStatus:id,name',
            'educationalLevel:id,name',
            'financialStatus:id,name',
            'employmentStatus:id,name',
            'job:id,name',
            'monthlyIncomeRange:id,name',
            'healthStatus:id,name',
            // Add other relationships as needed
        ])->orderBy('id', 'DESC');
        $this->userService->filterUsersByPrivileges($users);
        $this->userService->filterUsersByRequest($this->request, $users);
        $users = $users->get();

        // Transform users to include readable fields
        $exportData = $users->map(function ($user) {
            return [
                'username' => $user->username,
                'email' => $user->email,
                'country' => $this->getDropdownName($user->country_id),
                'city' => $this->getDropdownName($user->city_id),
                'nationality' => $this->getDropdownName($user->nationality_id),
                'marriage_status' => $this->getDropdownName($user->marriage_status_id),
                'social_status' => $this->getDropdownName($user->social_status_id),
                'age' => $user->age,
                'children' => $user->children,
                'weight' => $user->weight,
                'height' => $user->height,
                'skin_color' => $this->getDropdownName($user->skin_color_id),
                'physique_status' => $this->getDropdownName($user->physique_status_id),
                'religiosity_status' => $this->getDropdownName($user->religiosity_status_id),
                'prayer_status' => $this->getDropdownName($user->prayer_status_id),
                'smoking_status' => $this->getDropdownName($user->smoking_status_id),
                'beard_status' => $this->getDropdownName($user->beard_status_id),
                'hijab_status' => $this->getDropdownName($user->hijab_status_id),
                'educational_level' => $this->getDropdownName($user->educational_level_id),
                'financial_status' => $this->getDropdownName($user->financial_status_id),
                'employment_status' => $this->getDropdownName($user->employment_status_id),
                'job' => $this->getDropdownName($user->job_id),
                'monthly_income_range' => $this->getDropdownName($user->monthly_income_range_id),
                'health_status' => $this->getDropdownName($user->health_status_id),
                'own_props' => $user->own_props,
                'future_wife_props' => $user->future_wife_props,
                'name' => $user->name,
                'phone_number' => $user->phone_number,
                'gender' => $user->gender === 'MALE' ? 'ذكر' : ($user->gender === 'FEMALE' ? 'أنثى' : 'غير محدد'),
                'facebook' => $user->facebook,
                'instagram' => $user->instagram,
                'twitter' => $user->twitter,
                'tiktok' => $user->tiktok,
            ];
        });

        return collect($exportData);
    }

    /**
     * Return the headers for the export file.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'اسم المستخدم',
            'البريد الإلكتروني',
            'البلد',
            'المدينة',
            'الجنسية',
            'نوع الزواج',
            'الحالة العائلية',
            'العمر',
            'عدد الأطفال',
            'الوزن',
            'الطول',
            'لون البشرة',
            'بنية الجسم',
            'التدين',
            'الصلاة',
            'التدخين',
            'اللحية',
            'الحجاب',
            'مستوى التعليم',
            'الحالة المالية',
            'مجال العمل',
            'عنوان الوظيفة',
            'الدخل الشهري',
            'الحالة الصحية',
            'نبذة',
            'مواصفات الشريك',
            'الاسم الكامل',
            'رقم الهاتف',
            'الجنس',
            'رابط حساب فيسبوك',
            'رابط حساب انستاغرام',
            'رابط حساب تويتر',
            'رابط حساب تيك توك',
        ];
    }

    /**
     * Helper function to retrieve the display name from dropdown items.
     *
     * @param int|null $id
     * @return string|null
     */
    protected function getDropdownName($id)
    {
        if (!$id) return null;
    
        $dropdownItem = DropdownListItem::find($id);
    
        // If `name` is a string, return it directly
        if ($dropdownItem) {
            return is_array($dropdownItem->name) 
                ? ($dropdownItem->name['ar'] ?? $dropdownItem->name['en'])
                : $dropdownItem->name; // Assume it's a simple string
        }
    
        return null;
    }
    
}
