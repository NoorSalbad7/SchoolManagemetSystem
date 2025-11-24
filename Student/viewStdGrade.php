<?php
session_start();
if (!isset($_SESSION['stduser'])) {
    header("Location: studentLogin.php");
    exit();
}

require("connect.php");

$studentId = $_SESSION['stduser']['id'];

$sql = "
  SELECT g.grade, c.id AS course_id, c.name AS course_name
  FROM grades g
  JOIN courses c ON g.course_id = c.id
  WHERE g.students_id = $studentId
  ORDER BY c.name ASC
";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>My Grades</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" />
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
      color: #475569;
    }
    .sidebar h4 {
      font-weight: 600;
      color: #334155;
      margin-bottom: 2rem;
      text-align: center;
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
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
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
    table.dataTable thead th {
      background-color: #bfdbfe;
      color: #334155;
      white-space: nowrap;
    }
    table.dataTable tbody td {
      white-space: nowrap;
      text-align: center;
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
    <h4>Welcome, <?= htmlspecialchars($_SESSION['stduser']['name']); ?></h4>
    <a href="studentDash.php">Dashboard</a>
    <a href="viewStdGrade.php" class="active">My Grades</a>
  </div>

  <div class="main w-100">
    <nav class="navbar">
      <a class="navbar-brand" href="viewStdGrade.php">My Grades</a>
      <a href="stdLogout.php" class="logout-link">Log out</a>

    </nav>

    <div class="container-fluid p-0">

      <div class="card">
        <h4 class="mb-3">Your Grades</h4>

        <div class="table-responsive">
          <table id="gradesTable" class="table table-striped table-bordered nowrap" style="width:100%">
            <thead>
              <tr>
                <th>Course ID</th>
                <th>Course Name</th>
                <th>Grade</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                  <td><?= htmlspecialchars($row['course_id']) ?></td>
                  <td><?= htmlspecialchars($row['course_name']) ?></td>
                  <td><?= htmlspecialchars($row['grade']) ?></td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>

      </div>

    </div>

    <footer class="footer">&copy; <?= date("Y") ?> Noon Educational Site</footer>
  </div>
</div>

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
        lengthMenu: "Show _MENU_ grades per page",
        info: "Showing _START_ to _END_ of _TOTAL_ grades",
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
