
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Announcements</title>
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


  <div class="container">
  <h2 style = "color: white;" align = "center">Calendar</h2>
  <p class="text-success">
  <table class="table table-bordered table-hover table-responsive text-center" style="background-color: #ffffff; font-size: 1.2rem; border-radius: 10px; overflow: hidden;">
  <thead class="thead-dark">
    <tr style="background-color: #333; color: white; font-size: 1.5rem;">
      <th colspan="8">December 2024</th>
    </tr>
  </thead>
  <tr style="background-color: #f8f9fa;">
    <tr>
        <th>  </th>
        <th> Monday </th>        <th> Tuesday </th>    <th> Wednesday</th>
        <th> Thursday </th>      <th> Friday </th>     <th> Saturday </th>
        <th> Sunday </th>
         </th> 
      </tr>
      <tr>
        <th> </th>
        <td> 1</td>        <td> 2 </td>        <td> 3 </td> <td> 4 </td> <td> 5 </td>         <td> 6 </td>        <td> 7 </td>
      </tr>
      <tr>
        <th> </th>
        <td> 8</td>         <td>9 </td>       <td> 10 </td>
        <td> 11 </td>         <td> 12 </td>     <td> 13 </td> <td> 14</td>
      </tr>



      <tr>
        <th> </th>
        <td> 15 </td>         <td> 16 </td>       <td> 17 </td>
        <td> 18 </td>         <td> 19 </td>     <td> 20 </td> <hr /><td> 21 </td>
      </tr>


      <tr>
        <th> </th>
        <td> 22 </td>         <td>23 </td>       <td> 24 </td>
        <td> 25 </td>         <td> 26 </td>     <td> 27 </td> <td> 28 </td>
      </tr>

      <tr>
        <th> </th>
        <td> 29 </td>         <td> 30 </td>       <td> 31 </td>
        <td> 1 </td>        <td> 2 </td>     <td> 3 </td> <td> 4</td>  
      </tr>
</table>

</div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
