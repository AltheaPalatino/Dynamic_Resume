<?php
// register.php
session_start();
require 'core/dbConfig.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    if (!$name || !$email || !$pass) {
        echo json_encode(['status' => 'error', 'message' => 'Please fill all fields.']);
        exit;
    }

    // check existing
    $stmt = $mysqli->prepare("SELECT id FROM users WHERE email=?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows) {
        echo json_encode(['status'=>'error','message'=>'Email already registered.']);
        exit;
    }

    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $ins = $mysqli->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
    $ins->bind_param('sss',$name,$email,$hash);
    if ($ins->execute()) {
        echo json_encode(['status'=>'success','message'=>'Account created.']);
    } else {
        echo json_encode(['status'=>'error','message'=>'Registration failed.']);
    }
    exit;
}
?>
<!doctype html>
<html><head>
<meta charset="utf-8">
<title>Register</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="css/register.css">
</head>
<body class="p-5">
<div class="container">
  <h2>Register</h2>
  <form id="regForm">
    <div class="form-group"><label>Name</label><input name="name" class="form-control"></div>
    <div class="form-group"><label>Email</label><input name="email" type="email" class="form-control"></div>
    <div class="form-group"><label>Password</label><input name="password" type="password" class="form-control"></div>
    <button class="btn btn-primary">Register</button>
  </form>
  <hr>
  <a href="login.php">Already registered? Login</a>
</div>

<script>
document.getElementById('regForm').addEventListener('submit', async (e) => {
  e.preventDefault();
  const f = new FormData(e.target);
  const res = await fetch('register.php', {method:'POST', body:f});
  const j = await res.json();
  if (j.status === 'success') {
    Swal.fire('Success', j.message, 'success').then(()=> location.href='login.php');
  } else {
    Swal.fire('Error', j.message, 'error');
  }
});
</script>
</body></html>
