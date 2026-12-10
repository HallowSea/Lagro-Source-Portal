<!doctype html>

<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <meta content="#0B3D2E" name="theme-color" />
    <title>Teacher Dashboard · LagroSource Portal</title>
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
          <a aria-current="page" href="teacher-dashboard.php"
            ><span>Overview</span></a
          ><a href="teacher-materials.php"
            ><span>My materials</span></a
          ><a href="teacher-material-new.php"
            ><span>Create material</span></a
          ><a href="teacher-codes.php"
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
                <h1>Welcome back, Jamie.</h1>
                <p class="muted">A little preparation today. A better learning experience tomorrow.</p>
              </div>
              <div class="button-row">
                <a class="btn primary" href="teacher-material-new.php"
                  >Create material</a
                >
              </div>
            </div>
            <div class="staff-welcome-banner">
              <div>
                <span class="eyebrow">YOUR TEACHING SPACE</span>
                <h2>Good resources make<br />room for better learning.</h2>
                <p>Create, refine and share materials for your TLE learners.</p>
                <span class="staff-scope-tag"
                  >TLE Department · Grades 7 &amp; 8</span
                >
              </div>
              <div aria-hidden="true" class="staff-banner-art">
                <div class="staff-paper paper-back">
                  
                </div>
                <div class="staff-paper paper-front">
                  <span></span><span></span><span></span>
                </div>
                <div class="staff-stamp">
                  
                </div>
              </div>
            </div>
            <div class="stat-grid staff-stats">
              <a class="stat-card staff-stat" href="teacher-materials.php"
                ><span class="staff-stat-label"
                  >Approved materials</span
                ><strong>6</strong><span class="small muted">Ready to share with learners</span></a
              ><a class="stat-card staff-stat" href="teacher-materials.php"
                ><span class="staff-stat-label"
                  >Pending review</span
                ><strong>1</strong><span class="small muted">With your master teacher</span></a
              ><a class="stat-card staff-stat" href="teacher-materials.php"
                ><span class="staff-stat-label"
                  >Drafts</span
                ><strong>1</strong><span class="small muted">Continue where you left off</span></a
              ><a class="stat-card staff-stat" href="teacher-materials.php"
                ><span class="staff-stat-label"
                  >Needs revision</span
                ><strong>1</strong><span class="small muted">Review feedback and resubmit</span></a
              >
            </div>
            <div class="card">
              <div class="staff-section-heading">
                <div>
                  <h2>Your recent materials</h2>
                  <p class="muted small">Track your latest uploads and submissions.</p>
                </div>
                <a class="btn ghost small" href="teacher-materials.php">View all materials</a>
              </div>
              <div class="table-wrap">
                <table class="data-table staff-resource-table">
                  <caption class="sr-only">
                    Learning materials
                  </caption>
                  <thead>
                    <tr>
                      <th scope="col">Learning material</th>
                      <th scope="col">Grade</th>
                      <th scope="col">Status</th>
                      <th scope="col">Updated</th>
                      <th scope="col"><span class="sr-only">Actions</span></th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>
                        <div class="staff-material-cell"><div>
                            <a class="staff-material-title" href="student-material-article.php">Caring for our classroom resources</a
                            ><span class="staff-material-caption"
                              >Written resource · Home Economics · v1</span
                            >
                          </div>
                        </div>
                      </td>
                      <td><span class="staff-grade">Grade 7</span></td>
                      <td><span class="badge draft">Draft</span></td>
                      <td>
                        <time class="small muted" datetime="2026-12-09T22:29:03.509Z">Dec 10, 2026</time>
                      </td>
                      <td><a class="btn ghost small" href="student-material-article.php">View</a></td>
                    </tr>
                    <tr>
                      <td>
                        <div class="staff-material-cell"><div>
                            <a class="staff-material-title" href="#"
                              >Measuring tools: a classroom introduction</a
                            ><span class="staff-material-caption">PDF · Home Economics · v1</span>
                          </div>
                        </div>
                      </td>
                      <td><span class="staff-grade">Grade 7</span></td>
                      <td><span class="badge pending">Pending review</span></td>
                      <td>
                        <time class="small muted" datetime="2026-12-09T01:29:03.509Z">Dec 9, 2026</time>
                      </td>
                      <td><a class="btn ghost small" href="student-material-article.php">View</a></td>
                    </tr>
                    <tr>
                      <td>
                        <div class="staff-material-cell"><div>
                            <a class="staff-material-title" href="student-material-article.php">Kitchen tools &amp; workspace safety</a
                            ><span class="staff-material-caption">PDF · Home Economics · v1</span>
                          </div>
                        </div>
                      </td>
                      <td><span class="staff-grade">Grade 7</span></td>
                      <td><span class="badge approved">Approved</span></td>
                      <td>
                        <time class="small muted" datetime="2026-12-08T01:29:03.509Z">Dec 8, 2026</time>
                      </td>
                      <td><a class="btn ghost small" href="student-material-article.php">View</a></td>
                    </tr>
                    <tr>
                      <td>
                        <div class="staff-material-cell"><div>
                            <a class="staff-material-title" href="student-material-article.php">Organizing your digital workspace</a
                            ><span class="staff-material-caption"
                              >Video · Information and Communications Technology · v1</span
                            >
                          </div>
                        </div>
                      </td>
                      <td><span class="staff-grade">Grade 8</span></td>
                      <td><span class="badge approved">Approved</span></td>
                      <td>
                        <time class="small muted" datetime="2026-12-08T01:29:03.509Z">Dec 8, 2026</time>
                      </td>
                      <td><a class="btn ghost small" href="student-material-article.php">View</a></td>
                    </tr>
                    <tr>
                      <td>
                        <div class="staff-material-cell"><div>
                            <a class="staff-material-title" href="student-material-article.php">A well-organized learning space</a
                            ><span class="staff-material-caption">Image · Home Economics · v1</span>
                          </div>
                        </div>
                      </td>
                      <td><span class="staff-grade">Grade 7</span></td>
                      <td><span class="badge approved">Approved</span></td>
                      <td>
                        <time class="small muted" datetime="2026-12-08T01:29:03.509Z">Dec 8, 2026</time>
                      </td>
                      <td><a class="btn ghost small" href="student-material-article.php">View</a></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="staff-two-column">
              <div class="card card-body">
                <div class="staff-section-heading">
                  <div>
                    <h2>Your resource collection</h2>
                    <p class="muted small">A snapshot of your current workflow.</p>
                  </div>
                </div>
                <div class="staff-status-chart">
                  <div class="staff-chart-row">
                    <span>Draft</span>
                    <div class="staff-chart-track">
                      <div class="staff-chart-fill draft" style="width: 10%"></div>
                    </div>
                    <strong>1</strong>
                  </div>
                  <div class="staff-chart-row">
                    <span>Pending</span>
                    <div class="staff-chart-track">
                      <div class="staff-chart-fill pending" style="width: 10%"></div>
                    </div>
                    <strong>1</strong>
                  </div>
                  <div class="staff-chart-row">
                    <span>Approved</span>
                    <div class="staff-chart-track">
                      <div class="staff-chart-fill approved" style="width: 60%"></div>
                    </div>
                    <strong>6</strong>
                  </div>
                  <div class="staff-chart-row">
                    <span>Rejected</span>
                    <div class="staff-chart-track">
                      <div class="staff-chart-fill rejected" style="width: 10%"></div>
                    </div>
                    <strong>1</strong>
                  </div>
                </div>
              </div>
              <div class="card card-body">
                <div class="staff-section-heading">
                  <div><h2>Keep things moving</h2></div>
                </div>
                <div class="staff-activity-list">
                  <div class="staff-activity"><div>
                      <strong>Kitchen tools &amp; workspace safety</strong>
                      <p class="small muted">Approved · Dec 8, 2026</p>
                    </div>
                  </div>
                  <div class="staff-activity"><div>
                      <strong>Organizing your digital workspace</strong>
                      <p class="small muted">Approved · Dec 8, 2026</p>
                    </div>
                  </div>
                  <div class="staff-activity"><div>
                      <strong>A well-organized learning space</strong>
                      <p class="small muted">Approved · Dec 8, 2026</p>
                    </div>
                  </div>
                  <div class="staff-activity"><div>
                      <strong>TLE reflection worksheet</strong>
                      <p class="small muted">Approved · Dec 8, 2026</p>
                    </div>
                  </div>
                  <div class="staff-activity"><div>
                      <strong>From idea to simple product</strong>
                      <p class="small muted">Approved · Dec 8, 2026</p>
                    </div>
                  </div>
                </div>
                <a class="text-link" href="#">View notifications</a>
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
