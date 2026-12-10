document.querySelectorAll('.auth-form input[type="password"]').forEach((input) => {
  const wrapper = document.createElement('div');
  wrapper.className = 'password-input-wrap';

  const toggle = document.createElement('button');
  toggle.className = 'password-toggle';
  toggle.type = 'button';
  toggle.textContent = 'Afficher';
  toggle.setAttribute('aria-label', 'Afficher le mot de passe');
  toggle.setAttribute('aria-pressed', 'false');
  toggle.setAttribute('aria-controls', input.id);

  input.parentNode.insertBefore(wrapper, input);
  wrapper.append(input, toggle);

  toggle.addEventListener('click', () => {
    const showPassword = input.type === 'password';

    input.type = showPassword ? 'text' : 'password';
    toggle.textContent = showPassword ? 'Masquer' : 'Afficher';
    toggle.setAttribute('aria-label', `${showPassword ? 'Masquer' : 'Afficher'} le mot de passe`);
    toggle.setAttribute('aria-pressed', String(showPassword));
  });
});
