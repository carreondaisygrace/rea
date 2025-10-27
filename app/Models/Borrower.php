<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Borrower extends Model
{
    protected $fillable = ['last_name', 'first_name', 'id_number', 'section'];

    public function borrowRecords()
    {
        return $this->hasMany(BorrowRecord::class);
    }
}
