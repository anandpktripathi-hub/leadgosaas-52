<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserVerify extends Model
{
    use HasFactory;

    public $table = "verify_users";

    /**
     * Write code on Method
     *
     * @return response()
     */
    protected $fillable = [
        'token',
        'user_id',
    ];

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function user()
    {
        return $this->belongsTo('App\user');
    }
}
