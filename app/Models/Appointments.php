<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Appointments extends Model
{
    use HasFactory;
     /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'users_id',
        'doctors_id',
        'slots_id',
        'date',
        'symptons',
        'status',
        'location',
        'description',
        'contact',
        'attachment',
    ];
     /**
 * Get the member that owns the Donations
 *
 * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
 */
public function users(): BelongsTo
{
    return $this->belongsTo(Users::class, 'users_id', 'id');
}
public function doctors(): BelongsTo
{
    return $this->belongsTo(Doctors::class, 'doctors_id', 'id');
}
public function slots(): BelongsTo
{
    return $this->belongsTo(Slots::class, 'slots_id', 'id');
}

public function slot()
{
    return $this->belongsTo(Slots::class);
}

}
