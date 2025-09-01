<?php
require_once "database.php";
require_once "students.php";
include "header.php";

$database = new Database();
$db = $database->getConnection();

$student = new Student($db);
$stmt = $student->readAll();
?>
<h1>Students Attendance</h1>
<a href="add.php"><button>Add Student</button></a>
<table border="1" width="100%">
    <tr>
        <th>Firstname</th>
        <th>Middlename</th>
        <th>Lastname</th>
        <th>Course</th>
        <th>Present</th>
        <th>Absent</th>
        <th>Edit</th>
        <th>Delete</th>
        <th>Mark Present</th>
        <th>Mark Absent</th>
    </tr>
    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) : ?>
        <tr>
            <td><?= htmlspecialchars($row['firstname']) ?></td>
            <td><?= htmlspecialchars($row['middlename']) ?></td>
            <td><?= htmlspecialchars($row['lastname']) ?></td>
            <td><?= htmlspecialchars($row['course']) ?></td>
            <td><?= $row['present'] ?></td>
            <td><?= $row['absent'] ?></td>
            <td><a href="edit.php?id=<?= $row['student_id'] ?>"><button>Edit</button></a></td>
            <td><a href="delete.php?id=<?= $row['student_id'] ?>" onclick="return confirm('Delete this student?');"><button>Delete</button></a></td>
            <td><a href="update_attendance.php?id=<?= $row['student_id'] ?>&type=present"><button>+1 Present</button></a></td>
            <td><a href="update_attendance.php?id=<?= $row['student_id'] ?>&type=absent"><button>+1 Absent</button></a></td>
        </tr>
    <?php endwhile; ?>
</table>
</body>
</html>
