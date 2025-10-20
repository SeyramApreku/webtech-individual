(() => {
  const form = document.getElementById('signupForm');
  if (!form) return;

  const nameEl = document.getElementById('name');
  const emailEl = document.getElementById('email');
  const passwordEl = document.getElementById('password');
  const confirmEl = document.getElementById('confirmPassword');

  const nameError = document.getElementById('nameError');
  const emailError = document.getElementById('emailError');
  const passwordError = document.getElementById('passwordError');
  const confirmError = document.getElementById('confirmPasswordError');

  function clearErrors() {
    if (nameError) nameError.textContent = '';
    if (emailError) emailError.textContent = '';
    if (passwordError) passwordError.textContent = '';
    if (confirmError) confirmError.textContent = '';
  }

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    clearErrors();

    const name = (nameEl?.value || '').trim();
    const email = (emailEl?.value || '').trim().toLowerCase();
    const password = passwordEl?.value || '';
    const confirm = confirmEl?.value || '';

    if (!name) { if (nameError) nameError.textContent = 'Name is required'; return; }
    if (!email) { if (emailError) emailError.textContent = 'Email is required'; return; }
    if (password.length < 6) { if (passwordError) passwordError.textContent = 'Password must be at least 6 characters'; return; }
    if (password !== confirm) { if (confirmError) confirmError.textContent = 'Passwords do not match'; return; }

    const data = new FormData(form);
    const params = new URLSearchParams(data).toString();
    window.location.href = `registerAction.html?${params}`;

  });
})();
