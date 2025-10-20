(() => {
  const form = document.getElementById('loginForm');
  if (!form) return;

  const emailEl = document.getElementById('email');
  const passwordEl = document.getElementById('password');
  const emailError = document.getElementById('emailError');
  const passwordError = document.getElementById('passwordError');

  const noticeEl = document.getElementById('signupNotice');
  const params = new URLSearchParams(window.location.search);
  if (params.get('signedUp') === '1' && noticeEl) {
    const prefillEmail = params.get('email') || '';
    if (prefillEmail) emailEl.value = prefillEmail;
    noticeEl.textContent = 'Signup successful. Please log in with your new credentials.';
    noticeEl.style.display = 'block';
    history.replaceState({}, '', window.location.pathname);
  }

  function clearErrors() {
    if (emailError) emailError.textContent = '';
    if (passwordError) passwordError.textContent = '';
  }

  async function fetchUsers() {
    const res = await fetch('api/users.json');
    if (!res.ok) throw new Error('Failed to load users');
    return res.json();
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    clearErrors();

    const email = (emailEl?.value || '').trim().toLowerCase();
    const password = passwordEl?.value || '';

    if (!email) {
      if (emailError) emailError.textContent = 'Email is required';
      return;
    }
    if (password.length < 6) {
      if (passwordError) passwordError.textContent = 'Password must be at least 6 characters';
      return;
    }

    try {
      const jsonUsersData = await fetchUsers().catch(() => ({ users: [] }));
      const users = (jsonUsersData.users || []);
      const user = users.find(u => u.email.toLowerCase() === email && u.password === password);
      if (!user) {
        if (passwordError) passwordError.textContent = 'Invalid email or password';
        return;
      }
      // 🔹 remember who logged in (so dashboard can personalize & filter)
      localStorage.setItem('currentUser', JSON.stringify({
        id: user.id, name: user.name, email: user.email, role: user.role
      }));
      window.location.href = 'dashboard.html';

    } catch (err) {
      if (passwordError) passwordError.textContent = 'Unable to log in. Try again later.';
      console.error(err);
    }
  });
})();

