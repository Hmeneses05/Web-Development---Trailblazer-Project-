<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <title>Internet Computing</title>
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
            font-size: 1.5rem; /* Smaller h2 */
            margin-bottom: 15px;
        }

        h3 {
            font-size: 1rem; /* Smaller h3 */
            text-align: center;
            margin-bottom: 20px;
        }
         button {
            font-size: 0.8rem; /* Smaller font size for the button */
            padding: 4px 10px; /* Smaller padding */
            margin-left: 10px; /* Add spacing between button and text */
        }
         /* Custom style for the "TrailBlazers" logo with a professional font */
        .navbar-brand {
            font-family: 'Montserrat', sans-serif; /* Apply the Montserrat font */
            font-weight: bold; /* Make the text bold */
            font-size: 3.5rem; /* Increase font size for logo */
            color: #ff6347; /* Change the text color (Tomato color) */
            letter-spacing: 3px; /* Increase space between letters */
        }

        /* Hover effect for the logo */
        .navbar-brand:hover {
            color: #4CAF50; /* Green color when hovered */
        }

        /* Adjust navbar background */
        .navbar {
            background-color: #333; /* Dark background color for the navbar */
        }

        /* Text and icon color for nav links */
        .navbar-nav .nav-link {
            color: #ffffff; /* Set text color to white */
            font-size: 1.1rem; /* Optional: Adjust font size */
            transition: color 0.3s ease; /* Smooth transition for hover effect */
        }

        /* Change text and icon color on hover */
        .navbar-nav .nav-link:hover {
            color: #ff6347; /* Change text color to Tomato when hovered */
        }

        /* Icon color */
        .navbar-nav .nav-link i {
            color: #ffffff; /* Set icon color to white */
        }

        /* Change icon color on hover */
        .navbar-nav .nav-link:hover i {
            color: #ff6347; /* Change icon color to Tomato when hovered */
        }
        .footer {
            text-align: center;
            font-size: 14px;
            color: #888;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);
        }
         .completed-assignments tr th {
        background-color: #28E44D;
        color: black; 
    }
 .upcoming-assignments tr th {
        background-color: #d1ecf1;
        color: black; 
    }
.current-assignments tr th {
        background-color: #808080;
        color: black; 
    }
    </style>
</head>
<body>
     <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <!-- Custom TB logo with professional font -->
            <a class="navbar-brand" href="#">TrailBlazers</a>
            <!-- Remove collapse class to keep navbar expanded on all screen sizes -->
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
    <h1>Internet Computing Class</h1>
    <center><h3>Instructor: John Jenq</h3></center>

    <?php
    include 'database3.php'; // Connecting to database3.php for the Internet Computing database

    // Fetch upcoming assignments
    $query_upcoming = "SELECT * FROM InternetComputing_Upcoming_Assignments";
    $statement_upcoming = $db->prepare($query_upcoming);
    $statement_upcoming->execute();
    $upcomingAssignments = $statement_upcoming->fetchAll(PDO::FETCH_ASSOC);
    $statement_upcoming->closeCursor();

    // Fetch completed assignments
    $query_completed = "SELECT * FROM InternetComputing_Completed_Assignments";
    $statement_completed = $db->prepare($query_completed);
    $statement_completed->execute();
    $completedAssignments = $statement_completed->fetchAll(PDO::FETCH_ASSOC);
    $statement_completed->closeCursor();

    // Add Assignment Logic
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_assignment'])) {
        $title = $_POST['assignment-title'];
        $dueDate = $_POST['due-date'];

        // Insert assignment into the upcoming assignments table
        try {
            $query = "INSERT INTO InternetComputing_Upcoming_Assignments (Assigment, AssignDate) VALUES (:title, :due_date)";
            $statement = $db->prepare($query);
            $statement->bindValue(':title', $title);
            $statement->bindValue(':due_date', $dueDate);
            $statement->execute();
            $statement->closeCursor();
            
            // Redirect to the same page to refresh the data
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        } catch (PDOException $e) {
            echo "<p>Error adding assignment: " . $e->getMessage() . "</p>";
        }
    }

    // Delete Assignment Logic
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['delete_assignment'])) {
        $assignmentId = $_POST['assignment_id'];

        // Delete assignment from the upcoming assignments table
        try {
            $query = "DELETE FROM InternetComputing_Upcoming_Assignments WHERE UICID = :id";
            $statement = $db->prepare($query);
            $statement->bindValue(':id', $assignmentId);
            $statement->execute();
            $statement->closeCursor();
            
            // Redirect to the same page to refresh the data
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        } catch (PDOException $e) {
            echo "<p>Error deleting assignment: " . $e->getMessage() . "</p>";
        }
    }

    // Edit Grade Logic
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['edit_grade'])) {
        $assignmentId = $_POST['assignment_id'];
        $newGrade = $_POST['new_grade'];

        // Update the grade for the completed assignment
        try {
            $query = "UPDATE InternetComputing_Completed_Assignments SET AssignGrad = :new_grade WHERE CICID = :id";
            $statement = $db->prepare($query);
            $statement->bindValue(':new_grade', $newGrade);
            $statement->bindValue(':id', $assignmentId);
            $statement->execute();
            $statement->closeCursor();
            
            // Redirect to the same page to refresh the data
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        } catch (PDOException $e) {
            echo "<p>Error updating grade: " . $e->getMessage() . "</p>";
        }
    }
    ?>


    <!-- Current Assignments -->
    <h2>Current Assignments<button onclick="window.location.href='Internet Computing Class.php'">Switch View</button></h2>

    <table class="upcoming-assignments">
        <tr>
             <th>Title</th>
            <th>Due Date</th>
        </tr>
        <?php if (!empty($upcomingAssignments)): ?>
            <?php foreach ($upcomingAssignments as $assignment): ?>
                <tr>
                    <td><?= htmlspecialchars($assignment['Assigment']) ?></td>
                    <td><?= htmlspecialchars($assignment['AssignDate']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="3">No upcoming assignments found.</td>
            </tr>
        <?php endif; ?>
    </table>

    <!-- Completed Assignments -->
    <h2>Completed Assignments</h2>
    <table class="completed-assignments">
        <tr>
            <th>Title</th>
            <th>Due Date</th>
            <th>Grade</th>
        </tr>
        <?php if (!empty($completedAssignments)): ?>
            <?php foreach ($completedAssignments as $assignment): ?>
                <tr>
                    <td><?= htmlspecialchars($assignment['Assigment']) ?></td>
                    <td><?= htmlspecialchars($assignment['AssignDate']) ?></td>
                    <td><?= htmlspecialchars($assignment['AssignGrad']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="4">No completed assignments found.</td>
            </tr>
        <?php endif; ?>
    </table>
</body>
</html>













