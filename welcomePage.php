<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="UTF-8" />
  <title>Noon Educational Platform</title>

  <!-- Google Fonts: Poppins -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
    body, html {
      height: 100%;
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(120deg, #dbeafe 0%, #eff6ff 100%);
      display: flex;
      justify-content: center;
      align-items: center;
      color: #1e293b;
    }

    .container {
      background: #fff;
      border-radius: 20px;
      width: 380px;
      box-shadow: 0 15px 40px rgba(37, 99, 235, 0.2);
      padding: 3rem 2.5rem;
      text-align: center;
      transition: transform 0.3s ease;
    }

    .container:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 50px rgba(37, 99, 235, 0.3);
    }

    .logo {
      font-size: 2.5rem;
      color: #2563eb;
      margin-bottom: 0.5rem;
    }

    h1 {
      color: #2563eb;
      margin-bottom: 0.75rem;
      font-weight: 700;
      font-size: 1.75rem;
    }

    p {
      color: #475569;
      margin-bottom: 2rem;
      font-weight: 500;
      font-size: 1.05rem;
    }

    .roles {
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }

    .role-btn {
      background: #2563eb;
      color: white;
      padding: 14px 0;
      font-weight: 600;
      font-size: 1.1rem;
      border-radius: 30px;
      border: none;
      cursor: pointer;
      box-shadow: 0 6px 14px rgba(37, 99, 235, 0.4);
      text-decoration: none;
      user-select: none;
      transition: background-color 0.3s ease, box-shadow 0.3s ease;
    }

    .role-btn:hover,
    .role-btn:focus {
      background: #1e40af;
      box-shadow: 0 8px 20px rgba(30, 64, 175, 0.6);
      outline: none;
      text-decoration: none;
      color: white;
    }

    /* Gray button style */
    .gray-btn {
      background: #6b7280;
      box-shadow: 0 6px 14px rgba(107, 114, 128, 0.4);
      color: white;
    }

    .gray-btn:hover,
    .gray-btn:focus {
      background: #4b5563;
      box-shadow: 0 8px 20px rgba(75, 85, 99, 0.6);
      outline: none;
      color: white;
    }
  </style>
</head>
<body>

  <div class="container" role="main" aria-label="Choose your role">
    <h1>Noon Educational</h1>
    <p>Please select your role to continue</p>

    <div class="roles">
      <a href="Admin/adminLogin.php" class="role-btn">Admin Login</a>
      <a href="Teacher/teacherLogin.php" class="role-btn">Teacher Login</a>
      <a href="Student/studentLogin.php" class="role-btn">Student Login</a>
      <a href="index.php" class="role-btn gray-btn">Back to Home</a>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
