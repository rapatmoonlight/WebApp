<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class ProjectMember extends Model
{

    protected static function booted()
    {
    static::created(function ($project_members) {
        $project_members->project_member_id = 'PM' . str_pad($project_members->id, 4, '0', STR_PAD_LEFT);
        $project_members->save();
    });
    }

    protected $table = 'project_members';

    public function project(){
        return $this->belongsTo(Project::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    
}
