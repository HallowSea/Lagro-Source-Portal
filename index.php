<!doctype html>

<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <meta content="#0B3D2E" name="theme-color" />
    <title>Home · LagroSource Portal</title>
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
          <a aria-current="page" href="index.php">Home</a><a href="about.php">About</a
          ><a href="features.php">Features</a><a href="guide.php">User Guide</a><a href="faq.php">FAQ</a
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
        <section class="public-hero public-home-hero">
          <div class="container public-hero-grid">
            <div class="public-hero-copy">
              <p class="eyebrow">Lagro High School · TLE Department</p>
              <h1>Learn with<br /><em>LagroSource Portal</em></h1>
              <p>
                Access approved learning materials from your TLE teachers. Explore, revisit, and learn at your
                own pace—all with a simple access code.
              </p>
              <div class="public-hero-note">
                <span>No student account required.</span>
              </div>
            </div>
            <section aria-labelledby="access-title" class="public-access-card"><h2 id="access-title">
                Access learning<br class="desktop-break" />
                materials
              </h2>
              <p>Enter the access code provided by your teacher to get started.</p>
              <form action="student-library.php" id="public-access-form" method="get">
                <div class="field">
                  <label for="access-code">Access code</label>
                  <input
                    aria-describedby="access-error"
                    autocapitalize="characters"
                    autocomplete="off"
                    class="input public-code-input"
                    id="access-code"
                    maxlength="40"
                    name="code"
                    placeholder="Enter your access code"
                    required=""
                    spellcheck="false"
                  />
                </div>
                <button class="btn primary public-full-width" type="submit">Access material</button>
              </form>
              <div class="public-access-help">
                <span>Don’t have an access code?</span><strong>Ask your subject teacher.</strong>
              </div>
              <details class="public-demo-hint">
                <summary>Explore with a sample code</summary>
                <p>
                  Use <a class="public-code-fill" href="student-library.php?code=TLE7-DEMO">TLE7-DEMO</a> to open a sample
                  approved resource.
                </p>
              </details>
            </section>
          </div>
        </section>
        <div class="public-benefits">
          <div class="container">
            <span
              >
              Master-teacher reviewed</span
            ><span
              >
              Simple code access</span
            ><span
              >
              Resources for your grade</span
            >
          </div>
        </div>
        <section class="section container public-center">
          <p class="eyebrow">Getting started</p>
          <h2>Learning made simple.</h2>
          <p class="public-section-intro">From your teacher’s code to your next learning moment.</p>
          <ol class="public-step-grid">
            <li class="public-step">
              <div class="public-step-top"><span class="public-step-number">01</span>
              </div>
              <h3>Get your code</h3>
              <p>Receive the code for an approved resource from your TLE subject teacher.</p>
            </li>
            <li class="public-step">
              <div class="public-step-top"><span class="public-step-number">02</span>
              </div>
              <h3>Enter the code</h3>
              <p>Paste it in the access field above. There’s no student account to create.</p>
            </li>
            <li class="public-step">
              <div class="public-step-top"><span class="public-step-number">03</span>
              </div>
              <h3>Start learning</h3>
              <p>Read the instructions, open the material, and explore at your own pace.</p>
            </li>
          </ol>
          <a class="text-link public-section-link" href="guide.php">Read the student guide</a>
        </section>
        <section class="public-white-section">
          <div class="section container public-center">
            <p class="eyebrow">A format for every lesson</p>
            <h2>Learn in different ways.</h2>
            <p class="public-section-intro">
              Visual guides, practical demonstrations, and resources you can revisit.
            </p>
            <div class="public-formats">
              <div class="public-format">
                <strong>PDF files</strong><span>Modules &amp; worksheets</span>
              </div>
              <div class="public-format">
                <strong>Videos</strong><span>Demonstrations &amp; lessons</span>
              </div>
              <div class="public-format">
                <strong>Images</strong><span>Diagrams &amp; visual guides</span>
              </div>
              <div class="public-format">
                <strong>Documents</strong><span>Notes &amp; activity sheets</span>
              </div>
              <div class="public-format">
                <strong>Presentations</strong><span>Slides &amp; lesson outlines</span>
              </div>
            </div>
          </div>
        </section>
        <section class="section container public-community">
          <div aria-label="Illustration of a school building" class="public-school-art" role="img">
            
            <div class="public-art-caption">
              
              <span>Made for our school community</span>
            </div>
          </div>
          <div>
            <p class="eyebrow">Built for our school community</p>
            <h2>Connecting teachers<br />and learners.</h2>
            <p>
              LagroSource Portal brings the TLE Department of Lagro High School together through organized,
              validated educational resources.
            </p>
            <p>Teachers prepare them. Master teachers review them. Students access them with a code.</p>
            <a class="btn secondary" href="about.php">Get to know LagroSource</a>
          </div>
        </section>
        <section class="public-white-section">
          <div class="section container public-faq-preview">
            <div>
              <p class="eyebrow">Need assistance?</p>
              <h2>We’re here to help.</h2>
              <p>Quick answers to get you learning.</p>
              <a class="text-link" href="faq.php">View all frequently asked questions</a>
            </div>
            <div>
              <details class="public-faq-item">
                <summary>
                  Do students need an account?
                </summary>
                <div id="home-faq-0">
                  No. Students only need a valid access code from their teacher. Enter it on the homepage to
                  open the approved learning material.
                </div>
              </details>
              <details class="public-faq-item">
                <summary>
                  Where can I get an access code?
                </summary>
                <div id="home-faq-1">
                  Ask your TLE subject teacher. Each code opens a specific approved material, so use the code
                  for the resource your teacher assigned.
                </div>
              </details>
              <details class="public-faq-item">
                <summary>
                  Why is my access code not working?
                </summary>
                <div id="home-faq-2">
                  Check the code with your teacher. A code may be incorrect, expired, revoked, or linked to a
                  resource that is no longer approved. Ask for a new code when needed.
                </div>
              </details>
            </div>
          </div>
        </section>
        <div class="container public-staff-cta">
          <div>
            <p class="eyebrow">For our educators</p>
            <h2>A home for your teaching resources.</h2>
            <p>Prepare, submit, review, and share from your staff workspace.</p>
          </div>
          <a class="btn primary" href="login.php">Staff login</a>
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
