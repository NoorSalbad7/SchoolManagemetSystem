<?php 
session_start();

if ($_SESSION['adminuser']) {
    require('connect.php');
    $sql = "SELECT * FROM teachers";
    $result = mysqli_query($conn, $sql);
} else {
    header('Location: adminLogin.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Teachers</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" />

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
      color: #475569;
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
    a.btn-info {
      margin: 1rem 0;
      background-color: #60a5fa;
      border: none;
      font-weight: 600;
      border-radius: 10px;
      padding: 0.5rem 1.2rem;
      color: white;
      text-decoration: none;
      display: inline-block;
    }
    a.btn-info:hover {
      background-color: #2563eb;
    }
    i.fa {
      cursor: pointer;
      font-size: 1.1rem;
    }
    i.fa-pencil {
      color: orange;
    }
    i.fa-trash {
      color: red;
    }
    .alert {
      border-radius: 12px;
      font-weight: 600;
      margin-bottom: 1rem;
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
    <a href="teachers.php" class="active">Teachers</a>
    <a href="students.php">Students</a>
    <a href="courses.php">Courses</a>
    <a href="aGrades.php">Excellent Students</a>
  </div>

  <div class="main w-100">
    <div class="navbar">
      <a class="navbar-brand" href="teachers.php">Teachers</a>
      <a href="adminLogout.php">Log out</a>
    </div>

    <div class="container-fluid p-0">

      <?php if (isset($_GET['deleted'])): ?>
        <div class="alert alert-success">تم حذف المعلم بنجاح.</div>
      <?php elseif (isset($_GET['invalid'])): ?>
        <div class="alert alert-warning">طلب غير صالح.</div>
      <?php endif; ?>

      <div class="card">
        <h4 class="mb-3">Teachers Information</h4>
        <div class="table-responsive">
          <table id="teachersTable" class="table table-striped table-bordered nowrap" style="width:100%">
            <thead>
              <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Password</th>
                <th>Edit</th>
                <th>Delete</th>
              </tr>
            </thead>
            <tbody>
              <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                  <td><?= $row['id'] ?></td>
                  <td><?= htmlspecialchars($row['name']) ?></td>
                  <td><?= htmlspecialchars($row['email']) ?></td>
                  <td><?= htmlspecialchars($row['password']) ?></td>
                  <td>
                    <a href="edit_teacher_form.php?id=<?= $row['id'] ?>" title="Edit">
                      <i class="fa fa-pencil"></i>
                    </a>
                  </td>
                  <td>
                    <a href="deleteTeacher.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this teacher?');" title="Delete">
                      <i class="fa fa-trash"></i>
                    </a>
                  </td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
          <a href="teachersForm.php" class="btn btn-info">Add A Teacher</a>
        </div>
      </div>

    </div>

    <footer class="footer">
      &copy; <?= date("Y") ?> Noon Educational Site
    </footer>
  </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
  $(document).ready(function () {
    $('#teachersTable').DataTable({
      scrollX: true,
      pageLength: 10,
      lengthChange: true,
      searching: true,
      ordering: true,
      info: true,
      language: {
        search: "🔍 Search:",
        lengthMenu: "Show _MENU_ teachers per page",
        info: "Showing _START_ to _END_ of _TOTAL_ teachers",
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
