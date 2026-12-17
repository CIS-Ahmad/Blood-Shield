<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BloodType extends Model
{
    protected $table = 'Blood_Type';

    protected $primaryKey = 'TypeID';

    public $timestamps = false;

    protected $fillable = [
        'Type',
    ];
    
    public function persons()
    {
        return $this->hasMany(Person::class, 'TypeID', 'TypeID');
    }

    public function bloodRequests()
    {
        return $this->hasMany(BloodRequest::class, 'TypeID', 'TypeID');
    }

}