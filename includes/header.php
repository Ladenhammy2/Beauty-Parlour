<nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
      <div class="container">
        <a class="navbar-brand" href="index.php">BEAUTY PARLOUR MANAGEMENT SYSTEM </a>
       
        <div class="collapse navbar-collapse" id="ftco-nav">
          <ul class="navbar-nav ml-auto">
            <li class="nav-item active"><a href="home.php" class="nav-link">Home</a></li>
            <li class="nav-item"><a href="services.php" class="nav-link">Services</a></li>
            
            <li class="nav-item"><a href="about.php" class="nav-link">About</a></li>
           
            <li class="nav-item"><a href="contact.php" class="nav-link">Contact</a></li>

            <?php if(!empty($_SESSION['loggedin'])){ ?>
            <li class="nav-item"><a href="my-appointments.php" class="nav-link">My Appointments</a></li>
            <li class="nav-item"><a href="includes/logout.php" class="nav-link">Logout</a></li>
            <?php } else { ?>
            <li class="nav-item"><a href="index.php" class="nav-link">Login</a></li>
            <?php } ?>
          </ul>
        </div>
      </div>
    </nav>