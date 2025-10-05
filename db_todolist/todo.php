<?php
session_start();
include 'connect.php';

// ถ้าไม่ได้ล็อกอิน → กลับไปหน้า login
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// เพิ่มงาน
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['subject'])) {
    $subject = $_POST['subject'];
    $detail = $_POST['detail'];
    $date = $_POST['date'];
    $deadline = $_POST['deadline'];

    if (!empty($subject)) {
        $sql = "INSERT INTO workhome (subject, detail, date, deadline, user_id) 
                VALUES ('$subject', '$detail', '$date', '$deadline', '$user_id')";
        $conn->query($sql);
    }
}

// ลบงาน (ตรวจสอบว่าเป็นของ user นี้)
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM workhome WHERE id = $id AND user_id = $user_id");
}

// อัปเดตสถานะเป็นเสร็จแล้ว (ตรวจสอบว่าเป็นของ user นี้)
if (isset($_GET['done'])) {
    $id = $_GET['done'];
    $conn->query("UPDATE workhome SET status = 1 WHERE id = $id AND user_id = $user_id");
}

// ดึงข้อมูลของ user นี้เท่านั้น
$result = $conn->query("SELECT * FROM workhome WHERE user_id = $user_id ORDER BY deadline ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>To Do List</title>
    <style>
        body { font-family: Arial; background: #f9f9f9; padding: 30px; }
        h2 { text-align: center; }
        form { text-align: center; margin-bottom: 30px; }
        input, textarea { padding: 8px; margin: 5px; }
        table { width: 90%; margin: auto; border-collapse: collapse; }
        th, td { padding: 12px; border: 1px solid #ccc; text-align: center; }
        tr.done { background-color: #d2ffd2; }
        .logout { text-align: center; margin-bottom: 20px; }
        .logout {
    display: flex;
    justify-content: center;
    margin-bottom: 30px;
}

.profile-card {
    background: white;
    padding: 15px 25px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    gap: 20px;
    font-size: 18px;
    font-weight: bold;
    color: #333;
}

.btn-logout {
    text-decoration: none;
    background: #4CAF50;
    color: white;
    padding: 8px 16px;
    border-radius: 8px;
    transition: 0.3s;
    font-weight: bold;
}

.btn-logout:hover {
    background: #b40000ff;
}

    </style>
</head>
<body>
   <div class="logout">
    <div class="profile-card">
        <p>👤 Hello: <strong><?= htmlspecialchars($_SESSION['username']); ?></strong></p>
        <a href="logout.php" class="btn-logout">🚪 Logout</a>
    </div>
</div>


    <h2>To Do List</h2>

    <form method="POST">
        <input type="text" name="subject" placeholder="subject" required>
        <input type="text" name="detail" placeholder="detail">
        <input type="date" name="date" required>
        <input type="date" name="deadline" required>
        <input type="submit" value="Add work">
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>subject</th>
            <th>Details</th>
            <th>Date</th>
            <th>deadline</th>
            <th>status</th>
            <th>mark</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr class="<?= $row['status'] ? 'done' : '' ?>">
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['subject']) ?></td>
                <td><?= htmlspecialchars($row['detail']) ?></td>
                <td><?= $row['date'] ?></td>
                <td><?= $row['deadline'] ?></td>
                <td><?= $row['status'] ? 'Done' : 'Doing' ?></td>
                <td>
                    <?php if (!$row['status']): ?>
                        <a href="?done=<?= $row['id'] ?>" style="color:green;">✔ Done</a>
                    <?php endif; ?>
                    <a href="?delete=<?= $row['id'] ?>" style="color:red;" onclick="return confirm('You want to delete it?')">🗑 delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
