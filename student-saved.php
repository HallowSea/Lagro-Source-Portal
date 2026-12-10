<!doctype html>

<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <meta content="#0B3D2E" name="theme-color" />
    <title>Student Saved · LagroSource Portal</title>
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
          ><a aria-current="page" href="student-saved.php"
            ><span>Saved materials</span></a
          ><a href="student-help.php"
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
              <div class="eyebrow">Your TLE resources</div>
              <h1>Saved materials</h1>
              <p>Keep useful resources close while you learn.</p>
            </div>
            <span class="badge approved"
              >
              No student login</span
            >
          </div>
          <section aria-label="Open another material" class="card card-body">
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
            <p class="help-text">
              Only the resources you unlock are shown. Your learning space lasts for this browser tab.
            </p>
          </section>
          <div class="subheading">
            <h2>Your saved list <span class="badge">0</span></h2>
            <span class="small muted">Approved by your master teacher</span>
          </div>
          <form action="" class="toolbar" id="student-filter" method="get">
            <div class="search-field">
              <label class="sr-only" for="student-search">Search your materials</label
              ><input
                class="input"
                id="student-search"
                name="q"
                placeholder="Search your materials"
                value=""
              />
            </div>
            <div class="student-filter">
              <label class="sr-only" for="student-type">Material type</label
              ><select class="select" id="student-type" name="type">
                <option value="all">All formats</option>
                <option value="pdf">PDF resource</option>
                <option value="video">Video lesson</option>
                <option value="image">Learning image</option>
                <option value="document">Document</option>
                <option value="presentation">Presentation</option>
                <option value="article">Reading material</option></select
              ><button class="btn secondary" type="submit">Filter</button>
            </div>
          </form>
          <div class="card">
            <div class="empty-state">
              <h3>Your saved list is waiting</h3>
              <p>
                Open a material and use Save for later to add it here. Saved items still need a valid access
                code.
              </p>
              <a class="btn secondary" href="student-library.php">Browse opened materials</a>
            </div>
          </div>
          <div class="workspace-footer">
            LagroSource Portal · TLE Department · Learning Resource Management
          </div>
        </main>
      </div>
    </div>
  </body>
</html>
