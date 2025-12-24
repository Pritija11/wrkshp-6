<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$host = "localhost";
$dbname = "school_db";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

/* ---------------- CREATE & UPDATE ---------------- */
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    if (empty($_POST["id"])) {
        // CREATE
        $stmt = $conn->prepare("INSERT INTO students (name, email, course) VALUES (:name, :email, :course)");
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':course' => $course
        ]);
    } else {
        // UPDATE
        $stmt = $conn->prepare("UPDATE students SET name=:name, email=:email, course=:course WHERE id=:id");
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':course' => $course,
            ':id' => $_POST['id']
        ]);
    }
}

/* ---------------- DELETE ---------------- */
if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM students WHERE id=:id");
    $stmt->execute([':id' => $_GET['delete']]);
}

/* ---------------- EDIT (FETCH DATA) ---------------- */
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM students WHERE id=:id");
    $stmt->execute([':id' => $_GET['edit']]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
}

/* ---------------- READ ---------------- */
$students = $conn->query("SELECT * FROM students")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student CRUD - Secure</title>
</head>
<body>

<h2><?= $edit ? "Edit Student" : "Add Student" ?></h2>

<form method="POST">
    <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

    Name:<br>
    <input type="text" name="name" required value="<?= $edit['name'] ?? '' ?>"><br><br>

    Email:<br>
    <input type="email" name="email" required value="<?= $edit['email'] ?? '' ?>"><br><br>

    Course:<br>
    <input type="text" name="course" required value="<?= $edit['course'] ?? '' ?>"><br><br>

    <button type="submit" name="submit"><?= $edit ? "Update Student" : "Add Student" ?></button>
</form>

<hr>

<h2>Student List</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Course</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($students as $s): ?>
    <tr>
        <td><?= $s['id'] ?></td>
        <td><?= htmlspecialchars($s['name']) ?></td>
        <td><?= htmlspecialchars($s['email']) ?></td>
        <td><?= htmlspecialchars($s['course']) ?></td>
        <td>
            <a href="?edit=<?= $s['id'] ?>">Edit</a> |
            <a href="?delete=<?= $s['id'] ?>" onclick="return confirm('Delete this student?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
