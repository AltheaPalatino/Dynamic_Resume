<?php
// login.php
session_start();
require 'core/dbConfig.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    if (!$email || !$pass) {
        echo json_encode(['status'=>'error','message'=>'Fill all fields']);
        exit;
    }
    $stmt = $mysqli->prepare("SELECT id,name,password FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param('s',$email);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        if (password_verify($pass, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            echo json_encode(['status'=>'success','message'=>'Logged in']);
            exit;
        }
    }
    echo json_encode(['status'=>'error','message'=>'Invalid credentials']);
    exit;
}
?>
<!doctype html>
<html><head>
<meta charset="utf-8">
<title>Login</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="css/login.css">
</head>
<body class="p-5">
<div class="container">
  <h2>Login</h2>
  <form id="loginForm">
    <div class="form-group"><label>Email</label><input name="email" type="email" class="form-control"></div>
    <div class="form-group"><label>Password</label><input name="password" type="password" class="form-control"></div>
    <button class="btn btn-primary">Login</button>
  </form>
  <hr>
  <a href="register.php">Register</a>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', async (e)=> {
  e.preventDefault();
  const f = new FormData(e.target);
  const res = await fetch('login.php', {method:'POST', body:f});
  const j = await res.json();
  if (j.status === 'success') {
    Swal.fire('Welcome','Login successful','success').then(()=> location.href='index.php');
  } else {
    Swal.fire('Error', j.message, 'error');
  }
});
</script>
</body></html>
