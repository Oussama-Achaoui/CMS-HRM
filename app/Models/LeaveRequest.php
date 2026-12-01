<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveRequest extends Model
{
    use HasFactory;

    public const STATUSES = [
        'pending' => 'En attente',
        'approved' => 'Approuvée',
        'rejected' => 'Refusée',
        'cancelled' => 'Annulée',
    ];

    protected $casts = ['start_date' => 'date', 'end_date' => 'date', 'decided_at' => 'datetime'];

    public function decidedBy()
    {
        return $this->belongsTo(User::class, 'decided_by');
    }

    protected $fillable = [
        'employee_id',
        'start_date',
        'end_date',
        'reason',
        'type',
    ];

    // Relationships
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
