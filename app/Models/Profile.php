<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Profile extends Model
{
     //
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'address', 'country', 'state', 'avatar', 'city', 'pincode', 'mobile', 'user_id'
   ];

    public function users(){
       return $this->belongsTo(User::class, 'id');
   }
}
