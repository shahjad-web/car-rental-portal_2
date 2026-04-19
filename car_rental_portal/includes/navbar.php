<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    
    <a class="navbar-brand fw-bold" href="index.php">Car Rental Portal</a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">

        <!-- ✅ Main Menu (No Change) -->
        <li class="nav-item">
          <a class="nav-link" href="index.php">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="cars.php">Cars</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="contact.php">Contact</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="booking-history.php">My Bookings</a>
        </li>

        <?php if(isset($_SESSION['user_id'])) { ?>

        <!-- ✅ User Dropdown -->
        <li class="nav-item dropdown ms-3">
          <a class="nav-link dropdown-toggle d-flex align-items-center" 
             href="#" 
             id="userDropdown" 
             role="button" 
             data-bs-toggle="dropdown"
             aria-expanded="false">

            <!-- User Icon -->
           <img src="assets/images/user.png" 
             alt="User" 
             width="30" 
              height="30" 
              class="rounded-circle me-2">

            <?php echo $_SESSION['user_name']; ?>
          </a>

          <ul class="dropdown-menu dropdown-menu-end shadow">
            <li><a class="dropdown-item" href="profile.php">Profile Settings</a></li>
            <li><a class="dropdown-item" href="testimonials.php">Post Testimonial</a></li>
            <li><a class="dropdown-item" href="subscribers.php">Subscribe</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
          </ul>
        </li>

        <?php } else { ?>

        <li class="nav-item ms-3">
          <a class="nav-link" href="login.php">Login</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="register.php">Register</a>
        </li>

        <?php } ?>

      </ul>
    </div>
  </div>
</nav>