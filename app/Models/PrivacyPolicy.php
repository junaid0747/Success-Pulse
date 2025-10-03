<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrivacyPolicy extends Model
{
    protected $fillable = [
        'term_and_condition_heading_one',
        'term_and_condition_description_one',
        'term_and_condition_heading_two',
        'term_and_condition_description_two',
        'term_and_condition_heading_three',
        'term_and_condition_description_three',
        'privacy_policy_heading_one',
        'privacy_policy_description_one',
        'privacy_policy_heading_two',
        'privacy_policy_description_two',
        'privacy_policy_heading_three',
        'privacy_policy_description_three',
    ];
}
