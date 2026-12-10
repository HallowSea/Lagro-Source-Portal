<!doctype html>

<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <meta content="#0B3D2E" name="theme-color" />
    <title>Admin Users · LagroSource Portal</title>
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
          <a href="admin-dashboard.php"
            ><span>Overview</span></a
          ><a aria-current="page" href="admin-users.php"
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
                <h1>The people behind the resources.</h1>
                <p class="muted">Create staff accounts and assign the role and grade levels they need.</p>
              </div>
              <div class="button-row">
                <a class="btn primary" href="admin-user-new.php"
                  >Create account</a
                >
              </div>
            </div>
            <div class="card">
              <form action="" class="toolbar staff-filters" id="staff-filter-form" method="get">
                <label class="search-field"
                  ><span class="sr-only">Search staff</span
                  ><input
                    class="input"
                    name="q"
                    placeholder="Search name or email…"
                    type="search"
                    value="" /></label
                ><label
                  ><span class="sr-only">Staff role</span
                  ><select class="select" name="role">
                    <option value="">All roles</option>
                    <option value="teacher">Teacher</option>
                    <option value="master">Master Teacher</option>
                    <option value="admin">Administrator</option>
                  </select></label
                ><label
                  ><span class="sr-only">Account status</span
                  ><select class="select" name="status">
                    <option value="">All statuses</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                  </select></label
                ><button class="btn secondary" type="submit">Search</button>
              </form>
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
                    <tr>
                      <td>
                        <div class="staff-person-cell">
                          <span aria-hidden="true" class="avatar">SM</span>
                          <div><strong>Sam Mendoza</strong><span>inactive@lagrosource.demo</span></div>
                        </div>
                      </td>
                      <td>Teacher</td>
                      <td><span>TLE</span><span class="staff-material-caption">Grades 7</span></td>
                      <td><span class="badge inactive">Inactive</span></td>
                      <td>
                        <div class="button-row">
                          <a class="btn ghost small" href="#"
                            >Edit</a
                          ><form action="" class="inline-form" method="post"><button class="btn ghost small" type="submit">Activate</button></form>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <div class="staff-table-foot">6 staff accounts</div>
            </div>
            <div class="notice staff-notice">
              
              <div>
                Staff accounts are created by the administrator. Students use access codes and do not need
                accounts. Deactivation keeps authorship and audit history.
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
