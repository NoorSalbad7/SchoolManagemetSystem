<?php 
session_start();
require("connect.php");

if (isset($_POST['teacherLogin']) || (isset($_COOKIE['tchEmail']) && isset($_COOKIE['tchPass']))) {

    if (isset($_COOKIE['tchEmail']) && isset($_COOKIE['tchPass'])) {
        $tchEmail = base64_decode($_COOKIE['tchEmail']);
        $tchPass = base64_decode($_COOKIE['tchPass']);
    } elseif (isset($_POST['teacherLogin'])) {
        $tchEmail = htmlspecialchars(mysqli_real_escape_string($conn, stripslashes($_POST['teacherEmail'])));
        $tchPass = htmlspecialchars(mysqli_real_escape_string($conn, stripslashes($_POST['teacherPass'])));

        $sql = "SELECT * FROM teachers WHERE email='$tchEmail' AND password='$tchPass'";
        $result = mysqli_query($conn, $sql);
        $row = $result->fetch_assoc();
        $count = mysqli_num_rows($result);

        if ($count == 1) {
            $_SESSION['tchuser'] = $row;

            setcookie('tchEmail', base64_encode($tchEmail), time() + 3600);
            setcookie('tchPass', base64_encode($tchPass), time() + 3600);
            setcookie($row["name"] . "lastVisit", date("H:i:s-m/d/y"), time() + 3 * 24 * 60 * 60);

            // تعيين متغير الجلسة لعرض رسالة الترحيب مرة واحدة فقط
            $_SESSION['welcome_shown'] = true;
        } else {
            header('location:teacherLogin.php?error=auth');
            exit();
        }
    }
}

if (!isset($_SESSION['tchuser'])) {
    header('location:teacherLogin.php');
    exit();
}

$row = $_SESSION['tchuser'];
$tchLastVisit = $row["name"] . "lastVisit";

$lastVisitMsg = isset($_COOKIE[$tchLastVisit])
    ? "Your last visit was " . $_COOKIE[$tchLastVisit]
    : "This is your first visit recently!";

$showWelcome = false;
if (isset($_SESSION['welcome_shown']) && $_SESSION['welcome_shown'] === true) {
    $showWelcome = true;
    // بعد عرض الرسالة نوقف ظهورها في المرات التالية
    $_SESSION['welcome_shown'] = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Teacher Dashboard</title>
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
    .sidebar a:hover, .sidebar a.active {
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
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .navbar .navbar-brand,
    .navbar .logout-link {
      color: white;
      font-weight: 600;
      text-decoration: none;
    }
    .card {
      border: none;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
      background: white;
      padding: 2rem;
    }
    .card h4 {
      font-weight: 600;
      color: #334155;
      margin-bottom: 1rem;
    }
    label.form-label {
      font-weight: 600;
      color: #475569;
    }
    input.form-control[readonly] {
      background-color: #e0efff;
      color: #475569;
      font-weight: 500;
    }
    footer.footer {
      text-align: center;
      padding: 1rem;
      margin-top: 2rem;
      font-size: 0.9rem;
      color: #475569;
    }
    /* تنسيق رسالة الترحيب (التنبيه) */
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
    <strong>Welcome, T. <?= htmlspecialchars($row['name']) ?>!</strong> <?= htmlspecialchars($lastVisitMsg) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<div class="d-flex">
  <div class="sidebar">
    <h4>Welcome T. <?= htmlspecialchars($row['name']) ?>!</h4>
    <a href="teacherDash.php" class="active">Dashboard</a>
    <a href="addGrade.php">Add Grade</a>
    <a href="viewGrades.php">View Grades</a>
  </div>

  <div class="main w-100">
    <nav class="navbar">
      <a href="teacherDash.php" class="navbar-brand">Teacher Dashboard</a>
      <a href="teacherLogout.php" class="logout-link">Log out</a>
    </nav>

    <div class="container">
      <div class="card">
        <h4>Personal Information</h4>
        <form>
          <div class="mb-3">
            <label class="form-label">Teacher ID</label>
            <input type="text" class="form-control" readonly value="<?= htmlspecialchars($row['id']) ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Teacher Name</label>
            <input type="text" class="form-control" readonly value="<?= htmlspecialchars($row['name']) ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" class="form-control" readonly value="<?= htmlspecialchars($row['email']) ?>">
          </div>
        </form>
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
