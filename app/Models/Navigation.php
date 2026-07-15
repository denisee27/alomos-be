<?php

namespace App\Models;

use App\Services\NavigationBadgeService;
use Illuminate\Database\Eloquent\Model;

class Navigation extends Model
{
    /**
     * casts
     *
     * @var array
     */
    protected $casts = [
        'action' => 'array',
    ];

    /**
     * appends
     *
     * @var array
     */
    protected $appends = [
        'task_count',
        'task_ids'
    ];


    /**
     * childs
     *
     * @return void
     */
    public function childs()
    {
        return $this->hasMany(__CLASS__, 'parent_id', 'id');
    }

    /**
     * parent
     *
     * @return void
     */
    public function parent()
    {
        return $this->belongsTo(__CLASS__, 'parent_id', 'id');
    }
}
