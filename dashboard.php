<?php
include_once "config.php";
if (!is_logged_in() || !is_admin()) { header('Location: index.php'); exit; }

// safe queries with error checks
$dept_q = $conn->query("SELECT COUNT(*) AS c FROM departments");
if (!$dept_q) die("DB Error: " . $conn->error);
$departments_count = $dept_q->fetch_assoc()['c'];

$emp_q = $conn->query("SELECT COUNT(*) AS c FROM employees");
if (!$emp_q) die("DB Error: " . $conn->error);
$employees_count = $emp_q->fetch_assoc()['c'];

$user_q = $conn->query("SELECT COUNT(*) AS c FROM users");
if (!$user_q) die("DB Error: " . $conn->error);
$users_count = $user_q->fetch_assoc()['c'];
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>HRMS — Dashboard</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<?php include_once "nav.php"; ?>
<main class="content glass">
  <h2>Admin Dashboard</h2>

  <div class="dashboard-grid">
    <div class="card">
      <h3>Departments</h3>
      <div class="stat"><?= $departments_count ?></div>
    </div>
    <div class="card">
      <h3>Employees</h3>
      <div class="stat"><?= $employees_count ?></div>
    </div>
    <div class="card">
      <h3>Users</h3>
      <div class="stat"><?= $users_count ?></div>
    </div>
  </div>

  <div class="chart-container glass">
    <h3>Employees by Department</h3>
    <canvas id="deptChart"></canvas>
  </div>
</main>

<script>
(async function(){
  // fetch employees with department name
  const res = await fetch('api.php?action=read');
  const data = await res.json();
  const counts = {};
  data.forEach(e=>{
    const d = e.department_name || 'Unassigned';
    counts[d] = (counts[d]||0) + 1;
  });
  const labels = Object.keys(counts);
  const values = labels.map(l=>counts[l]);

  new Chart(document.getElementById('deptChart'), {
    type: 'bar',
    data: {
      labels,
      datasets: [{
        label: 'Employees',
        data: values,
        backgroundColor: 'rgba(77,240,255,0.5)',
        borderColor:'#4df0ff',
        borderWidth:1
      }]
    },
    options:{
      scales:{ y:{ beginAtZero:true } }
    }
  });
})();
</script>
</body>
</html>
