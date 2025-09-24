<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\task;
use App\Models\Project;
use App\Models\ProjectMember;
use Illuminate\Support\Facades\Auth;


class ProjectController extends Controller
{
    function index(){
        $project_member = ProjectMember::all();
        $project = Project::all();
        return view('headerhome',compact("project_member","project"));
    }
    function createFromProject(){
        return view("headercreate");
    }
    function updateFromProject($id){
        $project = Project::findOrFail($id);
        return view("headeredit",compact("project"));
    }

    function addProject(Request $request){
        $new_project = new Project;
        
        $new_project->project_name = $request->projectname;
        $new_project->project_description = $request->projectdescription;
        $new_project->start_date = now();
        
        $new_project->end_date = $request->projectdate;
        $new_project->save();

        
        $new_projectmember = new ProjectMember;
        $new_projectmember->project_id = $new_project->id;
        $new_projectmember->user_id = Auth::id();
        $new_projectmember->role = "L";
        $new_projectmember->save();
        return redirect()->route('headerhome');
    }
    function editProject(Request $request,$id){
        $project = Project::findOrFail($id);
        $project->project_name = $request->projectname;
        $project->project_description = $request->projectdescription;
        $project->end_date = $request->projectdate;
        $project->save();
        return redirect()->route('headerhome');
    }
    function deleteProject($id){
        Project::find($id)->delete();
        $project = Project::all();
        return view('headerhome',compact("project"));
    }
    function detailProject($project_id){
        $project = Project::findOrFail($project_id);
        return view('headerProjectdetail',compact("project"));
    }
}
