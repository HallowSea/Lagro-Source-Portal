<!doctype html>

<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <meta content="#0B3D2E" name="theme-color" />
    <title>Teacher Material New · LagroSource Portal</title>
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
          <a href="teacher-dashboard.php"
            ><span>Overview</span></a
          ><a href="teacher-materials.php"
            ><span>My materials</span></a
          ><a aria-current="page" href="teacher-material-new.php"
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
                <h1>Create something worth sharing.</h1>
                <p class="muted">
                  Add a resource for your assigned grade, then send it to your master teacher for review.
                </p>
              </div>
              <div class="button-row">
                <a class="btn ghost" href="teacher-materials.php"
                  >Back to materials</a
                >
              </div>
            </div>
            <form action="" class="staff-editor" id="staff-resource-form" method="post">
              <div class="stack">
                <section class="card card-body">
                  <div class="staff-section-label">
                    
                    <div>
                      <h2>Material details</h2>
                      <p class="small muted">Help learners understand what this resource is about.</p>
                    </div>
                  </div>
                  <div class="field">
                    <label for="material-title">Title <span aria-hidden="true">*</span></label
                    ><input
                      class="input"
                      id="material-title"
                      maxlength="150"
                      name="title"
                      placeholder="e.g. Food safety and kitchen hygiene"
                      required=""
                      value=""
                    />
                  </div>
                  <div class="form-grid staff-form-two">
                    <div class="field">
                      <label for="material-grade">Grade level <span aria-hidden="true">*</span></label
                      ><select class="select" id="material-grade" name="grade" required="">
                        <option value="7">Grade 7</option>
                        <option value="8">Grade 8</option>
                      </select>
                    </div>
                    <div class="field">
                      <label for="material-quarter">Quarter</label
                      ><select class="select" id="material-quarter" name="quarter">
                        <option selected="" value="1">Quarter 1</option>
                        <option value="2">Quarter 2</option>
                        <option value="3">Quarter 3</option>
                        <option value="4">Quarter 4</option>
                      </select>
                    </div>
                  </div>
                  <div class="field">
                    <label for="material-topic">TLE specialization</label
                    ><select class="select" id="material-topic" name="specialization">
                      <option>Home Economics</option>
                      <option>Information and Communications Technology</option>
                      <option>Industrial Arts</option>
                      <option>Agri-Fishery Arts</option>
                      <option>Entrepreneurship</option>
                    </select>
                  </div>
                  <div class="field">
                    <label for="material-description"
                      >Short description <span aria-hidden="true">*</span></label
                    ><textarea
                      class="textarea"
                      id="material-description"
                      maxlength="500"
                      name="description"
                      placeholder="Describe the topic and what students will learn."
                      required=""
                      rows="3"
                    ></textarea>
                    <p class="help-text">Up to 500 characters. This appears on the material card.</p>
                  </div>
                  <div class="field">
                    <label for="material-instructions">Instructions for students</label
                    ><textarea
                      class="textarea"
                      id="material-instructions"
                      maxlength="5000"
                      name="instructions"
                      placeholder="Tell learners how to use this material. Include the learning objective or suggested activity."
                      rows="4"
                    ></textarea>
                  </div>
                </section>
                <section class="card card-body">
                  <div class="staff-section-label">
                    
                    <div>
                      <h2>Learning content</h2>
                      <p class="small muted">Upload a file or write your resource directly.</p>
                    </div>
                  </div>
                  <div class="field">
                    <label for="material-type">Resource format <span aria-hidden="true">*</span></label
                    ><select class="select" id="material-type" name="type">
                      <option selected="" value="pdf">PDF</option>
                      <option value="video">Video</option>
                      <option value="image">Image</option>
                      <option value="document">Document</option>
                      <option value="presentation">Presentation</option>
                      <option value="article">Written resource</option>
                    </select>
                  </div>
                  <div id="material-file-section">
                    <label class="staff-upload-zone" for="material-file"
                      ><strong>Choose a learning material</strong
                      ><span>PDF, MP4/WebM, JPG/PNG/WebP, documents or presentations</span
                      ><span class="small muted">Maximum 25 MB per file</span
                      ><input accept=".pdf" id="material-file" name="file" type="file"
                    /></label>
                    <p aria-live="polite" class="staff-file-summary" id="file-summary">No file selected.</p>
                    <p class="help-text">
                      A replacement file supersedes the previous draft file. Use the matching format above.
                    </p>
                  </div>
                  <div class="field" hidden="" id="material-content-section">
                    <label for="material-content">Resource text <span aria-hidden="true">*</span></label
                    ><textarea
                      class="textarea staff-article-input"
                      id="material-content"
                      maxlength="50000"
                      name="content"
                      placeholder="Write your lesson notes, examples or study guide. Plain text and line breaks are supported."
                      rows="14"
                    ></textarea>
                    <p class="help-text">Plain text keeps the content readable and safe across devices.</p>
                  </div>
                  <div class="field" hidden="" id="material-alt-section">
                    <label for="material-alt">Image description <span aria-hidden="true">*</span></label
                    ><textarea
                      class="textarea"
                      id="material-alt"
                      maxlength="500"
                      name="altText"
                      placeholder="Describe the important information shown in the image."
                      rows="2"
                    ></textarea>
                  </div>
                  <div class="field" hidden="" id="material-transcript-section">
                    <label for="material-transcript"
                      >Video transcript / accessible notes <span aria-hidden="true">*</span></label
                    ><textarea
                      class="textarea"
                      id="material-transcript"
                      maxlength="20000"
                      name="transcript"
                      placeholder="Provide spoken content or an equivalent written summary."
                      rows="4"
                    ></textarea>
                  </div>
                  <label class="staff-checkbox"
                    ><input checked="" name="allowDownload" type="checkbox" /><span
                      >Allow students to download this resource</span
                    ></label
                  >
                  <p class="help-text">
                    Documents and presentations need downloading when no browser preview is available. Preview
                    access cannot prevent copying or screen capture.
                  </p>
                </section>
              </div>
              <!-- Sidebar -->
              <aside class="stack staff-editor-aside">
                <div class="card card-body">
                  <p class="eyebrow">BEFORE YOU SUBMIT</p>
                  <h2>A clear resource is a useful resource.</h2>
                  <ul class="staff-checklist">
                    <li>
                      Check the content is accurate.
                    </li>
                    <li>
                      Choose the correct grade level.
                    </li>
                    <li>
                      Use content you have permission to share.
                    </li>
                    <li>
                      Add helpful student instructions.
                    </li>
                  </ul>
                  <div class="divider"></div>
                  <div class="staff-submission-flow">
                    <span><span class="badge draft">Draft</span></span
                    ><span class="small muted">Master teacher review</span
                    ><span><span class="badge approved">Approved</span></span>
                  </div>
                  <p class="small muted">
                    Students can access your resource only after approval and code sharing.
                  </p>
                </div>
                <div class="card card-body">
                  <h3>Save your work</h3>
                  <p class="small muted">
                    A draft stays private to your staff workflow. Submit when you are ready for review.
                  </p>
                  <p class="staff-form-error" hidden="" id="resource-form-error" role="alert"></p>
                  <button class="btn primary staff-full" name="intent" type="submit" value="submit">
                    Submit for review</button
                  ><button class="btn secondary staff-full" name="intent" type="submit" value="draft">
                    Save draft</button
                  ><a class="btn ghost staff-full" href="teacher-materials.php">Cancel</a>
                </div>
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
