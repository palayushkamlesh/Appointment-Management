<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Patients extends Model
{
    use HasFactory;
     /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'mobile',
        'email',
        'address',
        'users_id',
        'image'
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
}
