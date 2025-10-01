<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Party extends Model
{
    protected $primaryKey = 'party_code';
    public $incrementing = false;
    protected $keyType = 'string';

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($partai) {
            $last = self::orderBy('party_code', 'desc')->first();

            if ($last) {
                $lastNumber = (int) substr($last->party_code, 3);
                $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
            } else {
                $newNumber = '001';
            }

            $partai->party_code = 'PRT' . $newNumber;
        });
    }

    protected $fillable = [
        'name',
        'alias',
        'serial_number',
        'color',
        'is_aceh',
    ];
}
