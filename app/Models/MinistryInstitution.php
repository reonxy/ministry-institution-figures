<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MinistryInstitution extends Model
{
    protected $primaryKey = 'minis_inst_code';
    public $incrementing = false;
    protected $keyType = 'string';
    
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($mininstitution) {
            $last = self::orderBy('minis_inst_code', 'desc')->first();

            if ($last) {
                $lastNumber = (int) substr($last->minis_inst_code, 3);
                $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
            } else {
                $newNumber = '001';
            }

            $mininstitution->minis_inst_code = 'MIN' . $newNumber;
        });
    }

    protected $fillable = ['name'];

    public function figure() {
        return $this->hasMany(Figure::class, 'minis_inst_code', 'minis_inst_code');
    }
}
