<!DOCTYPE html>
<html>
<head>
<title>Teacher Dashboard - LearnHub</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-4">
  <a class="navbar-brand fw-bold" href="index.php">🎓 LearnHub - Teacher</a>
  <div><a href="index.php" class="text-white text-decoration-none mx-2">Home</a> <a href="#" class="btn btn-light btn-sm">Logout</a></div>
</nav>

<div class="container mt-4">
  <h2>👨‍🏫 Welcome, Teacher Ayan Ali!</h2>
  <p class="text-muted">Apne courses manage karo aur earning dekho</p>

  <div class="row mt-4">
    <div class="col-md-3"><div class="card text-center p-3 shadow"><h2>4</h2><p>My Courses</p></div></div>
    <div class="col-md-3"><div class="card text-center p-3 shadow"><h2>1,240</h2><p>Total Students</p></div></div>
    <div class="col-md-3"><div class="card text-center p-3 shadow"><h2>⭐ 4.9</h2><p>Average Rating</p></div></div>
    <div class="col-md-3"><div class="card text-center p-3 shadow"><h2>Rs. 85,000</h2><p>Total Earning</p></div></div>
  </div>

  <div class="card shadow p-4 mt-4">
    <h4>➕ Add New Course</h4>
    <form>
      <input type="text" class="form-control mb-2" placeholder="Course Title - jaise Complete Python Course">
      <input type="text" class="form-control mb-2" placeholder="Price - Rs. me">
      <textarea class="form-control mb-2" placeholder="Course Description..."></textarea>
      <button type="button" class="btn btn-dark w-100">Publish Course 🚀</button>
    </form>
  </div>

  <h4 class="mt-4">📚 My Courses</h4>
  <table class="table table-bordered bg-white shadow">
    <tr><th>Course</th><th>Students</th><th>Earning</th><th>Status</th></tr>
    <tr><td>Complete Web Development</td><td>650</td><td>Rs. 45,000</td><td><span class="badge bg-success">Published</span></td></tr>
    <tr><td>Logo & Graphic Designing</td><td>320</td><td>Rs. 25,000</td><td><span class="badge bg-success">Published</span></td></tr>
    <tr><td>Python Masterclass</td><td>0</td><td>Rs. 0</td><td><span class="badge bg-warning">Draft</span></td></tr>
  </table>
</div>

<footer class="bg-dark text-white text-center p-3 mt-4">© 2026 LearnHub - All Rights Reserved</footer>
</body>
</html>
