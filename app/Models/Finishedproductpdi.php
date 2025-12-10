<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Finishedproductpdi extends Model
{
    protected $table = 'finishedproductpdis';
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'location_id',
        'vou_no',
        'date',
        'job_no',
        'item_code',
        'qty',
        'uom',
        'size',
        'net_wt',
        'gross_wt',
        'purity',
        'rate',
        'a_lab',
        'stone_chg',
        'loss',
        'kid',
        'delivered_stock_out',
        'rejection_from_customer'
    ];



    // Relationship: FinishedProductPdi belongs to a Location
    public function location()
    {
        return $this->belongsTo(Location::class, 'location_id');
    }
}