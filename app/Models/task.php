<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class task extends Model
{

    protected static function booted()
    {
    static::created(function ($project) {
        $project->project_id = 'T' . str_pad($project->id, 4, '0', STR_PAD_LEFT);
        $project->save();
    });
    }

    public function project(){
        return $this->belongsTo(Project::class);
    }
}
