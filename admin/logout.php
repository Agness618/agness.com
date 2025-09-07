<?php
session_start();
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Logging Out...</title>
  <link rel="stylesheet" href="../css/admin.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <meta http-equiv="refresh" content="3;url=login.php">
  <style>
    body {
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      background: linear-gradient(135deg, #f9b234, #ff6f61);
      font-family: "Segoe UI", sans-serif;
      color: #fff;
      margin: 0;
      overflow: hidden;
    }

    .logout-box {
      text-align: center;
      animation: fadeInScale 0.8s ease;
    }

    .logout-box i {
      font-size: 3rem;
      color: #fff;
      margin-bottom: 1rem;
      animation: spin 1.5s linear infinite;
    }

    .logout-box h1 {
      font-size: 1.8rem;
      margin-bottom: 0.5rem;
    }

    .logout-box p {
      font-size: 1rem;
      opacity: 0.9;
    }

    @keyframes fadeInScale {
      from { opacity: 0; transform: scale(0.8); }
      to { opacity: 1; transform: scale(1); }
    }

    @keyframes spin {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }
  </style>
</head>
<body>
  <div class="logout-box">
    <i class="fa fa-right-from-bracket"></i>
    <h1>You have been logged out</h1>
    <p>Redirecting to login page in 3 seconds...</p>
  </div>
</body>
</html>
