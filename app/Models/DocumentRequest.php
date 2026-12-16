<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentRequest extends Model
{
    public const TYPES = ['Certificate of Enrollment', 'Grades Copy', 'ID Replacement', 'Others'];

    protected $fillable = ['type', 'other_type', 'purpose'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function label(): string
    {
        return $this->type === 'Others' && $this->other_type
            ? 'Others: '.$this->other_type
            : $this->type;
    }
}
