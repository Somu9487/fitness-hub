<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'invoice_no', 'member_id', 'membership_id', 'amount',
        'discount', 'paid_amount', 'payment_method', 'status',
        'due_date', 'paid_date', 'notes'
    ];
    protected $casts = ['due_date' => 'date', 'paid_date' => 'date'];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function membership()
    {
        return $this->belongsTo(Membership::class);
    }

    public static function generateInvoiceNo()
    {
        $last = self::orderBy('id', 'desc')->first();
        $num = $last ? intval(substr($last->invoice_no, 4)) + 1 : 1;
        return 'INV-' . str_pad($num, 6, '0', STR_PAD_LEFT);
    }

    public function getNetAmountAttribute()
    {
        return $this->amount - $this->discount;
    }

    public function getDueAmountAttribute()
    {
        return $this->net_amount - $this->paid_amount;
    }
}