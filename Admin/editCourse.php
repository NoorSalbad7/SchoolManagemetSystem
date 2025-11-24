<?php 
session_start();
if (!isset($_SESSION['adminuser'])) {
    header("Location: adminLogin.php");
    exit();
}

require("connect.php");

// جلب بيانات المعلمين للقائمة المنسدلة
$teachersSql = "SELECT id, name FROM teachers";
$teachersResult = mysqli_query($conn, $teachersSql);

// جلب بيانات الكورس المحدد
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $courseSql = "SELECT * FROM courses WHERE id = $id";
    $courseResult = mysqli_query($conn, $courseSql);

    if (mysqli_num_rows($courseResult) == 1) {
        $course = mysqli_fetch_assoc($courseResult);
    } else {
        header("Location: courses.php");
        exit();
    }
} else {
    header("Location: courses.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Edit Course</title>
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
    <h4>Welcome Admin!</h4>
    <a href="dashboard.php">Dashboard</a>
    <a href="teachers.php">Teachers</a>
    <a href="students.php">Students</a>
    <a href="courses.php" class="active">Courses</a>
    <a href="aGrades.php">Excellent Students</a>
  </div>

  <div class="main w-100">
    <nav class="navbar">
      <a class="navbar-brand" href="courses.php">Back to Courses Page</a>
      <a href="adminLogout.php" class="logout-link">Log out</a>
    </nav>

    <div class="container-fluid p-0">
      <div class="card">
        <h4>Edit Course</h4>

        <?php if(isset($_GET['updated'])): ?>
          <div class="alert alert-success">تم تحديث بيانات الكورس بنجاح.</div>
        <?php elseif(isset($_GET['error'])): ?>
          <div class="alert alert-danger">حدث خطأ أثناء تحديث بيانات الكورس.</div>
        <?php elseif(isset($_GET['invalid'])): ?>
          <div class="alert alert-warning">يرجى تعبئة جميع الحقول المطلوبة.</div>
        <?php endif; ?>

        <form method="post" action="updateCourse.php">
          <input type="hidden" name="id" value="<?= $course['id'] ?>">

          <div class="mb-3">
            <label class="form-label">Course Name</label>
            <input name="selectedCourse" type="text" class="form-control" value="<?= htmlspecialchars($course['name']) ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Teacher Name</label>
            <select name="selectedTeacher" class="form-control" required>
              <option disabled>Choose Teacher</option>
              <?php while($row = mysqli_fetch_assoc($teachersResult)): ?>
                <option value="<?= $row['id'] ?>" <?= ($row['id'] == $course['teacher_id']) ? 'selected' : '' ?>>
                  <?= htmlspecialchars($row['name']) ?>
                </option>
              <?php endwhile; ?>
            </select>
          </div>

          <button type="submit" class="btn btn-info">Update Course</button>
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
