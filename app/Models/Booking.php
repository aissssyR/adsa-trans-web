<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['travel_date' => 'date'];

    public function getTotalAttribute(): int { return $this->price * $this->qty; }
    public function getDueAttribute(): int { return max(0, $this->total - $this->paid); }

    public function row(): array
    {
        return [$this->code, $this->created_at->format('Y-m-d H:i'), $this->name, $this->phone,
            $this->package, $this->travel_date->format('Y-m-d'), $this->qty, $this->total,
            $this->paid, $this->due, $this->status, (string) $this->notes];
    }
}
