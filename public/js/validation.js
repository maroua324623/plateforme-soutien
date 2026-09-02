/**
 * validation.js
 * Validation légère côté client (la validation serveur Laravel reste la source de vérité).
 */
document.addEventListener('DOMContentLoaded', function () {

  // Bascule d'un champ en état d'erreur visuel
  function setFieldError(input, hasError) {
    input.classList.toggle('has-error', hasError);
  }

  // Validation email simple
  document.querySelectorAll('input[type="email"]').forEach((input) => {
    input.addEventListener('blur', function () {
      const isValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(input.value.trim());
      setFieldError(input, input.value.trim().length > 0 && !isValid);
    });
  });

  // Confirmation de mot de passe
  const pwd = document.querySelector('[data-pwd]');
  const pwdConfirm = document.querySelector('[data-pwd-confirm]');
  if (pwd && pwdConfirm) {
    pwdConfirm.addEventListener('input', function () {
      setFieldError(pwdConfirm, pwdConfirm.value.length > 0 && pwdConfirm.value !== pwd.value);
    });
  }

  // Indicateur de force du mot de passe
  const strengthTarget = document.querySelector('[data-strength]');
  if (pwd && strengthTarget) {
    const bars = strengthTarget.querySelectorAll('span');
    const label = document.querySelector('[data-strength-label]');
    const levels = ['Faible', 'Moyen', 'Bon', 'Excellent'];
    const colors = ['#E5484D', '#F5A623', '#00B884', '#006BFF'];

    pwd.addEventListener('input', function () {
      let score = 0;
      if (pwd.value.length >= 8) score++;
      if (/[A-Z]/.test(pwd.value) && /[a-z]/.test(pwd.value)) score++;
      if (/\d/.test(pwd.value)) score++;
      if (/[^A-Za-z0-9]/.test(pwd.value)) score++;

      bars.forEach((bar, i) => {
        bar.style.background = i < score ? colors[Math.max(score - 1, 0)] : '#E9EEF6';
      });
      if (label) label.textContent = pwd.value.length ? levels[Math.max(score - 1, 0)] : '';
    });
  }
});
