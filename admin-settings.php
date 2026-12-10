<!doctype html>

<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <meta content="#0B3D2E" name="theme-color" />
    <title>Admin Settings · LagroSource Portal</title>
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
          ><a href="admin-audit.php"
            ><span>Activity log</span></a
          ><a aria-current="page" href="admin-settings.php"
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
                <h1>System settings</h1>
                <p class="muted">
                  Set the school information and sharing defaults used throughout the portal.
                </p>
              </div>
            </div>
            <form action="" class="staff-editor" id="staff-settings-form" method="post">
              <section class="card card-body">
                <div class="staff-section-label">
                  
                  <div>
                    <h2>School &amp; resource defaults</h2>
                    <p class="small muted">Changes are recorded in the activity log.</p>
                  </div>
                </div>
                <div class="field">
                  <label for="settings-school">School name</label
                  ><input
                    class="input"
                    id="settings-school"
                    maxlength="120"
                    name="schoolName"
                    required=""
                    value="Lagro High School"
                  />
                </div>
                <div class="field">
                  <label for="settings-support">Support email (optional)</label
                  ><input
                    class="input"
                    id="settings-support"
                    maxlength="190"
                    name="supportEmail"
                    placeholder="School-approved support email"
                    type="email"
                    value=""
                  />
                  <p class="help-text">Leave blank until your school provides an approved address.</p>
                </div>
                <div class="field">
                  <label for="settings-expiry">Default access-code duration</label
                  ><select class="select" id="settings-expiry" name="defaultCodeExpiry">
                    <option value="1h">1 hour</option>
                    <option value="1d">1 day</option>
                    <option selected="" value="7d">7 days</option>
                    <option value="30d">30 days</option>
                    <option value="never">No expiry</option>
                  </select>
                </div>
                <div class="field">
                  <label for="settings-upload">Maximum file size</label
                  ><input class="input" id="settings-upload" readonly="" value="25 MB per file" />
                  <p class="help-text">
                    This frontend limit must match the PHP and web-server configuration during integration.
                  </p>
                </div>
                <p class="staff-form-error" hidden="" id="settings-error" role="alert"></p>
                <button class="btn primary" type="submit">Save settings</button>
              </section>
              <!-- Sidebar -->
              <aside class="stack">
                <section class="card card-body">
                  <h2>Roles stay consistent.</h2>
                  <p class="muted small">
                    Only administrators create accounts. Only assigned master teachers approve resources. Only
                    approved resources can be shared with students.
                  </p>
                  <a class="text-link" href="guide.php">Read the administrator guide</a>
                </section>
              </aside>
            </form>
          </div>
          <div class="workspace-footer">
            LagroSource Portal · TLE Department · Learning Resource Management
          </div>
        </main>
      </div>
    </div>
  </body>
</html>
