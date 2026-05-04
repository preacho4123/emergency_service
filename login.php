<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - CreditPulse</title>
  <link
    href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@300;400;500&family=DM+Sans:wght@300;400;500&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="homepage/emergency-homepage.css">
</head>
<style>
  select.form-input option {
    background-color: #020817;
    color: white;
  }
</style>

<body>
  <div class="background-glow"></div>
  <div class="background-glow2"></div>

  <header>
    <div class="container">
      <div class="header-inner">
        <div class="logo">Emergency<span>Response</span></div>
      </div>
    </div>
  </header>
  

  <main>
    <div class="container auth-wrapper">
      <div class="auth-card fade-up">
        <div class="page-title" style="text-align: center;">Welcome</div>
        <div class="page-heading">Create Account</div>

        <!-- Mock Form -->
        <form action="pbl-work/login2.php" method="POST" >

          <div class="form-group">
            <label class="form-label">Full Name</label>
            <input type="text" class="form-input" placeholder="e.g. Rahul Kumar" required>
          </div>

          <div class="form-group">
            <label class="form-label">Date of Birth</label>
            <input type="date" class="form-input" required>
          </div>

          <div class="form-group">
            <label class="form-label">Mobile Number</label>
            <input type="tel" class="form-input" placeholder="+91 00000 00000" required>
          </div>

          <div class="form-group">
            <label class="form-label">Email Address</label>
            <input type="email" class="form-input" placeholder="name@example.com" required>

          </div>
          <div class="form-group">
            <label class="form-label">Blood Group</label>
            <select class="form-input" required>
              <option value="" disabled selected>Select your blood group</option>
              <option value="A+">A+</option>
              <option value="A-">A-</option>
              <option value="B+">B+</option>
              <option value="B-">B-</option>
              <option value="AB+">AB+</option>
              <option value="AB-">AB-</option>
              <option value="O+">O+</option>
              <option value="O-">O-</option>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label">Password</label>
            <div class="input-wrapper">
              <input type="password" id="password" class="form-input" placeholder="Enter password" required>
              <button type="button" class="toggle-password" onclick="toggleVisibility('password', this)"
                title="Toggle Password Visibility">
                👁️
              </button>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">Confirm Password</label>
            <div class="input-wrapper">
              <input type="password" id="confirm_password" class="form-input" placeholder="Confirm password" required>
              <button type="button" class="toggle-password" onclick="toggleVisibility('confirm_password', this)"
                title="Toggle Password Visibility">
                👁️
              </button>
            </div>
          </div>

          <button type="submit" class="primary-btn btn-block">
            Access Dashboard →
          </button>

        </form>
      </div>
    </div>
  </main>

  <script>
    // Toggle password visibility functionality
    function toggleVisibility(inputId, buttonElement) {
      const input = document.getElementById(inputId);
      if (input.type === "password") {
        input.type = "text";
        // Change icon to eye-slash style (using a different emoji or character if preferred)
        buttonElement.textContent = "🙈";
      } else {
        input.type = "password";
        buttonElement.textContent = "👁️";
      }
    }

    // Mock login function that redirects users seamlessly
    function handleLogin(event) {
      event.preventDefault(); // Stop actual form submission

      // Optional: basic validation to check if passwords match before proceeding
      const pwd = document.getElementById('password').value;
      const confirmPwd = document.getElementById('confirm_password').value;

      if (pwd !== confirmPwd) {
        alert("Passwords do not match!");
        return;
      }

      // Redirect directly to your index file
      window.location.href = 'emergency-locator-v3.html';
    }
  </script>

</body>

</html>