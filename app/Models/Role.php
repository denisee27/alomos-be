<?php

namespace App\Models;

class Role extends BaseModel
{
    /**
     * casts
     *
     * @var array
     */
    protected $casts = [
        'access' => 'object',
    ];

    /**
     * users
     *
     * @return void
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }
}
