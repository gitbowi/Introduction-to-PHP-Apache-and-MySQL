<?php
    require 'connect.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id         = (int) $_POST['id'];
        $firstname  = $conn->real_escape_string($_POST['firstname']);
        $lastname   = $conn->real_escape_string($_POST['lastname']);
        $course     = $conn->real_escape_string($_POST['course']);
        $year_level = (int) $_POST['year_level'];
        $email      = $conn->real_escape_string($_POST['email']);

        $sql = "UPDATE students
                SET firstname='$firstname', lastname='$lastname',
                    course='$course', year_level=$year_level, email='$email'
                WHERE id=$id";

        $conn->query($sql);
        $conn->close();
        header("Location: index.php?msg=Student updated successfully!");
        exit();
    }

    $id = (int) $_GET['id'];
    $sql = "SELECT * FROM students WHERE id=$id";
    $result = $conn->query($sql);
    $student = $result->fetch_assoc();
    $conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Student</title>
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
            max-width: 500px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .card {
            background: white;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.1);
        }
        .card h2 {
            margin: 0 0 20px;
            font-size: 18px;
            color: #1a2e4a;
        }
        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }
        input, select {
            width: 100%;
            padding: 9px 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
            box-sizing: border-box;
        }
        .btn-save {
            background-color: #1a2e4a;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
        }
        .btn-save:hover { background-color: #243d60; }
        .btn-cancel {
            color: #555;
            text-decoration: none;
            font-size: 14px;
            margin-left: 15px;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>STUDENT RECORDS</h1>
    <p>by Bouie Andrei Martinez</p>
</div>

<div class="container">
    <div class="card">
        <h2>Update Student</h2>
        <form method="POST" action="update.php">
            <input type="hidden" name="id" value="<?php echo $student['id']; ?>">

            <label>First Name</label>
            <input type="text" name="firstname" required value="<?php echo $student['firstname']; ?>">

            <label>Last Name</label>
            <input type="text" name="lastname" required value="<?php echo $student['lastname']; ?>">

            <label>Course</label>
            <select name="course" required>
                <option value="BSIT" <?php if ($student['course'] == 'BSIT') echo 'selected'; ?>>BSIT</option>
                <option value="BSCS" <?php if ($student['course'] == 'BSCS') echo 'selected'; ?>>BSCS</option>
                <option value="BSIS" <?php if ($student['course'] == 'BSIS') echo 'selected'; ?>>BSIS</option>
            </select>

            <label>Year Level</label>
            <select name="year_level" required>
                <option value="1" <?php if ($student['year_level'] == 1) echo 'selected'; ?>>1st Year</option>
                <option value="2" <?php if ($student['year_level'] == 2) echo 'selected'; ?>>2nd Year</option>
                <option value="3" <?php if ($student['year_level'] == 3) echo 'selected'; ?>>3rd Year</option>
                <option value="4" <?php if ($student['year_level'] == 4) echo 'selected'; ?>>4th Year</option>
            </select>

            <label>Email</label>
            <input type="email" name="email" required value="<?php echo $student['email']; ?>">

            <button type="submit" class="btn-save">Update Student</button>
            <a href="index.php" class="btn-cancel">Cancel</a>
        </form>
    </div>
</div>

</body>
</html>
