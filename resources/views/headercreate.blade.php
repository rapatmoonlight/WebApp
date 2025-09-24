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
        <p>Create Project</p>
    </div>
    <div>
        <form action="{{route('header.create')}}" method="post">
            @csrf
            <p>Projects Name: <input type="text" name="projectname" maxlength="100"></p>
            <p>Description: <input type="text" name="projectdescription" maxlength="300"></p>
            <p>Due To: <input type="datetime-local" name="projectdate" min="{{now()->format('Y-m-d\TH:i')}}"></p>
            <a href="{{ route('headerhome') }}">cancle</a> <button type="submit">create</button>
        </form>
    </div>
</body>
</html>
