<!doctype html>

<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <meta content="#0B3D2E" name="theme-color" />
    <title>Admin Audit · LagroSource Portal</title>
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
          ><a href="admin-users.php"
            ><span>Manage accounts</span></a
          ><a href="admin-materials.php"
            ><span>All materials</span></a
          ><a href="admin-taxonomy.php"
            ><span>Departments &amp; grades</span></a
          ><a aria-current="page" href="admin-audit.php"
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
                <h1>Activity log</h1>
                <p class="muted">Follow account, resource and access-code changes across the system.</p>
              </div>
              <div class="button-row">
                <form action="" class="inline-form" method="get"><input name="export" type="hidden" value="csv" /><button class="btn secondary" type="submit">
                  Export CSV
                </button></form>
              </div>
            </div>
            <div class="card">
              <form action="" class="toolbar staff-filters" id="staff-filter-form" method="get">
                <label class="search-field"
                  ><span class="sr-only">Search activity</span
                  ><input
                    class="input"
                    name="q"
                    placeholder="Search action, actor or resource…"
                    type="search"
                    value="" /></label
                ><button class="btn secondary" type="submit">Search</button>
              </form>
              <div class="table-wrap">
                <table class="data-table staff-audit-table">
                  <caption class="sr-only">
                    System activity log
                  </caption>
                  <thead>
                    <tr>
                      <th scope="col">When</th>
                      <th scope="col">Staff member</th>
                      <th scope="col">Action</th>
                      <th scope="col">Record</th>
                      <th scope="col">Details</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td class="small">Dec 10, 2026, 9:29 AM</td>
                      <td>Alex Rivera</td>
                      <td><span class="staff-audit-action">Signed In</span></td>
                      <td class="small">session · u-admin</td>
                      <td class="small staff-feedback-cell">Staff demo session started.</td>
                    </tr>
                    <tr>
                      <td class="small">Dec 8, 2026, 9:29 AM</td>
                      <td>Maria Santos</td>
                      <td><span class="staff-audit-action">Material Rejected</span></td>
                      <td class="small">resource · r-rejected</td>
                      <td class="small staff-feedback-cell">Revision requested with feedback.</td>
                    </tr>
                    <tr>
                      <td class="small">Dec 6, 2026, 9:29 AM</td>
                      <td>Maria Santos</td>
                      <td><span class="staff-audit-action">Material Approved</span></td>
                      <td class="small">resource · r-food</td>
                      <td class="small staff-feedback-cell">
                        Kitchen tools &amp; workspace safety · version 1.
                      </td>
                    </tr>
                    <tr>
                      <td class="small">Nov 14, 2026, 9:29 AM</td>
                      <td>Alex Rivera</td>
                      <td><span class="staff-audit-action">Account Created</span></td>
                      <td class="small">user · u-teacher</td>
                      <td class="small staff-feedback-cell">Teacher assigned to TLE · Grades 7 and 8.</td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <div class="staff-table-foot">4 activity entries</div>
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
