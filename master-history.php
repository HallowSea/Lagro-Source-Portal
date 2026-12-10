<!doctype html>

<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <meta content="#0B3D2E" name="theme-color" />
    <title>Master History · LagroSource Portal</title>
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
          <a href="master-dashboard.php"
            ><span>Overview</span></a
          ><a href="master-reviews.php"
            ><span>Review queue</span></a
          ><a href="master-library.php"
            ><span>Approved library</span></a
          ><a aria-current="page" href="master-history.php"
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
                <h1>A record of every decision.</h1>
                <p class="muted">Review outcomes and feedback for resources within your scope.</p>
              </div>
            </div>
            <div class="card">
              <form action="" class="toolbar staff-filters" id="staff-filter-form" method="get">
                <label class="search-field"
                  ><span class="sr-only">Search review history</span
                  ><input
                    class="input"
                    name="q"
                    placeholder="Search materials or feedback…"
                    type="search"
                    value="" /></label
                ><button class="btn secondary" type="submit">Search</button>
              </form>
              <div class="table-wrap">
                <table class="data-table">
                  <caption class="sr-only">
                    Review history
                  </caption>
                  <thead>
                    <tr>
                      <th scope="col">Material</th>
                      <th scope="col">Decision</th>
                      <th scope="col">Feedback</th>
                      <th scope="col">Reviewed</th>
                      <th scope="col">Reviewer</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>
                        <a class="staff-material-title" href="master-review.php">My first product plan</a
                        ><span class="staff-material-caption">Grade 8 · Version 1</span>
                      </td>
                      <td><span class="badge rejected">Needs revision</span></td>
                      <td class="staff-feedback-cell">
                        Please add a clear learning objective and a reflection question before resubmitting.
                      </td>
                      <td class="small">Dec 8, 2026</td>
                      <td class="small">Maria Santos</td>
                    </tr>
                    <tr>
                      <td>
                        <a class="staff-material-title" href="master-review.php"
                          >Kitchen tools &amp; workspace safety</a
                        ><span class="staff-material-caption">Grade 7 · Version 1</span>
                      </td>
                      <td><span class="badge approved">Approved</span></td>
                      <td class="staff-feedback-cell">
                        Clear instructions and appropriate learning objectives.
                      </td>
                      <td class="small">Dec 6, 2026</td>
                      <td class="small">Maria Santos</td>
                    </tr>
                  </tbody>
                </table>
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
