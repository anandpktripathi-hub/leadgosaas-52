<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = [
        'name',
        'monthly_price',
        'annual_price',
        'status',
        'trial_days',
        'max_users',
        'max_clients',
        'max_deals',
        'company_storage',
        'enable_chatgpt',
        'description',
        'image',
    ];

       public function arrDuration()
       {
           return [
               'lifetime' => __('lifetime'),
               'Month' => __('Per Month'),
               'Year' => __('Per Year'),
           ];   
       }
}
