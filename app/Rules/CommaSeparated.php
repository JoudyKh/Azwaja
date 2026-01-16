<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class CommaSeparated implements Rule
{
    protected $allowedFeatures;

    public function __construct(array $allowedFeatures)
    {
        $this->allowedFeatures = $allowedFeatures;
    }

    public function passes($attribute, $value)
    {
        // Split the input by commas and check each feature
        $features = explode(',', $value);
        foreach ($features as $feature) {
            if (!in_array(trim($feature), $this->allowedFeatures)) {
                return false; // If any feature is not allowed, validation fails
            }
        }
        return true;
    }

    public function message()
    {
        return 'The :attribute field contains invalid features. Allowed values are: ' . implode(', ', $this->allowedFeatures);
    }
}
