<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FocusCycle extends Model
{
    protected $table = 'focus_cycles';

    protected $primaryKey = 'cycle_id';

    public $timestamps = false;

    protected $fillable = [
        'session_id',
        'user_id',
        'focus_duration',
        'completed_at',
        'cycle_token',
    ];

    protected $casts = [
        'focus_duration' => 'integer',
        'completed_at' => 'datetime',
    ];

    public function session(): BelongsTo
    {
        return $this->belongsTo(Session::class, 'session_id', 'session_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
