<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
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
        .footer {
            text-align: center;
            font-size: 14px;
            color: #888;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);
        }
         .upcoming-table th {
            background-color: #d1ecf1;
            color: black;
        }
        .completed-table th {
            background-color: #28E44D;
            color: black;
        }
    </style>
</head>
<body>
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
    <h2>Current Assignments <button onclick="window.location.href='Internet Computing Class SV.php'">Switch View</button></h2>
    <table class="upcoming-table">
        <tr>
            <th>Title</th>
            <th>Due Date</th>
            <th>Remove</th>
        </tr>
        <?php if (!empty($upcomingAssignments)): ?>
            <?php foreach ($upcomingAssignments as $assignment): ?>
                <tr>
                    <td><?= htmlspecialchars($assignment['Assigment']) ?></td>
                    <td><?= htmlspecialchars($assignment['AssignDate']) ?></td>
                    <td>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="assignment_id" value="<?= $assignment['UICID'] ?>">
                            <button type="submit" name="delete_assignment" onclick="return confirm('Are you sure you want to delete this assignment?');">Delete</button>
                        </form>
                    </td>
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
    <table class="completed-table">
        <tr>
            <th>Title</th>
            <th>Due Date</th>
            <th>Grade</th>
            <th>Edit Grade</th>
        </tr>
        <?php if (!empty($completedAssignments)): ?>
            <?php foreach ($completedAssignments as $assignment): ?>
                <tr>
                    <td><?= htmlspecialchars($assignment['Assigment']) ?></td>
                    <td><?= htmlspecialchars($assignment['AssignDate']) ?></td>
                    <td><?= htmlspecialchars($assignment['AssignGrad']) ?></td>
                    <td>
                        <!-- Edit Grade Form -->
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="assignment_id" value="<?= $assignment['CICID'] ?>">
                            <input type="text" name="new_grade" value="<?= htmlspecialchars($assignment['AssignGrad']) ?>" required>
                            <button type="submit" name="edit_grade">Edit</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="4">No completed assignments found.</td>
            </tr>
        <?php endif; ?>
    </table>

    <!-- Add Assignment Form -->
    <div class="form-container">
        <h2>Add Assignment</h2>
        <form method="POST">
            <div>
                <label for="assignment-title">Title:</label>
                <input type="text" id="assignment-title" name="assignment-title" required>
            </div>
            <div>
                <label for="due-date">Due Date:</label>
                <input type="date" id="due-date" name="due-date" required>
            </div>
            <button type="submit" name="add_assignment">Add Assignment</button>
        </form>
    </div>
</div>
</body>
</html>













