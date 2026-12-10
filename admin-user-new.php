<!doctype html>

<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <meta content="#0B3D2E" name="theme-color" />
    <title>Admin User New · LagroSource Portal</title>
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
                <h1>Welcome a staff member.</h1>
                <p class="muted">Set up an account with the right role and teaching scope.</p>
              </div>
              <div class="button-row">
                <a class="btn ghost" href="admin-users.php"
                  >Back to staff</a
                >
              </div>
            </div>
            <form action="" class="staff-editor" id="staff-user-form" method="post">
              <div class="stack">
                <section class="card card-body">
                  <div class="staff-section-label">
                    
                    <div>
                      <h2>Account details</h2>
                      <p class="small muted">Use the staff member’s authorized school details.</p>
                    </div>
                  </div>
                  <div class="field">
                    <label for="staff-name">Full name <span aria-hidden="true">*</span></label
                    ><input
                      autocomplete="name"
                      class="input"
                      id="staff-name"
                      maxlength="120"
                      name="name"
                      placeholder="Full name"
                      required=""
                      value=""
                    />
                  </div>
                  <div class="field">
                    <label for="staff-email">School email <span aria-hidden="true">*</span></label
                    ><input
                      autocomplete="off"
                      class="input"
                      id="staff-email"
                      maxlength="190"
                      name="email"
                      placeholder="teacher@example.edu"
                      required=""
                      type="email"
                      value=""
                    />
                  </div>
                  <div class="field">
                    <label for="staff-password">Temporary password *</label>
                    <div class="staff-password-row">
                      <input
                        autocomplete="new-password"
                        class="input"
                        id="staff-password"
                        maxlength="128"
                        minlength="10"
                        name="password"
                        placeholder="At least 10 characters"
                        required=""
                        type="password"
                      />
                    </div>
                    <p class="help-text">
                      Share this privately with the staff member. Ask them to change it after their first
                      sign-in.
                    </p>
                  </div>
                </section>
                <section class="card card-body">
                  <div class="staff-section-label">
                    
                    <div>
                      <h2>Role &amp; access scope</h2>
                      <p class="small muted">Permissions follow the selected role and assigned grades.</p>
                    </div>
                  </div>
                  <div class="field">
                    <label for="staff-role">Role <span aria-hidden="true">*</span></label
                    ><select class="select" id="staff-role" name="role">
                      <option selected="" value="teacher">Teacher</option>
                      <option value="master">Master Teacher</option>
                      <option value="admin">Administrator</option>
                    </select>
                  </div>
                  <div class="notice staff-role-description" id="role-description">
                    Creates and uploads resources within assigned grades. Shares codes for their own approved
                    materials.
                  </div>
                  <div class="field">
                    <label for="staff-department">Department</label
                    ><input
                      class="input"
                      id="staff-department"
                      readonly=""
                      value="Technology and Livelihood Education (TLE)"
                    /><input name="departmentId" type="hidden" value="tle" />
                  </div>
                  <fieldset class="staff-grade-select" id="grade-scope">
                    <legend>Assigned grade levels <span aria-hidden="true">*</span></legend>
                    <div class="staff-grade-checks">
                      <label><input name="grades" type="checkbox" value="7" /><span>Grade 7</span></label
                      ><label><input name="grades" type="checkbox" value="8" /><span>Grade 8</span></label
                      ><label><input name="grades" type="checkbox" value="9" /><span>Grade 9</span></label
                      ><label><input name="grades" type="checkbox" value="10" /><span>Grade 10</span></label>
                    </div>
                    <p class="help-text">
                      Choose every grade this teacher handles. Master teachers can review only the selected
                      grades.
                    </p>
                  </fieldset>
                </section>
              </div>
              <!-- Sidebar -->
              <aside class="stack staff-editor-aside">
                <section class="card card-body">
                  <p class="eyebrow">ACCOUNT SUMMARY</p>
                  <h2>Give access with purpose.</h2>
                  <p class="small muted">
                    Teachers upload and share their own approved resources. Master teachers validate
                    submissions. Administrators manage accounts and the catalog.
                  </p>
                  <div class="notice staff-notice warning">
                    
                    <div>
                      Changing role or grade access can remove access to existing resources. Review
                      assignments before saving.
                    </div>
                  </div>
                  <p class="staff-form-error" hidden="" id="user-form-error" role="alert"></p>
                  <button class="btn primary staff-full" type="submit">Create account</button
                  ><a class="btn ghost staff-full" href="admin-users.php">Cancel</a>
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
