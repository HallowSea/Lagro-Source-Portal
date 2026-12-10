<!doctype html>

<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <meta content="#0B3D2E" name="theme-color" />
    <title>Master Reviews · LagroSource Portal</title>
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
          ><a aria-current="page" href="master-reviews.php"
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
                <h1>Review queue</h1>
                <p class="muted">Give every learning resource a careful look before students use it.</p>
              </div>
            </div>
            <div aria-label="Submission status" class="staff-status-tabs">
              <a class="active" href="master-reviews.php">Awaiting review<span>1</span></a
              ><a class="" href="master-reviews.php">Approved<span>6</span></a
              ><a class="" href="master-reviews.php">Rejected<span>1</span></a
              ><a class="" href="master-reviews.php">Archived<span>1</span></a>
            </div>
            <div class="card">
              <form action="" class="toolbar staff-filters" id="staff-filter-form" method="get">
                <label class="search-field"
                  ><span class="sr-only">Search materials</span
                  ><input
                    class="input"
                    name="q"
                    placeholder="Search title, topic or teacher…"
                    type="search"
                    value="" /></label
                ><label class="staff-filter-select"
                  ><span class="sr-only">Material status</span
                  ><select class="select" name="status">
                    <option value="">All statuses</option>
                    <option value="draft">Draft</option>
                    <option selected="" value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                    <option value="archived">Archived</option>
                  </select></label
                ><label class="staff-filter-select"
                  ><span class="sr-only">Grade level</span
                  ><select class="select" name="grade">
                    <option value="">All grades</option>
                    <option value="7">Grade 7</option>
                    <option value="8">Grade 8</option>
                  </select></label
                ><label class="staff-filter-select"
                  ><span class="sr-only">Material format</span
                  ><select class="select" name="type">
                    <option value="">All formats</option>
                    <option value="pdf">PDF</option>
                    <option value="video">Video</option>
                    <option value="image">Image</option>
                    <option value="document">Document</option>
                    <option value="presentation">Presentation</option>
                    <option value="article">Written resource</option>
                  </select></label
                ><button class="btn secondary" type="submit">Search</button
                ><a class="btn ghost" href="master-reviews.php">Clear</a>
              </form>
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
              <div class="staff-table-foot">1 submission · TLE Department · Grades 7 &amp; 8</div>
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
