<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BranchTeamMember extends Model
{
    protected $fillable = [
        'branch_id',
        'name',
        'position',
        'phone',
        'email',
        'photo_path',
        'sort_order',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
