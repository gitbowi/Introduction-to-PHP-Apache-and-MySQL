<!DOCTYPE html>
<html>
<head>
    <title>Student Records</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }
        .header {
            background-color: #1a2e4a;
            color: white;
            text-align: center;
            padding: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            letter-spacing: 2px;
        }
        .header p {
            margin: 5px 0 0;
            font-size: 13px;
            color: #a0b4c8;
        }
        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .card {
            background: white;
            border-radius: 8px;
            padding: 20px 25px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.1);
        }
        .card h2 {
            margin: 0 0 15px;
            font-size: 18px;
            color: #1a2e4a;
        }
        .btn-add {
            display: inline-block;
            background-color: #1a2e4a;
            color: white;
            padding: 9px 18px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
            margin-bottom: 15px;
        }
        .btn-add:hover { background-color: #243d60; }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        th {
            background-color: #1a2e4a;
            color: white;
            padding: 10px 12px;
            text-align: left;
        }
        td {
            padding: 10px 12px;
            border-bottom: 1px solid #e8edf2;
        }
        tr:hover td { background-color: #f0f4f8; }
        .btn-edit {
            color: #1a2e4a;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
        }
        .btn-delete {
            color: #c0392b;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
            margin-left: 10px;
        }
        .msg {
            background-color: #d4edda;
            color: #155724;
            padding: 10px 15px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>STUDENT RECORDS</h1>
    <p>by Bouie Andrei Martinez</p>
</div>

<div class="container">
    <?php if (isset($_GET['msg'])): ?>
        <div class="msg"><?php echo htmlspecialchars($_GET['msg']); ?></div>
    <?php endif; ?>

    <div class="card">
        <h2>Student Records</h2>
        <a href="add.php" class="btn-add">+ Add New Student</a>
        <table>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Course</th>
                <th>Year Level</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
            <?php
                require 'connect.php';
                $sql = "SELECT * FROM students";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row["id"] . "</td>";
                        echo "<td>" . $row["firstname"] . "</td>";
                        echo "<td>" . $row["lastname"] . "</td>";
                        echo "<td>" . $row["course"] . "</td>";
                        echo "<td>" . $row["year_level"] . "</td>";
                        echo "<td>" . $row["email"] . "</td>";
                        echo "<td>";
                        echo "<a class='btn-edit' href='update.php?id=" . $row["id"] . "'>Edit</a>";
                        echo "<a class='btn-delete' href='delete.php?id=" . $row["id"] . "' onclick=\"return confirm('Delete this student?')\">Delete</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7' style='text-align:center; color:#888;'>No records found.</td></tr>";
                }
                $conn->close();
            ?>
        </table>
    </div>
</div>

</body>
</html>
