<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vendor extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'workspace_id',
        'user_id',
        'company_name',
        'contact_email',
        'contact_no',
        'contact_person_name',
        'contact_person_number',
        'contact_person_email',
        'contact_source',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function items()
    {
        return $this->hasMany(Item::class);
    }

    public function formPayload(): array
    {
        return [
            'id' => $this->id,
            'company_name' => $this->company_name,
            'contact_email' => $this->contact_email,
            'contact_no' => $this->contact_no,
            'contact_person_name' => $this->contact_person_name,
            'contact_person_number' => $this->contact_person_number,
            'contact_person_email' => $this->contact_person_email,
            'contact_source' => $this->contact_source,
        ];
    }
}
