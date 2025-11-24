<?php
session_start();
if (!isset($_SESSION['tchuser'])) {
    header("Location: teacherLogin.php");
    exit();
}

require("connect.php");

if (!isset($_GET['student_id'], $_GET['course_id'])) {
    header("Location: viewGrades.php?invalid=1");
    exit();
}

$student_id = intval($_GET['student_id']);
$course_id = intval($_GET['course_id']);
$teacherId = $_SESSION['tchuser']['id'];

// جلب بيانات العلامة مع التحقق أن المساق يتبع المعلم الحالي
$sql = "
  SELECT g.grade, s.name AS student_name, c.name AS course_name
  FROM grades g
  JOIN students s ON g.students_id = s.id
  JOIN courses c ON g.course_id = c.id
  WHERE g.students_id = $student_id
    AND g.course_id = $course_id
    AND c.teacher_id = $teacherId
  LIMIT 1
";

$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) !== 1) {
    header("Location: viewGrades.php?invalid=1");
    exit();
}

$gradeData = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Edit Grade</title>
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
    .form-label {
      font-weight: 500;
    }
    .btn-info {
      background-color: #60a5fa;
      border: none;
      font-weight: 600;
      border-radius: 10px;
      padding: 0.5rem 1.2rem;
      color: white;
    }
    .btn-info:hover {
      background-color: #2563eb;
    }
    footer.footer {
      text-align: center;
      padding: 1rem;
      margin-top: 2rem;
      font-size: 0.9rem;
      color: #475569;
    }
    .alert {
      border-radius: 10px;
      padding: 0.75rem 1rem;
      margin-bottom: 1rem;
      font-weight: 600;
    }
  </style>
</head>
<body>

<div class="d-flex">
  <div class="sidebar">
    <h4>Welcome, T. <?= htmlspecialchars($_SESSION['tchuser']['name']); ?></h4>
    <a href="teacherDash.php">Dashboard</a>
    <a href="addGrade.php">Add Grade</a>
    <a href="viewGrades.php" class="active">View Grades</a>
  </div>

  <div class="main w-100">
    <nav class="navbar">
      <a class="navbar-brand" href="viewGrades.php">Back to Grades List</a>
      <a href="teacherLogout.php" class="logout-link">Log out</a>
    </nav>

    <div class="container-fluid p-0">
      <div class="card">
        <h4>Edit Grade</h4>

        <?php if(isset($_GET['updated'])): ?>
          <div class="alert alert-success">تم تحديث العلامة بنجاح.</div>
        <?php elseif(isset($_GET['error'])): ?>
          <div class="alert alert-danger">حدث خطأ أثناء تحديث العلامة.</div>
        <?php elseif(isset($_GET['invalid'])): ?>
          <div class="alert alert-warning">طلب غير صالح.</div>
        <?php endif; ?>

        <form method="post" action="updateGrade.php">
          <input type="hidden" name="student_id" value="<?= $student_id ?>">
          <input type="hidden" name="course_id" value="<?= $course_id ?>">

          <div class="mb-3">
            <label class="form-label">Student Name</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($gradeData['student_name']) ?>" disabled>
          </div>

          <div class="mb-3">
            <label class="form-label">Course Name</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($gradeData['course_name']) ?>" disabled>
          </div>

          <div class="mb-3">
            <label class="form-label">Grade</label>
            <select name="grade" class="form-control" required>
              <?php
              $grades = ['A+', 'A', 'B+', 'B', 'C', 'D', 'F'];
              foreach ($grades as $g) {
                  $selected = ($g === $gradeData['grade']) ? 'selected' : '';
                  echo "<option value=\"$g\" $selected>$g</option>";
              }
              ?>
            </select>
          </div>

          <button type="submit" class="btn btn-info">Update Grade</button>
        </form>
      </div>
    </div>

    <footer class="footer">
      &copy; <?= date("Y") ?> Noon Educational Site
    </footer>
  </div>
</div>

</body>
</html>
