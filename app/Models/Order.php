<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'workspace_id',
        'user_id',
        'buyer_id',
        'ticket_id',
        'ticket_number',
        'company',
        'email',
        'number',
        'contact_person_name',
        'contact_person_email',
        'source',
        'departure_at',
        'delivery_at',
        'subtotal',
        'tax_percent',
        'tax_amount',
        'delivery_percent',
        'delivery_charges',
        'total_cost',
        'amount_received',
        'available_applied',
        'amount_pending',
        'paid_status',
        'workspace_name',
        'workspace_number',
        'workspace_email',
        'person_name',
        'person_email',
        'person_number',
        'person_role',
    ];

    protected $casts = [
        'departure_at' => 'datetime',
        'delivery_at' => 'datetime',
        'subtotal' => 'float',
        'tax_percent' => 'float',
        'tax_amount' => 'float',
        'delivery_percent' => 'float',
        'delivery_charges' => 'float',
        'total_cost' => 'float',
        'amount_received' => 'float',
        'available_applied' => 'float',
        'amount_pending' => 'float',
    ];

    public function buyer()
    {
        return $this->belongsTo(Buyer::class);
    }

    public function lines()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function ticket()
    {
        return $this->belongsTo(Tickets::class, 'ticket_id');
    }

    public function placer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function settle(float $total, float $available, float $cash): array
    {
        $total = round(max(0, $total), 2);
        $available = round(max(0, $available), 2);
        $cash = round(max(0, $cash), 2);
        $cashApplied = round(min($cash, $total), 2);
        $remainder = round($total - $cashApplied, 2);
        $availableApplied = round(min($available, $remainder), 2);
        $paid = round($cashApplied + $availableApplied, 2);
        $pending = round($total - $paid, 2);
        $extraCash = round($cash - $cashApplied, 2);
        $status = $pending <= 0 ? 'paid' : ($paid > 0 ? 'partial' : 'unpaid');

        return [
            'total' => $total,
            'cash' => $cash,
            'cash_applied' => $cashApplied,
            'available_applied' => $availableApplied,
            'paid' => $paid,
            'pending' => $pending,
            'extra_cash' => $extraCash,
            'status' => $status,
            'available_after' => round($available - $availableApplied + $extraCash, 2),
        ];
    }
}
