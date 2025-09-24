<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JECTOOL</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    
</head>
<body class="homeonly">
    <div class="header">
        <p>JECTOOL</p>
        <a href="{{ route('dashboard') }}">
            <img id="ac" src="{{asset('img/account.png')}}" alt="account">
        </a>
    </div>
    <div class="topic">
        <h1>Welcome</h1>
        <img id="img1" src="{{asset('img/ilovebook.png')}}" alt="book">
        <img id="img2" src="{{asset('img/Rectangle 7.png')}}">
        <img id="img3" src="{{asset('img/Rectangle 8.png')}}">
        <img id="img4" src="{{asset('img/จุด.png')}}">
        <img id="img5" src="{{asset('img/จุด.png')}}">
    </div>
    <div class="button">
        <a href="{{ route('login') }}"><input class="login" type="button" value="Login"></a>
        <a href="{{ route('register') }}"><input class="register" type="button" value="Register"></a>
    </div>
</body>
</html>
