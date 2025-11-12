<?php
session_start();
include('../includes/db.php');
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM feedbacks ORDER BY date DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <h2>Welcome, Admin!</h2>
  <a href="logout.php">Logout</a>
  <h3>All Feedback</h3>
  <table border="1" cellpadding="10" align="center">
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Message</th>
      <th>Date</th>
      <th>Action</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= htmlspecialchars($row['name']) ?></td>
      <td><?= htmlspecialchars($row['email']) ?></td>
      <td><?= htmlspecialchars($row['message']) ?></td>
      <td><?= $row['date'] ?></td>
      <td><a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this feedback?')">Delete</a></td>
    </tr>
    <?php } ?>
  </table>
</body>
</html>
