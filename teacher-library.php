<!doctype html>

<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <meta content="#0B3D2E" name="theme-color" />
    <title>Teacher Library · LagroSource Portal</title>
    <link href="images/favicon.svg" rel="icon" type="image/svg+xml" />
    <link href="style.css" rel="stylesheet" />
  </head>
  <body>
    <a class="skip-link" href="#main-content">Skip to content</a>
    <div class="app-layout">
      <input aria-label="Toggle workspace menu" class="menu-toggle" id="sidebar-toggle" type="checkbox" />
      <label aria-label="Close menu" class="sidebar-overlay" for="sidebar-toggle"></label>
      <!-- Sidebar -->
      <aside aria-label="Teacher navigation" class="app-sidebar" id="app-sidebar">
        <div class="sidebar-brand">
          <a aria-label="LagroSource home" class="brand" href="index.php"
            ><span class="brand-mark">LSP</span
            ><span>LagroSource<small>LEARNING RESOURCE PORTAL</small></span></a
          >
        </div>
        <div class="sidebar-caption">Teacher workspace</div>
        <!-- Navigation -->
        <nav class="sidebar-nav">
          <a href="teacher-dashboard.php"
            ><span>Overview</span></a
          ><a href="teacher-materials.php"
            ><span>My materials</span></a
          ><a href="teacher-material-new.php"
            ><span>Create material</span></a
          ><a href="teacher-codes.php"
            ><span>Access codes</span></a
          ><a aria-current="page" href="teacher-library.php"
            ><span>Approved library</span></a
          >
          <div class="sidebar-caption sidebar-gap">Personal</div>
          <a href="#"
            ><span>Notifications</span><span class="badge">2</span></a
          ><a href="#"
            ><span>My profile</span></a
          >
        </nav>
        <div class="sidebar-bottom"><a href="guide.php"
            ><span>User guide</span></a
          ><a href="index.php"
            ><span>Sign out</span></a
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
            <a aria-label="Notifications, 2 unread" class="notification-link" href="#"
              ><span class="counter">2</span></a
            >
            <div class="topbar-person">
              <span aria-hidden="true" class="avatar">JD</span>
              <div><strong>Jamie Dela Cruz</strong><small>Teacher · Grades 7, 8</small></div>
            </div>
          </div>
        </header>
        <!-- Main content -->
        <main class="workspace" id="main-content" tabindex="-1">
          <div class="staff-page" id="staff-page">
            <div class="page-heading staff-heading">
              <div>
                <p class="eyebrow">Teacher workspace</p>
                <h1>Ideas ready for the classroom.</h1>
                <p class="muted">Explore approved TLE resources within your assigned grade levels.</p>
              </div>
            </div>
            <div class="notice staff-notice">
              
              <div>
                <strong>TLE Department · Grades 7 &amp; 8</strong><br />Only approved materials in your
                assigned scope appear in this library.
              </div>
            </div>
            <div class="card">
              <form action="" class="toolbar staff-filters" id="staff-filter-form" method="get">
                <label class="search-field"
                  ><span class="sr-only">Search materials</span
                  ><input
                    class="input"
                    name="q"
                    placeholder="Search title, topic or teacher…"
                    type="search"
                    value="" /></label
                ><label class="staff-filter-select"
                  ><span class="sr-only">Grade level</span
                  ><select class="select" name="grade">
                    <option value="">All grades</option>
                    <option value="7">Grade 7</option>
                    <option value="8">Grade 8</option>
                  </select></label
                ><label class="staff-filter-select"
                  ><span class="sr-only">Material format</span
                  ><select class="select" name="type">
                    <option value="">All formats</option>
                    <option value="pdf">PDF</option>
                    <option value="video">Video</option>
                    <option value="image">Image</option>
                    <option value="document">Document</option>
                    <option value="presentation">Presentation</option>
                    <option value="article">Written resource</option>
                  </select></label
                ><button class="btn secondary" type="submit">Search</button>
              </form>
            </div>
            <div class="staff-library-grid">
              <article class="card staff-library-card">
                <div class="staff-library-cover pdf">
                  <span class="staff-cover-label">PDF</span
                  ><span class="staff-cover-grade">Grade 7</span>
                </div>
                <div class="card-body">
                  <div class="staff-inline-meta">
                    <span>Home Economics</span><span class="badge approved">Approved</span>
                  </div>
                  <h3>Kitchen tools &amp; workspace safety</h3>
                  <p class="muted">
                    Get to know everyday kitchen tools and build thoughtful habits for a tidy learning
                    workspace.
                  </p>
                  <div class="staff-card-bottom">
                    <span class="small muted">Jamie Dela Cruz</span
                    ><a class="btn secondary small" href="student-material-article.php">View material</a>
                  </div>
                </div>
              </article>
              <article class="card staff-library-card">
                <div class="staff-library-cover video">
                  <span class="staff-cover-label">Video</span
                  ><span class="staff-cover-grade">Grade 8</span>
                </div>
                <div class="card-body">
                  <div class="staff-inline-meta">
                    <span>Information and Communications Technology</span
                    ><span class="badge approved">Approved</span>
                  </div>
                  <h3>Organizing your digital workspace</h3>
                  <p class="muted">
                    A short, captioned introduction to grouping files and naming folders for school work.
                  </p>
                  <div class="staff-card-bottom">
                    <span class="small muted">Jamie Dela Cruz</span
                    ><a class="btn secondary small" href="student-material-article.php">View material</a>
                  </div>
                </div>
              </article>
              <article class="card staff-library-card">
                <div class="staff-library-cover image">
                  <span class="staff-cover-label">Image</span
                  ><span class="staff-cover-grade">Grade 7</span>
                </div>
                <div class="card-body">
                  <div class="staff-inline-meta">
                    <span>Home Economics</span><span class="badge approved">Approved</span>
                  </div>
                  <h3>A well-organized learning space</h3>
                  <p class="muted">
                    A visual checklist for arranging your learning materials before a TLE activity.
                  </p>
                  <div class="staff-card-bottom">
                    <span class="small muted">Jamie Dela Cruz</span
                    ><a class="btn secondary small" href="student-material-article.php">View material</a>
                  </div>
                </div>
              </article>
              <article class="card staff-library-card">
                <div class="staff-library-cover document">
                  <span class="staff-cover-label">Document</span
                  ><span class="staff-cover-grade">Grade 8</span>
                </div>
                <div class="card-body">
                  <div class="staff-inline-meta">
                    <span>Home Economics</span><span class="badge approved">Approved</span>
                  </div>
                  <h3>TLE reflection worksheet</h3>
                  <p class="muted">
                    A printable reflection worksheet to connect new skills to everyday practice.
                  </p>
                  <div class="staff-card-bottom">
                    <span class="small muted">Jamie Dela Cruz</span
                    ><a class="btn secondary small" href="student-material-article.php">View material</a>
                  </div>
                </div>
              </article>
              <article class="card staff-library-card">
                <div class="staff-library-cover presentation">
                  <span class="staff-cover-label">Presentation</span
                  ><span class="staff-cover-grade">Grade 7</span>
                </div>
                <div class="card-body">
                  <div class="staff-inline-meta">
                    <span>Entrepreneurship</span><span class="badge approved">Approved</span>
                  </div>
                  <h3>From idea to simple product</h3>
                  <p class="muted">Explore how an everyday need can become a thoughtful product idea.</p>
                  <div class="staff-card-bottom">
                    <span class="small muted">Jamie Dela Cruz</span
                    ><a class="btn secondary small" href="student-material-article.php">View material</a>
                  </div>
                </div>
              </article>
              <article class="card staff-library-card">
                <div class="staff-library-cover article">
                  <span class="staff-cover-label">Written resource</span
                  ><span class="staff-cover-grade">Grade 8</span>
                </div>
                <div class="card-body">
                  <div class="staff-inline-meta">
                    <span>Entrepreneurship</span><span class="badge approved">Approved</span>
                  </div>
                  <h3>Planning a small project</h3>
                  <p class="muted">
                    A short reading on defining a goal, organizing steps and reviewing what you learned.
                  </p>
                  <div class="staff-card-bottom">
                    <span class="small muted">Jamie Dela Cruz</span
                    ><a class="btn secondary small" href="student-material-article.php">View material</a>
                  </div>
                </div>
              </article>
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
