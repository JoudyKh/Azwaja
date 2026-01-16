<?php

namespace App\Rules;

use App\Constants\Constants;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;

class UserRoleEmail implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        
        // Query to check if the email exists and belongs to a user with the role named 'user'
        $exists = DB::table('users')
            ->join('roles', 'users.role_id', '=', 'roles.id')
            ->where('users.email', $value)
            ->whereIn('roles.name',str_contains(request()->url(), 'admin')? [Constants::ADMIN_ROLE ,Constants::SUPER_ADMIN_ROLE]:  [Constants::USER_ROLE])
            ->whereNull('users.deleted_at')
            ->exists();

        if (!$exists) {
            $fail(__('messages.email_not_found'));
        }
    }
}
