<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>create</title>
    <link rel="stylesheet" href="../css/create.css">
    <div class="banner">
        <div class="banner-1"></div>


        <form action="process.php" method="post">
        <h2 style="text-align: center; margin-top: 20px;">Create a new account</h2>
        <h3 style="margin-top: 10px;">first name: <input type="text" placeholder="firstname" name="firstname" required></h3>
        <h3 style="margin-top: 10px;">Last name: <input type="text" placeholder="lastname" name="lastname" required></h3>
        <h3 style="margin-top: 10px;">User name: <input type="text" placeholder="username" name="username" required></h3>
        <h3 style="margin-top: 10px;">Email: <input type="email" placeholder="email" name="email" required></h3>
        <h3 style="margin-top: 10px;"> Number: <input type="number" placeholder="numberr" name="numberr" required></h3>
        <h3 style="margin-top: 10px;">New Password:<input type="password" placeholder="newpassword" name="newpassword" required></h3>
        <h3 style="margin-top: 10px;">Birthday:<input type="date" name="birthday" required></h3>
        <h3 style="margin-top: 10px; margin-left: 10px;" >Gender:<input type="checkbox" style="width: 20px; margin-top: 10px;" name="male" required>Male <input type="checkbox" style="width: 20px;" name="female" required>Female</h3>
        <button>Done</button>
        <h3 style="margin-top: 10px; margin-left: 30%; width: 40%;">already registered? <a href="../php/login.php">Login</a></h3>

        </form>
    </div>
</head>
<body>
    
</body>
</html>