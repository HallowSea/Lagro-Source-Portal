<!doctype html>

<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <meta content="#0B3D2E" name="theme-color" />
    <title>Master Dashboard · LagroSource Portal</title>
    <link href="images/favicon.svg" rel="icon" type="image/svg+xml" />
    <link href="style.css" rel="stylesheet" />
  </head>
  <body>
    <a class="skip-link" href="#main-content">Skip to content</a>
    <div class="app-layout">
      <input aria-label="Toggle workspace menu" class="menu-toggle" id="sidebar-toggle" type="checkbox" />
      <label aria-label="Close menu" class="sidebar-overlay" for="sidebar-toggle"></label>
      <!-- Sidebar -->
      <aside aria-label="Master teacher navigation" class="app-sidebar" id="app-sidebar">
        <div class="sidebar-brand">
          <a aria-label="LagroSource home" class="brand" href="index.php"
            ><span class="brand-mark">LSP</span
            ><span>LagroSource<small>LEARNING RESOURCE PORTAL</small></span></a
          >
        </div>
        <div class="sidebar-caption">Master teacher workspace</div>
        <!-- Navigation -->
        <nav class="sidebar-nav">
          <a aria-current="page" href="master-dashboard.php"
            ><span>Overview</span></a
          ><a href="master-reviews.php"
            ><span>Review queue</span></a
          ><a href="master-library.php"
            ><span>Approved library</span></a
          ><a href="master-history.php"
            ><span>Review history</span></a
          >
          <div class="sidebar-caption sidebar-gap">Personal</div>
          <a href="#"
            ><span>Notifications</span><span class="badge">1</span></a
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
            <a aria-label="Notifications, 1 unread" class="notification-link" href="#"
              ><span class="counter">1</span></a
            >
            <div class="topbar-person">
              <span aria-hidden="true" class="avatar">MS</span>
              <div><strong>Maria Santos</strong><small>Master teacher · Grades 7, 8</small></div>
            </div>
          </div>
        </header>
        <!-- Main content -->
        <main class="workspace" id="main-content" tabindex="-1">
          <div class="staff-page" id="staff-page">
            <div class="page-heading staff-heading">
              <div>
                <p class="eyebrow">Master teacher workspace</p>
                <h1>A thoughtful review makes a difference.</h1>
                <p class="muted">Help teachers bring clear, accurate resources to their learners.</p>
              </div>
              <div class="button-row">
                <a class="btn primary" href="master-reviews.php"
                  >Open review queue</a
                >
              </div>
            </div>
            <div class="staff-review-welcome">
              <div>
                <p class="eyebrow">YOUR REVIEW SCOPE</p>
                <h2>TLE Department · Grades 7 &amp; 8</h2>
                <p class="muted">Review submissions for your assigned department and grade levels.</p>
              </div>
            </div>
            <div class="stat-grid staff-stats">
              <a class="stat-card staff-stat" href="master-reviews.php"
                ><span class="staff-stat-label"
                  >Awaiting review</span
                ><strong>1</strong><span class="small muted">Ready for your attention</span></a
              ><a class="stat-card staff-stat" href="master-library.php"
                ><span class="staff-stat-label"
                  >Approved materials</span
                ><strong>6</strong><span class="small muted">Validated for student access</span></a
              ><a class="stat-card staff-stat" href="master-reviews.php"
                ><span class="staff-stat-label"
                  >Returned to teachers</span
                ><strong>1</strong><span class="small muted">Awaiting revision</span></a
              ><a class="stat-card staff-stat" href="master-history.php"
                ><span class="staff-stat-label"
                  >Contributing teachers</span
                ><strong>1</strong><span class="small muted">Authors with resources in your scope</span></a
              >
            </div>
            <div class="card">
              <div class="staff-section-heading">
                <div>
                  <h2>Next in your review queue</h2>
                  <p class="muted small">Open a material to see its content, metadata and history.</p>
                </div>
                <a class="btn ghost small" href="master-reviews.php">View all submissions</a>
              </div>
              <div class="table-wrap">
                <table class="data-table staff-resource-table">
                  <caption class="sr-only">
                    Learning materials
                  </caption>
                  <thead>
                    <tr>
                      <th scope="col">Learning material</th>
                      <th scope="col">Submitted by</th>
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
                            <a class="staff-material-title" href="master-review.php"
                              >Measuring tools: a classroom introduction</a
                            ><span class="staff-material-caption">PDF · Home Economics · v1</span>
                          </div>
                        </div>
                      </td>
                      <td><span class="staff-owner-name">Jamie Dela Cruz</span></td>
                      <td><span class="staff-grade">Grade 7</span></td>
                      <td><span class="badge pending">Pending review</span></td>
                      <td>
                        <time class="small muted" datetime="2026-12-09T01:29:10.446Z">Dec 9, 2026</time>
                      </td>
                      <td><a class="btn primary small" href="master-review.php">Review</a></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="staff-two-column">
              <section class="card card-body">
                <div class="staff-section-heading">
                  <div>
                    <h2>Resource status</h2>
                    <p class="muted small">Materials within your assigned scope.</p>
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
              </section>
              <section class="card card-body">
                <p class="eyebrow">A CONSISTENT REVIEW</p>
                <h2>Quality before sharing.</h2>
                <ul class="staff-review-principles">
                  <li>
                    <span
                      ></span>
                    <div>
                      <strong>Accurate &amp; appropriate</strong>
                      <p class="small muted">Check the topic, grade level and learning intent.</p>
                    </div>
                  </li>
                  <li>
                    <span
                      ></span>
                    <div>
                      <strong>Clear &amp; accessible</strong>
                      <p class="small muted">Check readability, file quality and equivalent text.</p>
                    </div>
                  </li>
                  <li>
                    <span
                      ></span>
                    <div>
                      <strong>Useful feedback</strong>
                      <p class="small muted">Tell the teacher what to improve when rejecting.</p>
                    </div>
                  </li>
                </ul>
              </section>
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
