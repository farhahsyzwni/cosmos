<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TaskList extends Model
{
    protected $table = 'task_lists';

    protected $primaryKey = 'list_id';

    public $timestamps = false;

    // Folder colors the user can choose. Each one has a .folder-{name} class in app.css.
    public const COLORS = ['indigo', 'ocean', 'teal', 'plum', 'rose', 'slate'];

    protected $fillable = [
    'user_id',
    'list_title',
    'folder_color',
    'created_at',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'list_id', 'list_id');
    }
}