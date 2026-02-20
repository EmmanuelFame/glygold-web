import './bootstrap';
// GlyGold AI widget
import './ai-widget';

function bindToggle(button) {
  const targetId = button.getAttribute('data-nav-toggle');
  if (!targetId) return;

  const target = document.getElementById(targetId);
  if (!target) return;

  const closeOnOutside = button.getAttribute('data-close-outside') === 'true';

  const setState = (open) => {
    button.setAttribute('aria-expanded', open ? 'true' : 'false');
    target.classList.toggle('hidden', !open);
    document.body.classList.toggle('overflow-hidden', open && target.classList.contains('fixed'));
  };

  button.addEventListener('click', () => {
    const isHidden = target.classList.contains('hidden');
    setState(isHidden);
  });

  target.querySelectorAll('[data-nav-close]').forEach((el) => {
    el.addEventListener('click', () => setState(false));
  });

  if (closeOnOutside) {
    target.addEventListener('click', (e) => {
      if (e.target === target) {
        setState(false);
      }
    });
  }

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      setState(false);
    }
  });
}

document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-nav-toggle]').forEach(bindToggle);
});
