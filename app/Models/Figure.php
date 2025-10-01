<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Figure extends Model
{
    protected $primaryKey = 'figure_code';
    public $incrementing = false;
    protected $keyType = 'string';

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($figure) {
            $last = self::orderBy('figure_code', 'desc')->first();

            if ($last) {
                $lastNumber = (int) substr($last->figure_code, 3);
                $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
            } else {
                $newNumber = '001';
            }

            $figure->figure_code = 'FGR' . $newNumber;
        });
    }

    protected $fillable = [
        'name',
        'minis_inst_code',
        'position',
        'affiliation_name',
        'path',
        'faction_id',
        'category_id',
    ];

    const paths = [
        'Partai Politik',
        'Independen',
        'Polri',
        'TNI',
        'Organisasi Masyarakat'
    ];

    public function ministry_institutions() {
        return $this->belongsTo(MinistryInstitution::class, 'minis_inst_code', 'minis_inst_code');
    }

    public function faction() {
        return $this->belongsTo(Faction::class);
    }

    public function category() {
        return $this->belongsTo(Category::class);
    }
}
