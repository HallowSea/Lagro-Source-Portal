<!doctype html>

<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <meta content="#0B3D2E" name="theme-color" />
    <title>Teacher Codes · LagroSource Portal</title>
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
          ><a aria-current="page" href="teacher-codes.php"
            ><span>Access codes</span></a
          ><a href="teacher-library.php"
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
                <h1>A simple code. A door to learning.</h1>
                <p class="muted">
                  Manage the codes you share with students. Each code opens one approved material.
                </p>
              </div>
              <div class="button-row">
                <form action="" class="inline-form" method="post"><button class="btn primary" type="submit">
                  Generate code
                </button></form>
              </div>
            </div>
            <div class="stat-grid staff-stats">
              <a class="stat-card staff-stat" href="teacher-codes.php"
                ><span class="staff-stat-label"
                  >Active codes</span
                ><strong>6</strong><span class="small muted">Available to learners</span></a
              ><a class="stat-card staff-stat" href="teacher-codes.php"
                ><span class="staff-stat-label"
                  >Expired codes</span
                ><strong>1</strong><span class="small muted">Generate a new code to share again</span></a
              ><a class="stat-card staff-stat" href="teacher-codes.php"
                ><span class="staff-stat-label"
                  >Revoked codes</span
                ><strong>1</strong><span class="small muted">Access withdrawn</span></a
              ><a class="stat-card staff-stat" href="teacher-codes.php"
                ><span class="staff-stat-label"
                  >Code uses</span
                ><strong>0</strong><span class="small muted">Successful code entries, not students</span></a
              >
            </div>
            <div class="card">
              <div class="staff-section-heading">
                <div>
                  <h2>Your shared materials</h2>
                  <p class="muted small">Codes are checked whenever a learner opens a resource.</p>
                </div>
              </div>
              <div class="table-wrap">
                <table class="data-table staff-code-table">
                  <caption class="sr-only">
                    Student access codes
                  </caption>
                  <thead>
                    <tr>
                      <th scope="col">Code</th>
                      <th scope="col">Material</th>
                      <th scope="col">Status</th>
                      <th scope="col">Expires</th>
                      <th scope="col">Uses</th>
                      <th scope="col"><span class="sr-only">Actions</span></th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td><code class="staff-code">TLE7-DEMO</code></td>
                      <td>
                        <a class="staff-material-title" href="student-material-article.php">Kitchen tools &amp; workspace safety</a>
                      </td>
                      <td><span class="badge active">Active</span></td>
                      <td><span class="small">No expiry</span></td>
                      <td>0</td>
                      <td>
                        <div class="button-row">
                          <form action="" class="inline-form" method="post"><button class="btn ghost small" type="submit">Revoke</button></form>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <td><code class="staff-code">TLE8-VIDEO</code></td>
                      <td><a class="staff-material-title" href="student-material-article.php">Organizing your digital workspace</a></td>
                      <td><span class="badge active">Active</span></td>
                      <td><span class="small">No expiry</span></td>
                      <td>0</td>
                      <td>
                        <div class="button-row">
                          <form action="" class="inline-form" method="post"><button class="btn ghost small" type="submit">Revoke</button></form>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <td><code class="staff-code">TLE7-IMAGE</code></td>
                      <td><a class="staff-material-title" href="student-material-article.php">A well-organized learning space</a></td>
                      <td><span class="badge active">Active</span></td>
                      <td><span class="small">No expiry</span></td>
                      <td>0</td>
                      <td>
                        <div class="button-row">
                          <form action="" class="inline-form" method="post"><button class="btn ghost small" type="submit">Revoke</button></form>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <td><code class="staff-code">TLE8-DOCS</code></td>
                      <td><a class="staff-material-title" href="student-material-article.php">TLE reflection worksheet</a></td>
                      <td><span class="badge active">Active</span></td>
                      <td><span class="small">No expiry</span></td>
                      <td>0</td>
                      <td>
                        <div class="button-row">
                          <form action="" class="inline-form" method="post"><button class="btn ghost small" type="submit">Revoke</button></form>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <td><code class="staff-code">TLE7-SLIDE</code></td>
                      <td><a class="staff-material-title" href="student-material-article.php">From idea to simple product</a></td>
                      <td><span class="badge active">Active</span></td>
                      <td><span class="small">No expiry</span></td>
                      <td>0</td>
                      <td>
                        <div class="button-row">
                          <form action="" class="inline-form" method="post"><button class="btn ghost small" type="submit">Revoke</button></form>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <td><code class="staff-code">TLE8-READ</code></td>
                      <td><a class="staff-material-title" href="student-material-article.php">Planning a small project</a></td>
                      <td><span class="badge active">Active</span></td>
                      <td><span class="small">No expiry</span></td>
                      <td>0</td>
                      <td>
                        <div class="button-row">
                          <form action="" class="inline-form" method="post"><button class="btn ghost small" type="submit">Revoke</button></form>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <td><code class="staff-code">TLE7-OLD</code></td>
                      <td>
                        <a class="staff-material-title" href="student-material-article.php">Kitchen tools &amp; workspace safety</a>
                      </td>
                      <td><span class="badge expired">Expired</span></td>
                      <td><span class="small">Dec 9, 2026, 9:29 AM</span></td>
                      <td>0</td>
                      <td>
                        <div class="button-row">
                          <form action="" class="inline-form" method="post"><button class="btn ghost small" type="submit">Revoke</button></form>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <td><code class="staff-code">TLE7-STOP</code></td>
                      <td>
                        <a class="staff-material-title" href="student-material-article.php">Kitchen tools &amp; workspace safety</a>
                      </td>
                      <td><span class="badge revoked">Revoked</span></td>
                      <td><span class="small">No expiry</span></td>
                      <td>0</td>
                      <td><div class="button-row"></div></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="notice staff-notice">
              
              <div>
                Revoking a code, archiving a resource or starting a revision stops further access. A file
                already downloaded cannot be recalled.
              </div>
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
