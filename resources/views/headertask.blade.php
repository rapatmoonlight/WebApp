<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JECTOOL</title>
</head>
<body class="leader">
    <h1>Add Task</h1>
    <form action="{{route('header.taskcreate')}}" method="post">
        @csrf
        <label for="taskname">Task Name: </label><input type="text" name="taskname">
        <button type="submit">add</button>
    </form>
</body>
</html>