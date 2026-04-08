<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Current Classes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <!-- Link to Google Fonts for cursive font -->
  <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
  <style>
    /* Set the background color of the entire page */
    body {
      background-color: #a6a6a6; /* Apply the desired background color */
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

    /* Adjust card background color */
    .class-card {
      background-color: #ffffff; /* Set the background of class cards to white */
      border-radius: 10px; /* Rounded corners for cards */
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Light shadow for cards */
    }

    /* Make the icons and text white */
    .navbar-nav .nav-link {
      color: #ffffff; /* Set text color to white */
    }

    /* Change icon and text color on hover */
    .navbar-nav .nav-link:hover {
      color: #ff6347; /* Change icon and text color to Tomato when hovered */
    }

    /* Make the icons white */
    .navbar-nav .nav-link i {
      color: #ffffff; /* Set icon color to white */
    }

    /* Change icon color on hover */
    .navbar-nav .nav-link:hover i {
      color: #ff6347; /* Change icon color to Tomato when hovered */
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

  <!-- Classes Section -->
  <div class="container mt-5">
    <div class="row">
      <!-- Class Cards -->
      <div class="col-md-6 mb-4">
        <div class="class-card" style="background-color: #d3e6d0;">
          <img src="codeback.jpg" alt="Python Programming 2">
          <div class="card-content">
              <h5>Python Programming 2</h5>
              <a href="Python Programming 2 Class SV.php">
              <p>To Do: None</p>
              <div class="grade-circle">A</div>
            </a>
          </div>
        </div>
      </div>

      <div class="col-md-6 mb-4">
        <div class="class-card" style="background-color: #cde3f7;">
          <img src="inter.jpg" alt="Internet Computing">
          <div class="card-content">
              <h5>Internet Computing</h5>
              <a href="Internet Computing Class SV.php">
              <p>To Do: Assignment 5 - Due 12/8/24</p>
              <div class="grade-circle">B</div>
            </a>
          </div>
        </div>
      </div>

      <div class="col-md-6 mb-4">
        <div class="class-card" style="background-color: #e7d6f5;">
          <img src="data.jpg" alt="Database Systems">
          <div class="card-content">
              <h5>Database Systems</h5>
             <a href="Database Systems Class SV.php">
              <p>To Do: Assignment 5 - Due 12/11/24</p>
              <div class="grade-circle">B+</div>
            </a>
          </div>
        </div>
      </div>

      <div class="col-md-6 mb-4">
        <div class="class-card" style="background-color: #f4c5c5;">
          <img src="java.jpg" alt="Java Programming 2">
          <div class="card-content">
              <h5>Java Programming 2</h5>
              <a href="Java Programming 2 Class SV.php">
              <p>To Do: Project Checkpoint 1 - Due 12/24/24</p>
              <div class="grade-circle">A+</div>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
