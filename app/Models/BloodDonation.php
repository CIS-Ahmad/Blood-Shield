<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BloodDonation extends Model
{
    protected $table = 'Blood_Donation';

    protected $primaryKey = 'Counter_ID';

    public $timestamps = false;

    protected $fillable = [
        'ID',
        'Donate_Date',
        'Status',
        'Expired_Date',
        'Admin_ID',
    ];
    public function person()
    {
        return $this->belongsTo(Person::class, 'ID', 'ID');
    }
    
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'Admin_ID', 'Admin_ID');
    }
}