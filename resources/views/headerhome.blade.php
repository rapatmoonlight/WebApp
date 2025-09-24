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
        <p>JECTOOL</p>
        <a href="{{ route('dashboard') }}">
            <img id="ac" src="{{asset('img/account-blue.png')}}" alt="account">
        </a>
    </div>

    <div class="content">
        <div class="up">
            <a href="{{ route('headerhome')}}" class="btn role here">Leader</a>
            <a href="#" class="btn role">Member</a>
            <a href="{{route('headercreate') }}" class="btn">create +</a>
        </div>
        @if($project->isEmpty())
        <div class="project-empty">
            <img src="{{asset('img/box-blue.png')}}" alt="Empty">
            <br><br>Start by creating a new project!</div>
        @else

            @php
            $count = 0;
            @endphp

        @foreach($project as $i)
            @php
            $count++;
            @endphp
            <div class="project" onclick="window.location='{{ route('headerProjectdetail',$i->id) }}'">
                {{$count}}. {{$i->project_name}}
                <span>Due to {{$i->end_date}}</span>
                <div class="menu">
                    <span class="setting">⋮</span>
                    <div class="option">
                        <a href="{{ route('headeredit',$i->id) }}">Edit</a>
                        <a href="{{ route('headerdelete', $i->id) }}" 
                        onclick="event.stopPropagation(); return confirm('Are you sure you want to delete this project?');">
                            Delete
                        </a>
                    </div>
                </div>
                </div>
            
        @endforeach
        @endif
    </div>
</body>
</html>
