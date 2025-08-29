<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Absen Gagal</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <style>
    body {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      background-color: #f0f0f0;
      font-family: Arial, sans-serif;
    }

    .container {
      text-align: center;
      padding: 20px;
      background-color: #fff;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .info-circle {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      background-color: #2196F3;
      /* Blue */
      display: flex;
      justify-content: center;
      align-items: center;
      margin: 0 auto 20px;
    }

    .info-circle i {
      color: white;
      font-size: 50px;
    }

    .message {
      font-size: 20px;
      color: #333;
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="info-circle">
      <i class="fas fa-info-circle"></i>
    </div>
    <div class="message">
      Anda sudah absen hari ini!
    </div>
  </div>
</body>

</html>