<!doctype html>

<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <meta content="#0B3D2E" name="theme-color" />
    <title>Features · LagroSource Portal</title>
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
          <a href="index.php">Home</a><a href="about.php">About</a
          ><a aria-current="page" href="features.php">Features</a><a href="guide.php">User Guide</a
          ><a href="faq.php">FAQ</a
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
        <section class="public-hero public-features-hero">
          <div aria-hidden="true" class="public-hero-orbit"></div>
          <div class="container public-features-hero-grid">
            <div>
              <p class="eyebrow">The tools for better resource sharing</p>
              <h1>One platform.<br /><em>Every learning resource.</em></h1>
              <p>
                From the teacher’s first draft to the student’s next lesson, keep materials organized and the
                review process clear.
              </p>
              <a class="btn public-light-btn" href="guide.php">See how it works</a>
            </div>
            <div
              aria-label="Illustration of the resource approval workflow"
              class="public-feature-illustration"
              role="img"
            >
              <div class="public-mini-window">
                <div class="public-mini-window-head">
                  <span
                    >
                    My teaching resources</span
                  ><span class="public-mini-dot"></span>
                </div>
                <div class="public-mini-resource">
                  <span class="public-mini-file"
                    ></span>
                  <div><strong>Food safety essentials</strong><span>TLE · Grade 7 · PDF</span></div>
                  <span class="public-mini-approved"
                    >
                    Approved</span
                  >
                </div>
                <div class="public-mini-resource">
                  <span class="public-mini-file"
                    ></span>
                  <div><strong>Tools for the task</strong><span>TLE · Grade 8 · Video</span></div>
                  <span class="public-mini-pending"
                    >
                    In review</span
                  >
                </div>
                <div class="public-mini-code">
                  <span>READY TO SHARE</span><strong>TLE7-DEMO</strong
                  >
                </div>
              </div>
              <div class="public-feature-stamp">
                <span>Reviewed.<br /><strong>Ready for learning.</strong></span>
              </div>
            </div>
          </div>
        </section>
        <section class="section container">
          <div class="public-center">
            <p class="eyebrow">Built around your role</p>
            <h2>The right tools for everyone.</h2>
            <p class="public-section-intro">
              Explore how each member of the school community uses LagroSource.
            </p>
          </div>
          <input checked="" class="role-radio" id="role-student" name="feature-role" type="radio" />
          <input class="role-radio" id="role-teacher" name="feature-role" type="radio" />
          <input class="role-radio" id="role-master" name="feature-role" type="radio" />
          <input class="role-radio" id="role-admin" name="feature-role" type="radio" />
          <div aria-label="Explore features by role" class="public-role-tabs">
            <label class="public-role-tab" for="role-student"> Students</label><label class="public-role-tab" for="role-teacher"> Teachers</label><label class="public-role-tab" for="role-master"> Master teachers</label><label class="public-role-tab" for="role-admin"> Administrators</label>
          </div>
          <div
                        class="public-feature-panel feature-panel-student"
          >
            <div class="public-feature-panel-copy">
              <p class="eyebrow">For students</p>
              <h2>Your material, one code away.</h2>
              <p>
                Keep your attention on the lesson. A teacher’s code takes you straight to the resource and its
                instructions.
              </p>
              <a class="btn primary" href="index.php">Enter an access code</a>
            </div>
            <div class="public-feature-benefits">
              <article><div>
                  <h3>Access without an account</h3>
                  <p>Enter a valid code to open the approved material.</p>
                </div>
              </article>
              <article><div>
                  <h3>A focused learning workspace</h3>
                  <p>Find the resources you have opened during this session.</p>
                </div>
              </article>
              <article><div>
                  <h3>Use the format that fits</h3>
                  <p>View supported files and download materials when allowed.</p>
                </div>
              </article>
              <article><div>
                  <h3>Keep useful resources close</h3>
                  <p>Save a shortcut in your current workspace for easy return.</p>
                </div>
              </article>
            </div>
          </div>
          <div class="public-feature-panel feature-panel-teacher">
            <div class="public-feature-panel-copy">
              <p class="eyebrow">For teachers</p>
              <h2>Prepare once. Share with a code.</h2>
              <p>Create learning materials, send them for review, and hand students a simple access code when a resource is approved.</p>
              <a class="btn primary" href="login.php">Staff login</a>
            </div>
            <div class="public-feature-benefits">
              <article><div>
                  <h3>Create in any format</h3>
                  <p>Upload PDFs, images, videos, documents or write a reading directly.</p>
                </div>
              </article>
              <article><div>
                  <h3>Submit for review</h3>
                  <p>Send a draft to a master teacher and see its status at a glance.</p>
                </div>
              </article>
              <article><div>
                  <h3>Share with access codes</h3>
                  <p>Generate, track and revoke codes for each approved material.</p>
                </div>
              </article>
              <article><div>
                  <h3>Keep everything organized</h3>
                  <p>Find your drafts, approved and returned materials in one place.</p>
                </div>
              </article>
            </div>
          </div>
          <div class="public-feature-panel feature-panel-master">
            <div class="public-feature-panel-copy">
              <p class="eyebrow">For master teachers</p>
              <h2>Review with clarity.</h2>
              <p>A focused queue shows what is waiting for you, so every resource is checked before it reaches a student.</p>
              <a class="btn primary" href="login.php">Staff login</a>
            </div>
            <div class="public-feature-benefits">
              <article><div>
                  <h3>A clear review queue</h3>
                  <p>See submitted materials by grade and subject, oldest first.</p>
                </div>
              </article>
              <article><div>
                  <h3>Approve or return</h3>
                  <p>Approve a material or send it back with feedback for revision.</p>
                </div>
              </article>
              <article><div>
                  <h3>Review history</h3>
                  <p>Look back at past decisions and the notes that came with them.</p>
                </div>
              </article>
              <article><div>
                  <h3>Approved library</h3>
                  <p>Browse every approved resource in your department.</p>
                </div>
              </article>
            </div>
          </div>
          <div class="public-feature-panel feature-panel-admin">
            <div class="public-feature-panel-copy">
              <p class="eyebrow">For administrators</p>
              <h2>Keep the whole portal in order.</h2>
              <p>Manage who has access, how materials are classified, and what has happened across the platform.</p>
              <a class="btn primary" href="login.php">Staff login</a>
            </div>
            <div class="public-feature-benefits">
              <article><div>
                  <h3>Staff accounts</h3>
                  <p>Add teachers and master teachers, and activate or deactivate accounts.</p>
                </div>
              </article>
              <article><div>
                  <h3>Subjects and grades</h3>
                  <p>Maintain the categories that keep materials easy to find.</p>
                </div>
              </article>
              <article><div>
                  <h3>Audit trail</h3>
                  <p>Review a record of important actions across the portal.</p>
                </div>
              </article>
              <article><div>
                  <h3>Portal settings</h3>
                  <p>Adjust platform-wide options from one settings page.</p>
                </div>
              </article>
            </div>
          </div>
        </section>
        <section class="public-process-section">
          <div class="section container public-feature-assurance">
            <div>
              <p class="eyebrow">Quality before sharing</p>
              <h2>A review step <br />that makes a difference.</h2>
              <p>
                A material becomes available to students only after a master teacher approves it. Feedback and
                revision help keep resources useful, clear, and appropriate for the intended grade.
              </p>
              <a class="text-link" href="about.php">Learn about the resource process</a>
            </div>
            <div class="public-approval-flow">
              <div>
                <span
                  ><strong>Prepared by a teacher</strong><small>Organized for the right grade</small></span
                >
              </div>
              <div>
                <span
                  ><strong>Reviewed by a master teacher</strong
                  ><small>Approved or returned with feedback</small></span
                >
              </div>
              <div>
                <span
                  ><strong>Shared through a code</strong><small>Only the approved material opens</small></span
                >
              </div>
            </div>
          </div>
        </section>
        <section class="section container public-center">
          <p class="eyebrow">Flexible learning materials</p>
          <h2>Support the way your lesson works.</h2>
          <p class="public-section-intro">
            Choose a format for the topic. Add context and instructions for the learner.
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
          <div class="public-feature-footnote">
            <span
              >
              Written lessons are supported too.</span
            >
            <p>
              Word and PowerPoint resources open in compatible apps after download. Teachers can provide PDFs
              for a more convenient browser preview.
            </p>
          </div>
        </section>
        <div class="container public-staff-cta">
          <div>
            <p class="eyebrow">Ready to get started?</p>
            <h2>Your next resource is within reach.</h2>
            <p>Enter your teacher’s code or sign in to your staff workspace.</p>
          </div>
          <div class="button-row">
            <a class="btn primary" href="index.php">Access a material</a
            ><a class="btn secondary" href="login.php">Staff login</a>
          </div>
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
