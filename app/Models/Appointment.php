<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    use HasFactory;

    protected $table = 'tblappointment';
    protected $primaryKey = 'cAppointmentID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = true;

    protected $fillable = [
        'cAppointmentID',
        'cPatientID',
        'cDoctorID',
        'dAppointmentDateTime',
        'cStatus',
        'cPurpose'
    ];

    protected $casts = [
        'dAppointmentDateTime' => 'datetime',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'cPatientID', 'cPatientID');
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'cDoctorID', 'cDoctorID');
    }

    public function medicalRecord(): BelongsTo
    {
        return $this->belongsTo(MedicalRecord::class, 'cAppointmentID', 'cAppointmentID');
    }
}