<!doctype html>

<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <meta content="#0B3D2E" name="theme-color" />
    <title>Staff Login · LagroSource Portal</title>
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
        <div class="container public-auth-container">
          <section class="auth-layout">
            <!-- Sidebar -->
            <aside class="public-auth-brand">
              <div aria-hidden="true" class="public-hero-orbit"></div>
              <p class="eyebrow">Lagro High School · TLE Department</p>
              <h1>Resources that <br />help learning <br /><em>move forward.</em></h1>
              <p>A dedicated workspace for teachers, master teachers, and administrators.</p>
              <span class="public-auth-school">LAGROSOURCE PORTAL</span>
            </aside>
            <div class="public-auth-form">
              <a class="text-link public-back-link" href="index.php"
                >
                Back to home</a
              >
              <p class="eyebrow">Staff workspace</p>
              <h2>Welcome back.</h2>
              <p class="public-auth-intro">Sign in to manage your learning resources.</p>
              <form action="login.php" id="public-login-form" method="post">
                <div class="field">
                  <label for="login-email">Staff email</label
                  ><input
                    autocomplete="username"
                    class="input"
                    id="login-email"
                    maxlength="190"
                    name="email"
                    placeholder="Your staff email address"
                    required=""
                    type="email"
                  />
                </div>
                <div class="field">
                  <div class="public-label-row">
                    <label for="login-password">Password</label
                    ><a class="text-link" href="forgot-password.php">Forgot password?</a>
                  </div>
                  <div class="public-password-field">
                    <input
                      autocomplete="current-password"
                      class="input"
                      id="login-password"
                      name="password"
                      placeholder="Enter your password"
                      required=""
                      type="password"
                    />
                  </div>
                </div>
                <button class="btn primary public-full-width" type="submit">Sign in</button>
              </form>
              <p class="public-account-note">
                Need a staff account?
                <a class="text-link" href="forgot-password.php">Contact your school administrator.</a>
              </p>
              <details class="public-demo-login">
                <summary>Try a demo workspace</summary>
                <p>
                  Choose a role to fill the demonstration credentials. All accounts and resources are sample
                  data.
                </p>
                <div class="public-demo-roles">
                  <a href="teacher-dashboard.php">Teacher</a><a href="master-dashboard.php">Master teacher</a><a href="admin-dashboard.php">Administrator</a>
                </div>
                <p class="public-demo-password">Demo password: <code>Demo@12345</code></p>
              </details>
              <div class="public-student-reminder">
                
                <p>
                  <strong>Here to learn?</strong> Students use an access code on the
                  <a class="text-link" href="index.php">homepage</a>. No login needed.
                </p>
              </div>
            </div>
          </section>
        </div>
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
