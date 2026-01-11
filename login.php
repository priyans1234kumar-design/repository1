<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if ($_POST["user"] === "admin" && $_POST["pass"] === "gnim2026") {
        $_SESSION["admin"] = true;
        header("Location: admin.php");
        exit();
    } else {
        $error = "Invalid Username or Password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>GNIM Admin Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
body{
  margin:0;
  height:100vh;
  font-family: "Segoe UI", Arial, sans-serif;
  background: linear-gradient(135deg,#004e92,#000428);
  display:flex;
  justify-content:center;
  align-items:center;
}

.login-wrapper{
  background:white;
  width:360px;
  border-radius:16px;
  padding:25px;
  box-shadow:0 25px 60px rgba(0,0,0,0.4);
  animation: slideUp 0.8s ease;
}

@keyframes slideUp{
  from{transform:translateY(40px); opacity:0;}
  to{transform:translateY(0); opacity:1;}
}

.logo{
  text-align:center;
}
.logo img{
  width:70px;
  margin-bottom:10px;
}
.logo h2{
  margin:0;
  font-size:18px;
  color:#004e92;
}
.logo p{
  margin:4px 0 15px;
  font-size:12px;
  color:#555;
  line-height:1.4;
}

.datetime{
  text-align:center;
  font-size:13px;
  margin-bottom:15px;
  color:#333;
}

form input{
  width:100%;
  padding:12px;
  margin:8px 0;
  border-radius:8px;
  border:1px solid #ccc;
  font-size:14px;
}

form button{
  width:100%;
  padding:12px;
  margin-top:10px;
  background:#004e92;
  color:white;
  border:none;
  border-radius:8px;
  font-size:15px;
  cursor:pointer;
}

.actions{
  display:flex;
  justify-content:space-between;
  margin-top:10px;
}

.actions button{
  background:none;
  border:none;
  color:#004e92;
  font-size:13px;
  cursor:pointer;
}

.error{
  background:#ffe5e5;
  color:#b00000;
  padding:8px;
  border-radius:6px;
  font-size:13px;
  margin-bottom:10px;
  text-align:center;
}
</style>

<script>
function updateTime(){
  const now = new Date();
  document.getElementById("time").innerText =
    now.toLocaleDateString() + " | " + now.toLocaleTimeString();
}
setInterval(updateTime,1000);
window.onload = updateTime;

function clearError(){
  const err = document.getElementById("errorBox");
  if(err) err.style.display="none";
}

function registerInfo(){
  alert("Registration is managed by the college administration.");
}
</script>
</head>

<body>

<div class="login-wrapper">

  <div class="logo">
    <img src="logo.png" alt="GNIM Logo">
    <h2>Guru Nanak Institute of Management</h2>
    <p>
      Institutional Area, Madhuban Chowk<br>
      Rohini, Delhi – 110085
    </p>
  </div>

  <div class="datetime">
    <span id="time"></span>
  </div>

  <?php if(isset($error)): ?>
    <div class="error" id="errorBox">
      <?php echo $error; ?>
    </div>
  <?php endif; ?>

  <form method="POST">
    <input type="text" name="user" placeholder="Admin Username" required oninput="clearError()">
    <input type="password" name="pass" placeholder="Password" required oninput="clearError()">
    <button type="submit">Login</button>
  </form>

  <div class="actions">
    <button onclick="clearError()">Retry</button>
    <button onclick="registerInfo()">Register</button>
  </div>

</div>

</body>
</html>
