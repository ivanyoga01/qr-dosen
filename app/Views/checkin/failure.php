<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Check-in Gagal</title>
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

    .failure-circle {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      background-color: #f44336;
      /* Red */
      display: flex;
      justify-content: center;
      align-items: center;
      margin: 0 auto 20px;
    }

    .failure-circle i {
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
    <div class="failure-circle">
      <i class="fas fa-times"></i>
    </div>
    <div class="message">
      Absen Gagal! <?= session()->getFlashdata('error') ?? 'Terjadi kesalahan, silakan coba lagi.'; ?>
    </div>
  </div>
</body>

</html>