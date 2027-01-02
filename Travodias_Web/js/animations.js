/* Reveal content once. Without observer support everything stays visible. */
document.addEventListener('DOMContentLoaded', () => {
  if (window.gsap && window.ScrollTrigger) gsap.registerPlugin(ScrollTrigger);
  if (!window.IntersectionObserver || matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  const observer = new IntersectionObserver(entries => {
    for (const entry of entries) {
      if (!entry.isIntersecting) continue;
      observer.unobserve(entry.target);
      if (!entry.target.matches(':focus-within')) entry.target.classList.add('in-view');
    }
  }, { rootMargin: '0px 0px -4% 0px' });

  // Only observe the small content groups, never a whole scrolling page.
  const groups = document.querySelectorAll(
    '.inner-title-wrap, .sec-hdr, .end-trip, .trust-item, .featured-pkg-card, .reasons article, .post-row .print, .hero-collage .collage-item'
  );
  for (const el of groups) {
    if (el.matches('.trust-item, .featured-pkg-card, article, .print, .collage-item')) {
      const order = Array.from(el.parentElement.children).indexOf(el);
      el.style.setProperty('--reveal-delay', Math.min(order, 4) * 55 + 'ms');
    }
    observer.observe(el);
  }
  document.querySelectorAll('section .ribbon:not(.spotlight .ribbon)').forEach(label => {
    observer.observe(label);
    if (label.nextElementSibling?.matches('h2')) observer.observe(label.nextElementSibling);
  });
});