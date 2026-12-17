<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BloodRequest extends Model
{
    protected $table = 'Blood_Req';

    protected $primaryKey = 'Counter_ID';

    public $timestamps = false;

    protected $fillable = [
        'TypeID',
        'Amount',
        'Req_Date',
        'Admin_ID',
    ];

    public function bloodType()
    {
        return $this->belongsTo(BloodType::class, 'TypeID', 'TypeID');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'Admin_ID', 'Admin_ID');
    }
}