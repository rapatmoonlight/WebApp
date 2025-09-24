<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JECTOOL</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
</head>
<body class="leader">
    <div class="create_project">
        <p>Edit Project</p>
    </div>
    <form action="{{route('header.edit',$project->id)}}" method="post">
        @csrf
        <span>Project Name: </span><input type="text" value="{{$project->project_name}}" name="projectname"><br>
        <span>Description: </span><input type="text" value="{{$project->project_description}}" name="projectdescription"><br>
        <span>Due To: </span><input type="datetime-local" value="{{$project->end_date}}" min="{{now()->format('Y-m-d\TH:i')}}" name="projectdate"><br>
        <a href="{{ route('headerhome') }}">cancle</a> <button type="submit">save</button>
    </form>
    
</body>
</html>