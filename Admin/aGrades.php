<?php 
session_start();
if ($_SESSION['adminuser']) {
    require("connect.php");

    $sql = "SELECT grades.students_id, students.name, grades.course_id, grades.grade 
            FROM grades 
            INNER JOIN students ON grades.students_id = students.id 
            WHERE grade = 'A+'";
    $result = mysqli_query($conn, $sql);
} else {
    header('location:adminLogin.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Excellent Students</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet" />
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to right, #dbeafe, #f0f9ff);
      color: #475569;
      margin: 0; padding: 0;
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
      color: #334155;
      margin-bottom: 2rem;
    }
    .sidebar a {
      color: #475569;
      text-decoration: none;
      display: block;
      margin: 1rem 0;
      font-weight: 500;
      padding: 0.5rem 1rem;
      border-radius: 10px;
    }
    .sidebar a.active, .sidebar a:hover {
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
      display: flex;
      justify-content: space-between;
      color: white;
    }
    .navbar a {
      color: white;
      font-weight: 600;
      text-decoration: none;
    }
    .card {
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
      background: white;
      padding: 2rem;
    }
    .table-responsive {
      overflow-x: auto;
    }
    table.dataTable thead th {
      background-color: #bfdbfe;
      color: #334155;
      white-space: nowrap;
    }
    table.dataTable tbody td {
      white-space: nowrap;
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
    <h4>Welcome Admin!</h4>
    <a href="dashboard.php">Dashboard</a>
    <a href="teachers.php">Teachers</a>
    <a href="students.php">Students</a>
    <a href="courses.php">Courses</a>
    <a href="aGrades.php" class="active">Excellent Students</a>
  </div>

  <div class="main w-100">
    <div class="navbar">
      <a class="navbar-brand" href="aGrades.php">Excellent Students</a>
      <a href="adminLogout.php">Log out</a>
    </div>

    <div class="card">
      <h4 class="mb-3">Students with Grade A+</h4>
      <div class="table-responsive">
        <table id="gradesTable" class="table table-striped table-bordered nowrap" style="width:100%">
          <thead>
            <tr>
              <th>Student ID</th>
              <th>Name</th>
              <th>Course ID</th>
              <th>Grade</th>
            </tr>
          </thead>
          <tbody>
            <?php while($row = mysqli_fetch_assoc($result)) { ?>
              <tr>
                <td><?= $row["students_id"] ?></td>
                <td><?= htmlspecialchars($row["name"]) ?></td>
                <td><?= $row["course_id"] ?></td>
                <td><?= $row["grade"] ?></td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>

    <footer class="footer">
      &copy; <?= date("Y") ?> Noon Educational Site
    </footer>
  </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
  $(document).ready(function () {
    $('#gradesTable').DataTable({
      scrollX: true,
      pageLength: 10,
      lengthChange: true,
      searching: true,
      ordering: true,
      info: true,
      language: {
        search: "🔍 Search:",
        lengthMenu: "Show _MENU_ records per page",
        info: "Showing _START_ to _END_ of _TOTAL_ entries",
        paginate: {
          previous: "Previous",
          next: "Next"
        }
      }
    });
  });
</script>

</body>
</html>
