<?php 

session_start();
/*
if($_SERVER['REQUEST_METHOD'] == "POST") {
  header('Location: pages/register.php');
}
*/
ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL); 
$successMessage = (isset($_SESSION['successMessage']) ? $_SESSION['successMessage'] : null);

unset($_SESSION['successMessage']);

$query = "SELECT * FROM personal_infos";

$host = "localhost";
$username = "root";
$password = "";
$database = "ss_form";

$conn = new mysqli($host, $username, $password, $database);

if($conn->connect_error) {
  die("Connection Failed: " . $conn->connect_error);
}

$result = $conn->query($query);

?>

<!DOCTYPE html>
<html>
<head>
  <title>E-1 Personal Record</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
</head>
<body>
  <main>
    <a href="pages/register.php">Add</a>
      <?php
      if($successMessage) {
      ?>
    <div class="success-message-container">
        <h2><?php echo $successMessage ?></h2>
        <?php
        }
        ?>
    </div>
    <table>
      <tr class="table-headers">
        <th>ID</th>
        <th>Last Name</th>
        <th>First Name</th>
        <th>Email Address</th>
        <th>Actions</th>
      </tr>
        <?php 
          while($row = $result->fetch_assoc()) {
        ?>
          <tr class="table-items">
              <td><?php echo $row['id']; ?></td>
              <td><?php echo $row['last_name']; ?></td>
              <td><?php echo $row['first_name']; ?></td>
              <td><?php echo $row['email_address']; ?></td>
              <td>
              <a href="pages/edit-registrant.php?id=<?php echo $row['id']; ?>">Edit</a>
              <a href="controllers/delete-record.php?id=<?php echo $row['id']; ?>">Delete</a>
              </td>
            </tr>
        <?php
          }
        ?>
    </table>
  </main>
</body>
</html>
