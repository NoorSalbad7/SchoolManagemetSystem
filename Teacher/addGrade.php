<?php
session_start();
if (!isset($_SESSION['tchuser'])) {
    header("Location: teacherLogin.php");
    exit();
}

require("connect.php");

// حفظ الدرجة
if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['selectedStd'], $_POST['selectedCrs'], $_POST['selectedGrade'])
) {
    $student_id = intval($_POST['selectedStd']);
    $course_id  = intval($_POST['selectedCrs']);
    $grade      = mysqli_real_escape_string($conn, trim($_POST['selectedGrade']));

    if ($student_id === 0 || $course_id === 0 || empty($grade)) {
        $error = "Invalid student, course, or grade selection.";
    } else {
        $checkSQL = "SELECT 1 FROM grades WHERE students_id = $student_id AND course_id = $course_id";
        $res = mysqli_query($conn, $checkSQL);

        if (!$res) {
            $error = "Database check error: " . mysqli_error($conn);
        } else {
            if (mysqli_num_rows($res) > 0) {
                $sql = "UPDATE grades SET grade = '$grade' WHERE students_id = $student_id AND course_id = $course_id";
            } else {
                $sql = "INSERT INTO grades (students_id, course_id, grade) VALUES ($student_id, $course_id, '$grade')";
            }

            if (mysqli_query($conn, $sql)) {
                header("Location: addGrade.php?add=success");
                exit();
            } else {
                $error = "Failed to save grade: " . mysqli_error($conn);
            }
        }
    }
}

// جلب الطلاب والمساقات
$stdNameSQL  = "SELECT id, name FROM students";
$stdNames    = mysqli_query($conn, $stdNameSQL);

$teacherId   = $_SESSION['tchuser']['id'];
$courseSQL   = "SELECT id, name FROM courses WHERE teacher_id = $teacherId";
$courseNames = mysqli_query($conn, $courseSQL);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Add Grade</title>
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
    .form-label {
      font-weight: 500;
      color: #334155;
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
  </style>
</head>
<body>

<div class="d-flex">
  <div class="sidebar">
    <h4>Welcome, T. <?= htmlspecialchars($_SESSION['tchuser']['name']); ?></h4>
    <a href="teacherDash.php">Dashboard</a>
    <a href="addGrade.php" class="active">Add Grade</a>
    <a href="viewGrades.php">View Grades</a>
  </div>

  <div class="main w-100">
    <nav class="navbar">
      <span class="navbar-brand">Add Grade</span>
      <a href="teacherLogout.php" class="logout-link">Log out</a>
    </nav>

    <div class="container-fluid p-0">
      <div class="card">
        <h4>Add Grade</h4>

        <?php if (isset($_GET['add']) && $_GET['add'] === 'success'): ?>
          <div class="alert alert-success">Grade saved successfully.</div>
        <?php elseif (isset($error)): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="addGrade.php" method="post">
          <div class="mb-3">
            <label class="form-label">Student Name</label>
            <select name="selectedStd" class="form-control" required>
              <option disabled selected>Select a student</option>
              <?php while ($r = mysqli_fetch_assoc($stdNames)) { ?>
                <option value="<?= $r['id']; ?>"><?= htmlspecialchars($r['name']); ?></option>
              <?php } ?>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Course Name</label>
            <select name="selectedCrs" class="form-control" required>
              <option disabled selected>Select a course</option>
              <?php while ($c = mysqli_fetch_assoc($courseNames)) { ?>
                <option value="<?= $c['id']; ?>"><?= htmlspecialchars($c['name']); ?></option>
              <?php } ?>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Grade</label>
            <select name="selectedGrade" class="form-control" required>
              <option disabled selected>Select grade</option>
              <option value="A+">A+</option>
              <option value="A">A</option>
              <option value="B+">B+</option>
              <option value="B">B</option>
              <option value="C">C</option>
              <option value="D">D</option>
              <option value="F">F</option>
            </select>
          </div>

          <button type="submit" class="btn btn-info">Save Grade</button>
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
