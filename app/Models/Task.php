<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    protected $table = 'tasks';

    protected $primaryKey = 'task_id';

    public $timestamps = false;

    protected $fillable = [
    'list_id',
    'task_name',
    'description',
    'due_date',
    'status',
    'created_at',
    'completed_at',
    ];

    protected $casts = [
        'due_date' => 'date',
        'created_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function taskList(): BelongsTo
    {
        return $this->belongsTo(TaskList::class, 'list_id', 'list_id');
    }
}
