// js/dashboard.js — minimal, safe version
document.addEventListener('DOMContentLoaded', async () => {
  // ---- greet (optional) ----
  const current = JSON.parse(localStorage.getItem('currentUser') || 'null');
  const welcomeEl = document.getElementById('userWelcome');
  if (current && welcomeEl) welcomeEl.textContent = `Welcome, ${current.name}`;

  // ---- tabs (Courses / Reports) ----
  const coursesSection = document.getElementById('coursesSection');
  const reportsSection = document.getElementById('reportsSection');
  const sideNav = document.querySelector('.side-nav');
  const navLinks = document.querySelectorAll('.side-nav a');

  function activateTab(which) {
    navLinks.forEach(a => a.classList.toggle('active', a.getAttribute('data-target') === which));
    if (coursesSection) coursesSection.style.display = (which === 'courses') ? 'block' : 'none';
    if (reportsSection) reportsSection.style.display = (which === 'reports') ? 'block' : 'none';
  }
  activateTab('courses');

  if (sideNav) {
    sideNav.addEventListener('click', (e) => {
      const a = e.target.closest('a[data-target]');
      if (!a) return;
      e.preventDefault();
      activateTab(a.getAttribute('data-target'));
    });
  }

  // ---- logout ----
  const logoutBtn = document.getElementById('logoutBtn');
  if (logoutBtn) {
    logoutBtn.addEventListener('click', (e) => {
      e.preventDefault();
      localStorage.removeItem('currentUser');
      window.location.href = 'index.html';
    });
  }

  // ---- data rendering (uses your api/*.json shapes) ----
  const totalCoursesValueEl = document.getElementById('totalCoursesValue');
  const totalEnrolledValueEl = document.getElementById('totalEnrolledValue');
  const auditorsValueEl = document.getElementById('auditorsValue');
  const observersValueEl = document.getElementById('observersValue');
  const courseListEl = document.getElementById('courseList');
  const reportsSummaryEl = document.getElementById('reportsSummary');

  try {
    const [cRes, eRes] = await Promise.all([
      fetch('api/courses.json'),
      fetch('api/enrollments.json')
    ]);
    const coursesData = await cRes.json();            // { courses: [...] }
    const enrollData = await eRes.json();             // { enrollments: { "101": [...], ... } }

    const courses = Array.isArray(coursesData.courses) ? coursesData.courses : [];
    const enrollments = enrollData.enrollments || {};

    // KPIs
    const allPeople = Object.values(enrollments).flat();
    const totalCourses = courses.length;
    const totalEnrolled = allPeople.filter(p => p.type === 'regular').length; // enrolled = regular only
    const auditors = allPeople.filter(p => p.type === 'auditor').length;
    const observers = allPeople.filter(p => p.type === 'observer').length;

    if (totalCoursesValueEl) totalCoursesValueEl.textContent = String(totalCourses);
    if (totalEnrolledValueEl) totalEnrolledValueEl.textContent = String(totalEnrolled);
    if (auditorsValueEl) auditorsValueEl.textContent = String(auditors);
    if (observersValueEl) observersValueEl.textContent = String(observers);

    // Course list
    if (courseListEl) {
      courseListEl.innerHTML = '';
      courses.forEach(c => {
        const count = (enrollments[String(c.id)] || []).length;
        const li = document.createElement('li');
        li.className = 'list-item';
        li.innerHTML = `<div>
            <div><strong>${c.code}</strong> — ${c.title}</div>
            <div class="helper">${count} enrolled</div>
          </div>
          <div>${c.term || ''}</div>`;
        courseListEl.appendChild(li);
      });
    }

    // Reports (flat list of names + type)
    if (reportsSummaryEl) {
      reportsSummaryEl.innerHTML = '';
      allPeople.forEach(p => {
        const stat = document.createElement('div');
        stat.className = 'stat';
        stat.innerHTML = `<div class="label">${p.name}</div><div class="value">${p.type}</div>`;
        reportsSummaryEl.appendChild(stat);
      });
    }
  } catch (err) {
    console.error('Data load error:', err);
  }
});
