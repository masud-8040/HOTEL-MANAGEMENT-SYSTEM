<?php
session_start();
require_once 'includes/db.php';

/* If already logged in, go to dashboard */
if(isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

$error = "";

if(isset($_POST['login'])){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if($username == "" || $password == ""){
        $error = "Please enter username and password";
    } else {

        $sql = "SELECT * FROM users WHERE username=?";
        $stmt = $connection->prepare($sql);
        $stmt->bind_param("s",$username);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows === 1){

            $user = $result->fetch_assoc();

            if($password === $user['password_hash']){

                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role_id'] = $user['role_id'];

                header("Location: index.php");
                exit;

            } else {
                $error = "Incorrect password";
            }

        } else {
            $error = "Username not found";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>FAFO Hotel Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

<style>

body{
height:100vh;
display:flex;
align-items:center;
justify-content:center;

background:
linear-gradient(rgba(0,0,0,0.7),rgba(0,0,0,0.7)),
url("https://images.unsplash.com/photo-1551882547-ff40c63fe5fa");

background-size:cover;
background-position:center;

font-family:'Poppins',sans-serif;
}

.login-box{

width:420px;
padding:40px;

background:rgba(255,255,255,0.08);
backdrop-filter: blur(14px);

border-radius:18px;
border:1px solid rgba(255,255,255,0.2);

box-shadow:0 20px 50px rgba(0,0,0,0.7);

color:white;

}

.hotel-name{

font-family:'Playfair Display',serif;
font-size:34px;
font-weight:600;

text-align:center;
margin-bottom:5px;

letter-spacing:2px;

}

.hotel-sub{

text-align:center;
font-size:14px;
opacity:.8;
margin-bottom:30px;

}

.form-control{

background:rgba(255,255,255,0.1);
border:none;
color:white;

}

.form-control::placeholder{
color:#ddd;
}

.form-control:focus{

background:rgba(255,255,255,0.15);
color:white;
box-shadow:none;

}

.login-btn{

background:linear-gradient(135deg,#c9a227,#f2d680);
border:none;

color:black;
font-weight:600;

}

.login-btn:hover{

background:linear-gradient(135deg,#b8961e,#e5c766);

}

.footer{

margin-top:20px;
text-align:center;
font-size:12px;
opacity:.7;

}

</style>

</head>

<body>

<div class="login-box">

<div class="hotel-name">
FAFO HOTEL
</div>

<div class="hotel-sub">
Hotel Management System
</div>

<?php if($error): ?>
<div class="alert alert-danger">
<?= htmlspecialchars($error) ?>
</div>
<?php endif; ?>

<form method="POST">

<div class="mb-3">
<input
type="text"
name="username"
class="form-control"
placeholder="Username"
required
>
</div>

<div class="mb-3">
<input
type="password"
name="password"
class="form-control"
placeholder="Password"
required
>
</div>

<button
type="submit"
name="login"
class="btn login-btn w-100"
>
Login
</button>

</form>

<div class="footer">
© FAFO Hotel
</div>

</div>

</body>
</html>