<?php
$count = 0;
$row = [];
$adminLogin = $adminPass = '';

session_start();
require("connect.php");

if (isset($_POST['adminLogin']) || (isset($_COOKIE['adminEmail']) && isset($_COOKIE['adminPass']))) {
    if (isset($_COOKIE['adminEmail']) && isset($_COOKIE['adminPass'])) {
        $adminEmail = base64_decode($_COOKIE['adminEmail']);
        $adminPass = base64_decode($_COOKIE['adminPass']);
    } elseif (isset($_POST['adminLogin'])) {
        $adminEmail = htmlspecialchars(mysqli_real_escape_string($conn, stripslashes($_POST['adminEmail'])));
        $adminPass = htmlspecialchars(mysqli_real_escape_string($conn, stripslashes($_POST['adminPass'])));

        $sql = "SELECT * FROM admins WHERE email='$adminEmail' AND password='$adminPass'";
        $result = mysqli_query($conn, $sql);
        $row = $result->fetch_assoc();
        $count = mysqli_num_rows($result);

        if ($count == 1) {
            $_SESSION['adminuser'] = $row;
            setcookie('adminEmail', base64_encode($adminEmail), time()+3600);
            setcookie('adminPass', base64_encode($adminPass), time()+3600);
            setcookie($row["name"]."lastVisit", date("H:i:s - m/d/Y"), time() + 3 * 24 * 60 * 60);

            // لجعل رسالة الترحيب تظهر مرة واحدة فقط
            $_SESSION['welcome_shown'] = true;
        } else {
            header('location:adminLogin.php?error=auth');
            exit();
        }
    }
}

if (!isset($_SESSION['adminuser'])) {
    header('location:adminLogin.php');
    exit();
}

$row = $_SESSION['adminuser'];
$adminLastVisit = $row["name"] . "lastVisit";
$lastVisitMsg = isset($_COOKIE[$adminLastVisit])
    ? "Your last visit was " . $_COOKIE[$adminLastVisit]
    : "This is your first visit recently!";

$showWelcome = false;
if (isset($_SESSION['welcome_shown']) && $_SESSION['welcome_shown'] === true) {
    $showWelcome = true;
    $_SESSION['welcome_shown'] = false; // منع ظهور الرسالة في المرات التالية
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet" />
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to right, #dbeafe, #f0f9ff);
      color: #475569;
      margin: 0;
      padding: 0;
    }
    .sidebar {
      background-color: #93c5fd;
      width: 250px;
      min-height: 100vh;
      padding: 2rem 1rem;
      color: #475569;
      position: fixed;
    }
    .sidebar h4 {
      font-weight: 600;
      margin-bottom: 2rem;
      color: #334155;
    }
    .sidebar a {
      color: #475569;
      text-decoration: none;
      display: block;
      margin: 1rem 0;
      font-weight: 500;
      padding: 0.5rem 1rem;
      border-radius: 10px;
      transition: background 0.3s, color 0.3s;
    }
    .sidebar a:hover {
      background-color: #bfdbfe;
      color: #1e40af;
    }
    .main {
      margin-left: 250px;
      padding: 2rem;
    }
    .navbar {
      background-color: #60a5fa;
      border-radius: 10px;
      padding: 1rem 2rem;
      margin-bottom: 2rem;
    }
    .navbar .navbar-brand, .navbar .nav-link {
      color: white;
      font-weight: 600;
    }
    .card {
      border: none;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
    }
    .card .card-header {
      background-color: #93c5fd;
      color: #475569;
      font-weight: 600;
      border-top-left-radius: 16px;
      border-top-right-radius: 16px;
    }
    .footer {
      text-align: center;
      padding: 1rem;
      margin-top: 2rem;
      font-size: 0.9rem;
      color: #475569;
    }
    input.form-control[readonly] {
      background-color: #e0efff;
      color: #475569;
      font-weight: 500;
    }
    label.form-label {
      color: #475569;
      font-weight: 600;
    }
    /* رسالة الترحيب */
    #welcomeAlert {
      position: fixed;
      top: 20px;
      right: 20px;
      z-index: 1050;
      min-width: 300px;
    }
  </style>
</head>
<body>

<?php if ($showWelcome): ?>
<div id="welcomeAlert" class="alert alert-info alert-dismissible fade show" role="alert">
  <strong>Welcome, <?= htmlspecialchars($row['name']) ?>!</strong> <?= htmlspecialchars($lastVisitMsg) ?>
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<div class="d-flex">
  <div class="sidebar">
    <h4>Welcome Admin!</h4>
    <a href="dashboard.php">Dashboard</a>
    <a href="teachers.php">Teachers</a>
    <a href="students.php">Students</a>
    <a href="courses.php">Courses</a>
    <a href="aGrades.php">Excellent Students</a>
  </div>

  <div class="main w-100">
    <nav class="navbar">
      <div class="container-fluid">
        <a class="navbar-brand" href="#">Admin Dashboard</a>
        <ul class="navbar-nav ms-auto flex-row">
          <li class="nav-item">
            <a class="nav-link" href="adminLogout.php">Log out</a>
          </li>
        </ul>
      </div>
    </nav>

    <div class="container">
      <div class="card">
        <div class="card-header">Personal Information</div>
        <div class="card-body">
          <form method="post">
            <div class="mb-3">
              <label class="form-label">Admin ID</label>
              <input type="text" class="form-control" readonly value="<?= htmlspecialchars($row['id']) ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Admin Name</label>
              <input type="text" class="form-control" readonly value="<?= htmlspecialchars($row['name']) ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Email Address</label>
              <input type="email" class="form-control" readonly value="<?= htmlspecialchars($row['email']) ?>">
            </div>
          </form>
        </div>
      </div>
    </div>

    <footer class="footer">
      &copy; <?= date("Y") ?> Noon Educational Site
    </footer>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // إخفاء رسالة الترحيب تلقائياً بعد 4 ثواني
  setTimeout(() => {
    const alertElement = document.getElementById('welcomeAlert');
    if (alertElement) {
      let alert = bootstrap.Alert.getOrCreateInstance(alertElement);
      alert.close();
    }
  }, 4000);
</script>

</body>
</html>
