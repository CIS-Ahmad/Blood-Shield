<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $table = 'Admin';

    protected $primaryKey = 'Admin_ID';

    public $timestamps = false;

    protected $fillable = [
        'Full_Name',
        'Username',
        'Email',
        'Password',
    ];

    protected $hidden = [
        'Password',
    ];
    
    public function bloodRequests()
    {
        return $this->hasMany(BloodRequest::class, 'Admin_ID', 'Admin_ID');
    }

    public function bloodDonations()
    {
        return $this->hasMany(BloodDonation::class, 'Admin_ID', 'Admin_ID');
    }

    public function isMainAdmin(): bool
    {
        return $this->Username === 'admin';
    }
}
