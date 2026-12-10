<!doctype html>

<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <meta content="#0B3D2E" name="theme-color" />
    <title>Student Library · LagroSource Portal</title>
    <link href="images/favicon.svg" rel="icon" type="image/svg+xml" />
    <link href="student.css" rel="stylesheet" />
  </head>
  <body>
    <a class="skip-link" href="#main-content">Skip to content</a>

    <!-- Header -->
    <header class="app-topbar">
      <a aria-label="LagroSource home" class="brand" href="index.php"
        ><span class="brand-mark">LSP</span
        ><span>LagroSource<small>LEARNING RESOURCE PORTAL</small></span></a
      >
      <div class="topbar-context">
        <strong>TLE Department</strong>
      </div>
      <div class="topbar-right">
        <span class="timer">Timer: </span>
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
          <h1>My learning space</h1>
          <p>A little curiosity. A new skill. Your next step starts here.</p>
        </div>
        <span class="badge approved">No student login</span>
      </div>

      <section class="welcome-banner">
        <div>
          <div class="eyebrow">Made for your learning journey</div>
          <h2>Learn something you can use.</h2>
          <p>
            Your teacher’s approved materials appear here after you enter an access code. Take your time,
            explore and come back with questions.
          </p>
        </div>
        <div aria-hidden="true" class="welcome-icon"></div>
      </section>

      <div class="subheading">
        <h2>Ready to explore <span class="badge">4</span></h2>
        <span class="small muted">Approved by your master teacher</span>
      </div>

      <form action="" class="toolbar" id="student-filter" method="get">
        <div class="search-field">
          <label class="sr-only" for="student-search">Search your materials</label>
          <input class="input" id="student-search" name="q" placeholder="Search your materials" value="" />
        </div>
        <div class="student-filter">
          <label class="sr-only" for="student-type">Material type</label>
          <select class="select" id="student-type" name="type">
            <option value="all">All formats</option>
            <option value="pdf">PDF resource</option>
            <option value="video">Video lesson</option>
            <option value="image">Learning image</option>
            <option value="document">Document</option>
            <option value="presentation">Presentation</option>
            <option value="article">Reading material</option>
          </select>
        </div>
      </form>

      <div class="resource-grid">
        <article class="resource-card">
          <a aria-hidden="true" class="file-cover pdf" href="student-material-article.php" tabindex="-1"
            ><span class="file-cover-label">PDF resource</span></a
          >
          <div class="resource-body">
            <div class="resource-meta">
              <span>Grade 7</span><span aria-hidden="true">·</span><span>Home Economics</span>
            </div>
            <h3><a href="student-material-article.php">Kitchen tools &amp; workspace safety</a></h3>
            <p>
              Get to know everyday kitchen tools and build thoughtful habits for a tidy learning
              workspace.
            </p>
            <div class="resource-foot">
              <span>Jamie Dela Cruz</span>
              <form action="" class="inline-form" method="post">
                <button aria-label="Save Kitchen tools &amp; workspace safety" class="icon-button" type="submit"></button>
              </form>
            </div>
          </div>
        </article>
      </div>
    </main>
  </body>
</html>