/* ──────────────────────────────────────────────────────────────────────────
   TRAVODIAS TOURS & TRAVELS — GSAP ENTRANCE & SCROLL TRIGGERS
   ────────────────────────────────────────────────────────────────────────── */

document.addEventListener('DOMContentLoaded', () => {
  initEntranceAnimations();
});

function initEntranceAnimations() {
  if (typeof gsap === 'undefined') return;

  const tl = gsap.timeline({ delay: 0.3 });
  if (document.querySelector('.hero-pill')) {
    tl.to('.hero-pill', { opacity: 1, y: 0, duration: 0.8, ease: 'power3.out' })
      .to('.hero-title', { opacity: 1, y: 0, duration: 1.0, ease: 'power3.out' }, '-=0.45')
      .to('.hero-tagline', { opacity: 1, y: 0, duration: 0.8, ease: 'power3.out' }, '-=0.55')
      .to('.hero-description', { opacity: 1, y: 0, duration: 0.8, ease: 'power3.out' }, '-=0.45')
      .to('.hero-buttons', { opacity: 1, y: 0, duration: 0.7, ease: 'power3.out' }, '-=0.4');
  }

  if (typeof ScrollTrigger !== 'undefined') {
    gsap.registerPlugin(ScrollTrigger);
    
    // Destinations page row fade-in-up animations
    document.querySelectorAll('.dest-detail-row').forEach(row => {
      gsap.fromTo(row, 
        { opacity: 0, y: 45 },
        {
          opacity: 1,
          y: 0,
          duration: 1.0,
          ease: 'power3.out',
          scrollTrigger: {
            trigger: row,
            start: 'top 85%',
            toggleActions: 'play none none none'
          }
        }
      );
    });
    
    document.querySelectorAll('.sec-hdr.animated').forEach(header => {
      ScrollTrigger.create({
        trigger: header,
        start: 'top 85%',
        once: true,
        onEnter: () => header.classList.add('visible')
      });
    });
  }
}
