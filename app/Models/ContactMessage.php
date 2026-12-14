<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use HasFactory;

    public const STATUSES = ['new', 'read', 'replied'];

    protected $fillable = ['name', 'email', 'subject', 'message', 'status'];

    public const STATUS_LABELS = [
        'new' => 'Uus',
        'read' => 'Loetud',
        'replied' => 'Vastatud',
    ];

    public function statusLabel(): string
    {
        return __(self::STATUS_LABELS[$this->status] ?? $this->status);
    }
}
