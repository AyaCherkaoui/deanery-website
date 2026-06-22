<nav class="nav">
  <a
    href="index.php"
    class="nav-logo"
    aria-label="The Deanery School of Music Home"
  >
    <div class="nav-logo-text">
      <div class="nav-logo-icon">
        <img styles="height:auto, width:50px" src="img/logo.png" alt="logo" />
      </div>
    </div>
  </a>
  <button
    class="nav-toggle"
    id="navToggle"
    aria-label="Toggle navigation"
    aria-expanded="false"
  >
    <span></span>
    <span></span>
    <span></span>
  </button>

  <ul class="nav-links" id="navLinks">
    <li><a href="index.php">Home</a></li>
    <li>
      <a href="Programs.php">Programs <span class="caret">&#8250;</span></a>
      <ul class="dropdown">
        <li><a href="Support.php#register">Registration</a></li>
        <li><a href="Programs.php#scholarships">Scholarships</a></li>
      </ul>
    </li>
    <li>
      <a href="People.php">People <span class="caret">&#8250;</span></a>
      <ul class="dropdown">
        <li><a href="People.php#faculty">Faculty</a></li>
        <li><a href="People.php#staff">Staff</a></li>
        <li><a href="People.php#board">Board of Directors</a></li>
      </ul>
    </li>
    <li>
      <a href="Events.php">Events <span class="caret">&#8250;</span></a>
      <ul class="dropdown">
        <li><a href="Events.php#upcoming">Upcoming Events</a></li>
        <li><a href="Rental.php">Event Rental</a></li>
      </ul>
    </li>
    <li><a href="Contact.php">Contact Us</a></li>
  </ul>

  <div class="nav-buttons" id="navButtons">
    <a href="Support.php#register" class="btn btn-primary">Register</a>
    <a href="Support.php#donate" class="btn btn-secondary">Donate</a>
  </div>
</nav>

<script>
  // Mobile nav toggle
  (function () {
    var toggle = document.getElementById("navToggle");
    var links = document.getElementById("navLinks");
    var buttons = document.getElementById("navButtons");
    if (toggle) {
      toggle.addEventListener("click", function () {
        var expanded = toggle.getAttribute("aria-expanded") === "true";
        toggle.setAttribute("aria-expanded", !expanded);
        links.classList.toggle("open");
        buttons.classList.toggle("open");
      });
    }
  })();
</script>
