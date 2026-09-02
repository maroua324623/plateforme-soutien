/**
 * main.js
 * Comportements généraux de l'interface d'authentification.
 */
document.addEventListener('DOMContentLoaded', function () {

  // Afficher / masquer le mot de passe
  document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
    btn.addEventListener('click', function () {
      const targetId = btn.getAttribute('data-toggle-password');
      const input = document.getElementById(targetId);
      if (!input) return;
      const isHidden = input.type === 'password';
      input.type = isHidden ? 'text' : 'password';
      btn.classList.toggle('is-active', isHidden);
    });
  });

  // Renvoyer le lien (page "Email envoyé") — désactive temporairement le bouton
  const resendBtn = document.querySelector('[data-resend]');
  if (resendBtn) {
    resendBtn.addEventListener('click', function (e) {
      resendBtn.disabled = true;
      const originalText = resendBtn.textContent;
      let seconds = 30;
      resendBtn.textContent = `Renvoyer (${seconds}s)`;
      const interval = setInterval(() => {
        seconds -= 1;
        if (seconds <= 0) {
          clearInterval(interval);
          resendBtn.disabled = false;
          resendBtn.textContent = originalText;
        } else {
          resendBtn.textContent = `Renvoyer (${seconds}s)`;
        }
      }, 1000);
    });
  }
});
