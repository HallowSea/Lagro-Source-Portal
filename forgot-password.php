<!doctype html>

<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <meta content="#0B3D2E" name="theme-color" />
    <title>Forgot Password · LagroSource Portal</title>
    <link href="images/favicon.svg" rel="icon" type="image/svg+xml" />
    <link href="style.css" rel="stylesheet" />
  </head>
  <body>
    <a class="skip-link" href="#main-content">Skip to content</a>
    <!-- Header -->
    <header class="public-header">
      <input aria-label="Toggle menu" class="menu-toggle" id="menu-toggle" type="checkbox" />
      <div class="container">
        <a aria-label="LagroSource home" class="brand" href="index.php"
          ><span class="brand-mark">LSP</span
          ><span>LagroSource<small>LEARNING RESOURCE PORTAL</small></span></a
        >
        <!-- Navigation -->
        <nav aria-label="Main navigation" class="public-nav" id="public-nav">
          <a href="index.php">Home</a><a href="about.php">About</a><a href="features.php">Features</a
          ><a href="guide.php">User Guide</a><a href="faq.php">FAQ</a
          >
        </nav>
        <div class="header-actions button-row">
          <a class="btn primary" href="login.php">Staff Login</a
          ><label aria-label="Menu" class="icon-button mobile-menu" for="menu-toggle">
            
          </label>
        </div>
      </div>
    </header>
    <!-- Main content -->
    <main id="main-content" tabindex="-1">
      <div class="public-page">
        <section class="public-simple-hero">
          <div class="container">
            <p class="eyebrow">Staff account assistance</p>
            <h1>Let’s help you get back in.</h1>
            <p>
              Your school administrator manages staff accounts and helps restore access after verifying your
              details.
            </p>
          </div>
        </section>
        <section class="section container public-recovery-grid">
          <div><h2>Forgot your password?</h2>
            <p>
              Contact your school administrator through your usual school communication channel. Give them
              your name and staff email so they can locate your account.
            </p>
            <ol class="public-recovery-steps">
              <li>
                <strong>Prepare your details.</strong
                ><span>Use the form to make a short request you can copy.</span>
              </li>
              <li>
                <strong>Contact the administrator.</strong
                ><span>Send the request through your school’s established channel.</span>
              </li>
              <li>
                <strong>Follow the recovery instructions.</strong
                ><span>The administrator will verify your identity and help you regain access.</span>
              </li>
            </ol>
            <a class="btn secondary" href="login.php">Return to staff login</a>
            <div class="public-recovery-student">
              <h3>Are you a student?</h3>
              <p>
                You do not need a password. Ask your teacher for a valid code and
                <a class="text-link" href="index.php">enter it on the homepage</a>.
              </p>
            </div>
          </div>
          <div class="card public-recovery-form">
            <h2>Prepare an assistance request</h2>
            <p>This creates a message for you to send to your administrator.</p>
            <form action="" id="recovery-form" method="post">
              <div class="field">
                <label for="recovery-name">Full name</label
                ><input
                  autocomplete="name"
                  class="input"
                  id="recovery-name"
                  maxlength="100"
                  name="name"
                  required=""
                />
              </div>
              <div class="field">
                <label for="recovery-email">Staff email</label
                ><input
                  autocomplete="email"
                  class="input"
                  id="recovery-email"
                  maxlength="190"
                  name="email"
                  required=""
                  type="email"
                />
              </div>
              <div class="field">
                <label for="recovery-reason">What do you need help with?</label
                ><select class="select" id="recovery-reason" name="reason">
                  <option value="reset">I forgot my password</option>
                  <option value="account">I need a staff account</option>
                  <option value="scope">My assigned grade levels need updating</option>
                  <option value="access">I cannot access my staff account</option>
                </select>
              </div>
              <button class="btn primary public-full-width" type="submit">Prepare request</button>
            </form>
            <div hidden="" id="recovery-result"></div>
          </div>
        </section>
      </div>
    </main>
    <!-- Footer -->
    <footer class="public-footer">
      <div class="container">
        <div class="footer-grid">
          <div>
            <a aria-label="LagroSource home" class="brand" href="index.php"
              ><span class="brand-mark">LSP</span
              ><span>LagroSource<small>LEARNING RESOURCE PORTAL</small></span></a
            >
            <p>Learning Resource Management System<br />Lagro High School · TLE Department</p>
            <p class="footer-note">A shared space for thoughtful teaching<br />and accessible learning.</p>
          </div>
          <div>
            <h3>Explore</h3>
            <div class="footer-links">
              <a href="index.php">Home</a><a href="about.php">About</a><a href="features.php">Features</a
              ><a href="guide.php">User Guide</a><a href="faq.php">FAQ</a
              >
            </div>
          </div>
          <div>
            <h3>Your resources</h3>
            <div class="footer-links">
              <a href="index.php">Enter an access code</a><a href="student-library.php">Student workspace</a
              ><a href="login.php">Staff sign in</a><a href="guide.php">Access help</a>
            </div>
          </div>
        </div>
        <div class="footer-bottom"><span>© 2026 LagroSource Portal · Built for learning.</span></div>
      </div>
    </footer>
  </body>
</html>
