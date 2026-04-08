<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <!-- Link to Google Fonts for cursive font -->
  <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
  <style type = "text/css">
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
            <a class="nav-link" href="AdminProfile.php"><i class="fas fa-user"></i> Profile</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <h1 align = "center" style="color: white;"> Profile </h1>
  <button onclick="window.location.href='StudentProfile.php';" align = "right">Change View</button>



  <!-- Classes Section -->
  <div class="container mt-5" align = "center" style="color: white;">

    <img src="ProfessorIcon.png" class="rounded-circle" alt="Profile pfp" width = "200">

    <p > Name: Admin </p>
    <p> Email: Admin@montclair.edu </p>
    <p> Password: ****************** </p>
    <p> Phone Number: 201-214-2141 </p>

    <ul>
      <p> Emergency Contact: 201-786-1314 </p>
    </ul>

    <ul> 
      <p> Courses </p>
      <a href = "Database Systems Class.php">
    <p> Database Systems</p> </a>

    <a href = "Java Programming 2 Class.php">
    <p> Java Programming 2</p> </a>

    <a href = " Python Programming 2 Class.php">
    <p> Python Programming 2</p> </a>

    <a href = "Internet Computing Class.php">
    <p> Internet Computing </p> </a>

    </ul>
        
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
