<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Person extends Model
{
    protected $table = 'Person';

    protected $primaryKey = 'ID';

    public $timestamps = false;

    protected $fillable = [
        'Full_Name',
        'TypeID',
        'Phone',
        'Email',
    ];

    public function bloodType()
    {
        return $this->belongsTo(BloodType::class, 'TypeID', 'TypeID');
    }

    public function bloodDonations()
    {
        return $this->hasMany(BloodDonation::class, 'ID', 'ID');
    }
}