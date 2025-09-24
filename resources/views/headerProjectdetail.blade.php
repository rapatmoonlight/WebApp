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
    <div class="header">

    </div>
    <div class="create_project">
        <h1>{{$project->project_name}}</h1>
            @foreach($project->projectmembers as $member)
            {{ $member->user->name}}
            {{ $member->role }}
            @endforeach
    </div>
    <div>
        <a href="{{route('headertaskcreate')}}"><button type="submit">add+</button></a>
    </div>
</body>
</html>