<!doctype html>

<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <meta content="#0B3D2E" name="theme-color" />
    <title>Admin Dashboard · LagroSource Portal</title>
    <link href="images/favicon.svg" rel="icon" type="image/svg+xml" />
    <link href="style.css" rel="stylesheet" />
  </head>
  <body>
    <a class="skip-link" href="#main-content">Skip to content</a>
    <div class="app-layout">
      <input aria-label="Toggle workspace menu" class="menu-toggle" id="sidebar-toggle" type="checkbox" />
      <label aria-label="Close menu" class="sidebar-overlay" for="sidebar-toggle"></label>
      <!-- Sidebar -->
      <aside aria-label="Administrator navigation" class="app-sidebar" id="app-sidebar">
        <div class="sidebar-brand">
          <a aria-label="LagroSource home" class="brand" href="index.php"
            ><span class="brand-mark">LSP</span
            ><span>LagroSource<small>LEARNING RESOURCE PORTAL</small></span></a
          >
        </div>
        <div class="sidebar-caption">Administrator workspace</div>
        <!-- Navigation -->
        <nav class="sidebar-nav">
          <a aria-current="page" href="admin-dashboard.php"
            ><span>Overview</span></a
          ><a href="admin-users.php"
            ><span>Manage accounts</span></a
          ><a href="admin-materials.php"
            ><span>All materials</span></a
          ><a href="admin-taxonomy.php"
            ><span>Departments &amp; grades</span></a
          ><a href="admin-audit.php"
            ><span>Activity log</span></a
          ><a href="admin-settings.php"
            ><span>Portal settings</span></a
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
              <span aria-hidden="true" class="avatar">AR</span>
              <div><strong>Alex Rivera</strong><small>Administrator</small></div>
            </div>
          </div>
        </header>
        <!-- Main content -->
        <main class="workspace" id="main-content" tabindex="-1">
          <div class="staff-page" id="staff-page">
            <div class="page-heading staff-heading">
              <div>
                <p class="eyebrow">Administration</p>
                <h1>A well-organized space for learning.</h1>
                <p class="muted">
                  Manage staff access, keep the resource catalog organized and monitor system activity.
                </p>
              </div>
              <div class="button-row">
                <a class="btn primary" href="admin-user-new.php"
                  >Create account</a
                >
              </div>
            </div>
            <div class="stat-grid staff-stats">
              <a class="stat-card staff-stat" href="admin-users.php"
                ><span class="staff-stat-label"
                  >Active staff</span
                ><strong>5</strong><span class="small muted">Authorized accounts</span></a
              ><a class="stat-card staff-stat" href="admin-users.php"
                ><span class="staff-stat-label"
                  >Teachers</span
                ><strong>2</strong><span class="small muted">Creating learning resources</span></a
              ><a class="stat-card staff-stat" href="admin-users.php"
                ><span class="staff-stat-label"
                  >Master teachers</span
                ><strong>2</strong><span class="small muted">Validating the resources</span></a
              ><a class="stat-card staff-stat" href="admin-materials.php"
                ><span class="staff-stat-label"
                  >Approved materials</span
                ><strong>7</strong><span class="small muted">Available for code sharing</span></a
              >
            </div>
            <div class="staff-admin-actions">
              <a class="card staff-quick-action" href="admin-users.php"
                ><div>
                  <h3>Staff &amp; permissions</h3>
                  <p>Assign the right role and grade levels.</p>
                </div></a
              ><a class="card staff-quick-action" href="admin-taxonomy.php"
                ><div>
                  <h3>Resource organization</h3>
                  <p>Maintain TLE specializations and grades.</p>
                </div></a
              ><a class="card staff-quick-action" href="admin-audit.php"
                ><div>
                  <h3>Activity log</h3>
                  <p>Trace account and resource changes.</p>
                </div></a
              >
            </div>
            <div class="card">
              <div class="staff-section-heading">
                <div>
                  <h2>Staff overview</h2>
                  <p class="muted small">Accounts and the scope assigned to each member.</p>
                </div>
                <a class="btn ghost small" href="admin-users.php">Manage staff</a>
              </div>
              <div class="table-wrap">
                <table class="data-table staff-users-table">
                  <caption class="sr-only">
                    Staff accounts
                  </caption>
                  <thead>
                    <tr>
                      <th scope="col">Staff member</th>
                      <th scope="col">Role</th>
                      <th scope="col">Department &amp; grades</th>
                      <th scope="col">Status</th>
                      <th scope="col"><span class="sr-only">Actions</span></th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>
                        <div class="staff-person-cell">
                          <span aria-hidden="true" class="avatar">AR</span>
                          <div><strong>Alex Rivera</strong><span>admin@lagrosource.demo</span></div>
                        </div>
                      </td>
                      <td>Administrator</td>
                      <td><span>TLE</span><span class="staff-material-caption">All grade levels</span></td>
                      <td><span class="badge active">Active</span></td>
                      <td>
                        <div class="button-row">
                          <a class="btn ghost small" href="#"
                            >Edit</a
                          ><span class="small muted">You</span>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <td>
                        <div class="staff-person-cell">
                          <span aria-hidden="true" class="avatar">MS</span>
                          <div><strong>Maria Santos</strong><span>master@lagrosource.demo</span></div>
                        </div>
                      </td>
                      <td>Master Teacher</td>
                      <td><span>TLE</span><span class="staff-material-caption">Grades 7, 8</span></td>
                      <td><span class="badge active">Active</span></td>
                      <td>
                        <div class="button-row">
                          <a class="btn ghost small" href="#"
                            >Edit</a
                          ><form action="" class="inline-form" method="post"><button class="btn ghost small" type="submit">Deactivate</button></form>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <td>
                        <div class="staff-person-cell">
                          <span aria-hidden="true" class="avatar">JD</span>
                          <div><strong>Jamie Dela Cruz</strong><span>teacher@lagrosource.demo</span></div>
                        </div>
                      </td>
                      <td>Teacher</td>
                      <td><span>TLE</span><span class="staff-material-caption">Grades 7, 8</span></td>
                      <td><span class="badge active">Active</span></td>
                      <td>
                        <div class="button-row">
                          <a class="btn ghost small" href="#"
                            >Edit</a
                          ><form action="" class="inline-form" method="post"><button class="btn ghost small" type="submit">Deactivate</button></form>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <td>
                        <div class="staff-person-cell">
                          <span aria-hidden="true" class="avatar">PR</span>
                          <div><strong>Paolo Reyes</strong><span>master.senior@lagrosource.demo</span></div>
                        </div>
                      </td>
                      <td>Master Teacher</td>
                      <td><span>TLE</span><span class="staff-material-caption">Grades 9, 10</span></td>
                      <td><span class="badge active">Active</span></td>
                      <td>
                        <div class="button-row">
                          <a class="btn ghost small" href="#"
                            >Edit</a
                          ><form action="" class="inline-form" method="post"><button class="btn ghost small" type="submit">Deactivate</button></form>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <td>
                        <div class="staff-person-cell">
                          <span aria-hidden="true" class="avatar">BF</span>
                          <div><strong>Bea Flores</strong><span>teacher.senior@lagrosource.demo</span></div>
                        </div>
                      </td>
                      <td>Teacher</td>
                      <td><span>TLE</span><span class="staff-material-caption">Grades 9, 10</span></td>
                      <td><span class="badge active">Active</span></td>
                      <td>
                        <div class="button-row">
                          <a class="btn ghost small" href="#"
                            >Edit</a
                          ><form action="" class="inline-form" method="post"><button class="btn ghost small" type="submit">Deactivate</button></form>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="staff-two-column">
              <section class="card card-body">
                <div class="staff-section-heading">
                  <div><h2>Resources across the department</h2></div>
                </div>
                <div class="staff-status-chart">
                  <div class="staff-chart-row">
                    <span>Draft</span>
                    <div class="staff-chart-track">
                      <div class="staff-chart-fill draft" style="width: 8%"></div>
                    </div>
                    <strong>1</strong>
                  </div>
                  <div class="staff-chart-row">
                    <span>Pending</span>
                    <div class="staff-chart-track">
                      <div class="staff-chart-fill pending" style="width: 17%"></div>
                    </div>
                    <strong>2</strong>
                  </div>
                  <div class="staff-chart-row">
                    <span>Approved</span>
                    <div class="staff-chart-track">
                      <div class="staff-chart-fill approved" style="width: 58%"></div>
                    </div>
                    <strong>7</strong>
                  </div>
                  <div class="staff-chart-row">
                    <span>Rejected</span>
                    <div class="staff-chart-track">
                      <div class="staff-chart-fill rejected" style="width: 8%"></div>
                    </div>
                    <strong>1</strong>
                  </div>
                </div>
              </section>
              <section class="card card-body">
                <div class="staff-section-heading">
                  <div><h2>Recent activity</h2></div>
                  <a class="btn ghost small" href="admin-audit.php">View all</a>
                </div>
                <div class="staff-activity-list">
                  <div class="staff-activity"><div>
                      <strong>Signed In</strong>
                      <p class="small muted">Alex Rivera · Dec 10, 2026</p>
                    </div>
                  </div>
                  <div class="staff-activity"><div>
                      <strong>Material Rejected</strong>
                      <p class="small muted">Maria Santos · Dec 8, 2026</p>
                    </div>
                  </div>
                  <div class="staff-activity"><div>
                      <strong>Material Approved</strong>
                      <p class="small muted">Maria Santos · Dec 6, 2026</p>
                    </div>
                  </div>
                  <div class="staff-activity"><div>
                      <strong>Account Created</strong>
                      <p class="small muted">Alex Rivera · Nov 14, 2026</p>
                    </div>
                  </div>
                </div>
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
