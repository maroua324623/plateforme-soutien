/**
 * animations.js
 * Anime légèrement l'apparition des éléments (fade + slide up).
 * Respecte prefers-reduced-motion.
 */
document.addEventListener('DOMContentLoaded', function () {
  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (prefersReduced) return;

  const targets = document.querySelectorAll('.js-fade-slide');
  targets.forEach((el, index) => {
    setTimeout(() => el.classList.add('is-visible'), 80 * index);
  });
});
