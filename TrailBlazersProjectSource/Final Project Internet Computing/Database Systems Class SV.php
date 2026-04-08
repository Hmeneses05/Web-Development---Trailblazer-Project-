<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <title>Database Systems</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #d3d3d3;
        }
        table tr:nth-child(odd) {
            background-color: #ccc;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        h1 {
            font-size: 3rem;
            text-align: center;
            text-shadow: -6px 5px 6px rgba(0, 0, 0, 0.2);
        }
        h2 {
            font-size: 1.5rem;
            margin-bottom: 15px;
        }
        h3 {
            font-size: 1rem;
            text-align: center;
            margin-bottom: 20px;
        }
        button {
            font-size: 0.8rem;
            padding: 4px 10px;
            margin-left: 10px;
        }
        .completed-assignments tr th {
            background-color: #28E44D;
            color: black;
        }
        .upcoming-assignments tr th {
            background-color: #d1ecf1;
            color: black;
        }
        .navbar-brand {
            font-family: 'Montserrat', sans-serif;
            font-weight: bold;
            font-size: 3.5rem;
            color: #ff6347;
            letter-spacing: 3px;
        }
        .navbar-brand:hover {
            color: #4CAF50;
        }
        .navbar {
            background-color: #333;
        }
        .navbar-nav .nav-link {
            color: #ffffff;
            font-size: 1.1rem;
            transition: color 0.3s ease;
        }
        .navbar-nav .nav-link:hover {
            color: #ff6347;
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">TrailBlazers</a>
            <div class="navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="fas fa-home"></i> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="Calendar.php"><i class="fas fa-calendar-alt"></i> Calendar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="Announcements.php"><i class="fas fa-bullhorn"></i> Announcements</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="StudentProfile.php"><i class="fas fa-user"></i> Profile</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <h1>Database Systems Class</h1>
        <center><h3>Instructor: Mark Henderson</h3></center>

        <?php
        include 'database4.php'; // Use database4.php for DBS_Grades database

        // Fetch upcoming assignments
        $query_upcoming = "SELECT * FROM DBS_Upcoming_Assignments";
        $statement_upcoming = $db->prepare($query_upcoming);
        $statement_upcoming->execute();
        $upcomingAssignments = $statement_upcoming->fetchAll(PDO::FETCH_ASSOC);
        $statement_upcoming->closeCursor();

        // Fetch completed assignments
        $query_completed = "SELECT * FROM DBS_Completed_Assignments";
        $statement_completed = $db->prepare($query_completed);
        $statement_completed->execute();
        $completedAssignments = $statement_completed->fetchAll(PDO::FETCH_ASSOC);
        $statement_completed->closeCursor();

        // Add Assignment Logic
        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_assignment'])) {
            $title = $_POST['assignment-title'];
            $dueDate = $_POST['due-date'];

            try {
                $query = "INSERT INTO DBS_Upcoming_Assignments (Assigment, AssignDate) VALUES (:title, :due_date)";
                $statement = $db->prepare($query);
                $statement->bindValue(':title', $title);
                $statement->bindValue(':due_date', $dueDate);
                $statement->execute();
                $statement->closeCursor();

                header("Location: " . $_SERVER['PHP_SELF']);
                exit;
            } catch (PDOException $e) {
                echo "<p>Error adding assignment: " . $e->getMessage() . "</p>";
            }
        }
        ?>

        <!-- Upcoming Assignments -->
        <h2>Current Assignments<button onclick="window.location.href='Database Systems Class.php'">Switch View</button></h2>
        <table class="upcoming-assignments">
            <tr>
                <th>Title</th>
                <th>Due Date</th>
            </tr>
            <?php foreach ($upcomingAssignments as $assignment): ?>
                <tr>
                    <td><?= htmlspecialchars($assignment['Assigment']) ?></td>
                    <td><?= htmlspecialchars($assignment['AssignDate']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <!-- Completed Assignments -->
        <h2>Completed Assignments</h2>
        <table class="completed-assignments">
            <tr>
                <th>Title</th>
                <th>Due Date</th>
                <th>Grade</th>
            </tr>
            <?php foreach ($completedAssignments as $assignment): ?>
                <tr>
                    <td><?= htmlspecialchars($assignment['Assigment']) ?></td>
                    <td><?= htmlspecialchars($assignment['AssignDate']) ?></td>
                    <td><?= htmlspecialchars($assignment['AssignGrad']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>