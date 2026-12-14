<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buyer extends Model
{
    use HasFactory;

    protected $fillable = [
        'workspace_id',
        'user_id',
        'company',
        'email',
        'number',
        'contact_person_name',
        'contact_person_email',
        'source',
        'status',
        'pending_amount',
        'paid_amount',
        'available_amount',
    ];

    protected $casts = [
        'pending_amount' => 'float',
        'paid_amount' => 'float',
        'available_amount' => 'float',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function formPayload(): array
    {
        return [
            'id' => $this->id,
            'company' => $this->company,
            'email' => $this->email,
            'number' => $this->number,
            'contact_person_name' => $this->contact_person_name,
            'contact_person_email' => $this->contact_person_email,
            'source' => $this->source,
            'status' => $this->status ?: 'active',
            'pending_amount' => round((float) $this->pending_amount, 2),
            'paid_amount' => round((float) $this->paid_amount, 2),
            'available_amount' => round((float) $this->available_amount, 2),
        ];
    }
}
