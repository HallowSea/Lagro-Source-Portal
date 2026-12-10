<!doctype html>

<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <meta content="#0B3D2E" name="theme-color" />
    <title>Student Help · LagroSource Portal</title>
    <link href="images/favicon.svg" rel="icon" type="image/svg+xml" />
    <link href="style.css" rel="stylesheet" />
  </head>
  <body>
    <a class="skip-link" href="#main-content">Skip to content</a>
    <div class="app-layout student-layout">
      <input aria-label="Toggle workspace menu" class="menu-toggle" id="sidebar-toggle" type="checkbox" />
      <label aria-label="Close menu" class="sidebar-overlay" for="sidebar-toggle"></label>
      <!-- Sidebar -->
      <aside aria-label="Student visitor navigation" class="app-sidebar" id="app-sidebar">
        <div class="sidebar-brand">
          <a aria-label="LagroSource home" class="brand" href="index.php"
            ><span class="brand-mark">LSP</span
            ><span>LagroSource<small>LEARNING RESOURCE PORTAL</small></span></a
          >
        </div>
        <div class="sidebar-caption">Your learning space</div>
        <!-- Navigation -->
        <nav class="sidebar-nav">
          <a href="student-library.php"
            ><span>My learning space</span></a
          ><a href="student-saved.php"
            ><span>Saved materials</span></a
          ><a aria-current="page" href="student-help.php"
            ><span>Access help</span></a
          >
        </nav>
        <div class="sidebar-bottom"><a href="guide.php"
            ><span>User guide</span></a
          ><a href="index.php"
            ><span>Leave learning space</span></a
          >
        </div>
      </aside>
      <div class="app-main">
        <!-- Header -->
        <header class="app-topbar">
          <label aria-label="Menu" class="icon-button mobile-menu" for="sidebar-toggle">
            
          </label>
          <div class="topbar-context">
            Lagro High School <span class="crumb-sep">/</span> <strong>TLE Department</strong>
          </div>
          <div class="topbar-right">
            <span class="small muted">No account needed</span>
            <div class="topbar-person">
              <span aria-hidden="true" class="avatar">SV</span>
              <div><strong>Your learning space</strong><small>Student visitor</small></div>
            </div>
          </div>
        </header>
        <!-- Main content -->
        <main class="workspace" id="main-content" tabindex="-1">
          <div class="page-heading">
            <div>
              <div class="eyebrow">A little help along the way</div>
              <h1>Let’s keep you learning.</h1>
              <p>Find your code, open your resource and get back to your lesson.</p>
            </div>
          </div>
          <div class="grid-2">
            <section class="card card-body stack">
              <h2 style="font-size: 1.5rem">Access a learning material</h2>
              <div class="list-row">
                <div>
                  <h3>Ask your subject teacher</h3>
                  <p class="small muted">Your teacher shares a code for an approved resource.</p>
                </div>
              </div>
              <div class="list-row">
                <div>
                  <h3>Enter the complete code</h3>
                  <p class="small muted">
                    Copy every letter and number. Hyphens and spaces are handled automatically.
                  </p>
                </div>
              </div>
              <div class="list-row">
                <div>
                  <h3>Read, watch and explore</h3>
                  <p class="small muted">
                    The code opens one material. Add more codes to build your learning space.
                  </p>
                </div>
              </div>
            </section>
            <section class="card card-body stack">
              <h2 style="font-size: 1.5rem">Common questions</h2>
              <details>
                <summary class="summary-link">Do I need to create an account?</summary>
                <p class="small muted mt-10">
                  No. Students enter a teacher-provided access code. Only authorized staff sign in.
                </p>
              </details>
              <details>
                <summary class="summary-link">Why did my resource disappear?</summary>
                <p class="small muted mt-10">
                  The code may have expired or been revoked. Your teacher may also be revising the material.
                  Ask for a current code.
                </p>
              </details>
              <details>
                <summary class="summary-link">Can I save a resource?</summary>
                <p class="small muted mt-10">
                  Yes. Save for later adds it to this tab’s saved list while the code remains valid. It does
                  not extend access or create a student account.
                </p>
              </details>
              <details>
                <summary class="summary-link">Why does a document download?</summary>
                <p class="small muted mt-10">
                  Word and PowerPoint files need a compatible application. PDF, images, video and reading
                  materials can be previewed when supported by your browser.
                </p>
              </details>
            </section>
          </div>
          <section class="card card-body mt-24">
            <form action="student-library.php" class="code-inline" id="student-code-form" method="get">
              <div class="field">
                <label for="student-code-form-code">Have another access code?</label
                ><input
                  aria-describedby="student-code-form-error"
                  autocapitalize="characters"
                  autocomplete="off"
                  class="input code-input"
                  id="student-code-form-code"
                  maxlength="32"
                  name="code"
                  placeholder="Enter your teacher’s code"
                  required=""
                  spellcheck="false"
                />
              </div>
              <button class="btn primary" type="submit">
                
                Open material
              </button>
            </form>
          </section>
          <div class="workspace-footer">
            LagroSource Portal · TLE Department · Learning Resource Management
          </div>
        </main>
      </div>
    </div>
  </body>
</html>
