<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>404 - Không tìm thấy trang</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;700&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #667eea, #764ba2);
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      text-align: center;
      padding: 20px;
      overflow: hidden;
    }

    .container {
      animation: fadeIn 1s ease-out;
    }

    .error-code {
      font-size: 120px;
      font-weight: 700;
      animation: bounce 1.5s infinite;
    }

    .message {
      font-size: 28px;
      font-weight: 300;
      margin: 10px 0 30px;
      animation: shake 2s infinite;
    }

    a {
      display: inline-block;
      padding: 12px 28px;
      background: #fff;
      color: #764ba2;
      font-weight: 600;
      text-decoration: none;
      border-radius: 50px;
      transition: 0.3s;
    }

    a:hover {
      background: #f0f0f0;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes bounce {
      0%, 100% {
        transform: translateY(0);
      }
      50% {
        transform: translateY(-20px);
      }
    }

    @keyframes shake {
      0%, 100% { transform: rotate(0deg); }
      25% { transform: rotate(2deg); }
      50% { transform: rotate(-2deg); }
      75% { transform: rotate(1deg); }
    }

    @media (max-width: 600px) {
      .error-code {
        font-size: 80px;
      }
      .message {
        font-size: 20px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="error-code">404</div>
    <div class="message">Không tìm thấy trang</div>
    <a href="{{ url('/') }}">Trang Chủ</a>
  </div>
</body>
</html>
