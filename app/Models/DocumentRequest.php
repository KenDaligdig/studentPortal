<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentRequest extends Model
{
    public const TYPES = ['Certificate of Enrollment', 'Grades Copy', 'ID Replacement'];

    protected $fillable = ['type', 'purpose'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}