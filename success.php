<?php
session_start();

// If user is not logged in, send to login
if (!isset($_SESSION["user_id"])) {
    header("Location: /moonlightt/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login Successful | MoonlightInv Ltd</title>
<style>
    body{
        margin:0;
        padding:0;
        background:#0b0f24;
        font-family: Arial, sans-serif;
        display:flex;
        justify-content:center;
        align-items:center;
        height:100vh;
        overflow:hidden;
        color:white;
    }

    .container{
        text-align:center;
        animation: fadeIn 1.3s ease-in-out;
    }

    .circle{
        width:140px;
        height:140px;
        background:#1a73e8;
        border-radius:50%;
        margin:auto;
        display:flex;
        justify-content:center;
        align-items:center;
        box-shadow:0 0 25px #1a73e8, 0 0 60px #1a73e8;
        animation: pop 0.7s ease-out;
    }

    .circle img{
        width:70px;
        animation: rotate 1.2s ease-in-out;
    }

    h1{
        margin-top:25px;
        font-size:30px;
        letter-spacing:1px;
        animation: slideDown 1.2s ease-in-out;
    }

    p{
        margin-top:10px;
        opacity:0.8;
        animation: fadeInText 1.5s ease-in-out;
    }

    @keyframes fadeIn{
        from{ opacity:0; }
        to{ opacity:1; }
    }

    @keyframes fadeInText{
        from{ opacity:0; transform: translateY(10px); }
        to{ opacity:1; transform: translateY(0); }
    }

    @keyframes rotate{
        from{ transform:rotate(-180deg); opacity:0; }
        to{ transform:rotate(0deg); opacity:1; }
    }

    @keyframes pop{
        0%{ transform:scale(0); }
        80%{ transform:scale(1.1); }
        100%{ transform:scale(1); }
    }

    @keyframes slideDown{
        from{ transform:translateY(-20px); opacity:0; }
        to{ transform:translateY(0); opacity:1; }
    }
</style>
</head>
<body>

<div class="container">
    <div class="circle">
        <img src="https://img.icons8.com/ios-filled/100/ffffff/checkmark.png">
    </div>

    <h1>Login Successful</h1>
    <p>Welcome to MoonlightInv Ltd...</p>
</div>

<script>
    setTimeout(() => {
        window.location.href = "/moonlightt/dashboard.php";
    }, 2000);
</script>

</body>
</html>
