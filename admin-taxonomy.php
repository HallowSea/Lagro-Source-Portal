<!doctype html>

<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <meta content="#0B3D2E" name="theme-color" />
    <title>Admin Taxonomy · LagroSource Portal</title>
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
          ><a aria-current="page" href="admin-taxonomy.php"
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
                <h1>Keep the catalog organized.</h1>
                <p class="muted">
                  Maintain the grade levels and TLE specializations used by staff and materials.
                </p>
              </div>
            </div>
            <div class="staff-two-column">
              <section class="card card-body">
                <p class="eyebrow">DEPARTMENT</p>
                <h2>Technology and Livelihood Education</h2>
                <p class="muted">The initial release serves the TLE Department of Lagro High School.</p>
                <div class="staff-scope-tag">
                  TLE Department
                </div>
                <div class="divider"></div>
                <h3>Active grade levels</h3>
                <div class="staff-pill-list">
                  <span>Grade 7</span><span>Grade 8</span><span>Grade 9</span><span>Grade 10</span>
                </div>
                <p class="help-text">
                  Grades and the department identifier are fixed for this release. The backend team can extend
                  the catalog through a migration after reviewing access rules.
                </p>
              </section>
              <section class="card card-body">
                <h2>TLE specializations</h2>
                <p class="muted small">
                  One specialization per line. A specialization used by current materials cannot be removed.
                </p>
                <form action="" id="staff-taxonomy-form" method="post">
                  <div class="field">
                    <label for="taxonomy-specializations"
                      >Specializations <span aria-hidden="true">*</span></label
                    ><textarea
                      class="textarea"
                      id="taxonomy-specializations"
                      maxlength="1000"
                      name="specializations"
                      required=""
                      rows="8"
                    >
Home Economics
Information and Communications Technology
Industrial Arts
Agri-Fishery Arts
Entrepreneurship</textarea
                    >
                  </div>
                  <p class="staff-form-error" hidden="" id="taxonomy-error" role="alert"></p>
                  <button class="btn primary" type="submit">Save specializations</button>
                </form>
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
