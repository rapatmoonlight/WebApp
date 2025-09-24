<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\task;
use App\Models\Project;
use App\Models\ProjectMember;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    function creatFormTask(){
        return view("headertask");
    }

    function addTask(Request $request){
        return view("headertask");
    }
}
