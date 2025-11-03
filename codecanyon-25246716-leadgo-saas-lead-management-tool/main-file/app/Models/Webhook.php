<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Webhook extends Model
{
    protected $fillable = [
        'module',
        'url',
        'method',
        'created_by',
    ];

    public static function module()
    {
        $webmodule = [
            'New Lead' => 'New Lead',
            'New Deal' => 'New Deal',
            'New Estimate' => 'New Estimate',
            'Lead to Deal Conversion' => 'Lead to Deal Conversion',
            'New Contract' => 'New Contract',
            'New Payment' => 'New Payment',
            'New Invoice' => 'New Invoice',
            'Invoice Status Updated' => 'Invoice Status Updated',
        ];
        return $webmodule;
    }

    public static function method()
    {
        $method = [
            'POST' => 'POST',
            'GET'  => 'GET',
        ];
        return $method;
    }
}
