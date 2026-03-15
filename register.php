<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="style.css">
    <title>register</title>
    <style>
        body {
            display: flex;
            
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background-color: rgb(0, 204, 255);
        }
    </style>
</head>

<body>
    <a href="login.php" class="navi">← Return to login</a>

    <h1>register here: </h1>
    
    <form class="logform" action="regi.php" method="POST">
        <label>username: </label>
        <input class="logstl" type="text" name="username" id="username">

        <label>password: </label>
        <input class="logstl" type="password" name="password" id="password">

        <button type="submit">register</button>
    </form>
</body>

</html>