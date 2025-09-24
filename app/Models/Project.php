<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{   

    protected static function booted()
    {
    static::created(function ($project) {
        $project->project_id = 'P' . str_pad($project->id, 4, '0', STR_PAD_LEFT);
        $project->save();
    });
    }


    public function tasks(){
        return $this->hasMany(Task::class);
    }

    public function projectmembers()
    {
    return $this->hasMany(ProjectMember::class);
    }
}
