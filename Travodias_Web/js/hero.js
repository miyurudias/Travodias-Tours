/* ──────────────────────────────────────────────────────────────────────────
   TRAVODIAS TOURS & TRAVELS — HERO SLIDESHOW & SEARCH WIZARD
   ────────────────────────────────────────────────────────────────────────── */

document.addEventListener('DOMContentLoaded', () => {
  initHeroSlideshow();
  initSearchWizard();
  initCustomSelects();
  initLogoPlaneAnimation();
  initRandomWanderingDecors();
});

function initHeroSlideshow() {
  const slides = document.querySelectorAll('.hero-slide');
  const hero = document.getElementById('hero');
  if (slides.length === 0 || !hero) return;
  
  let currentSlide = 0;
  const slideInterval = 6000; // 6 seconds per slide
  let intervalId;
  
  function showSlide(index) {
    slides[currentSlide].classList.remove('active');
    currentSlide = (index + slides.length) % slides.length;
    slides[currentSlide].classList.add('active');
  }
  
  function nextSlide() {
    showSlide(currentSlide + 1);
  }
  
  function prevSlide() {
    showSlide(currentSlide - 1);
  }
  
  function startSlideshow() {
    if (intervalId) clearInterval(intervalId);
    intervalId = setInterval(nextSlide, slideInterval);
  }
  
  // Touch Swiping Support
  let touchStartX = 0;
  let touchEndX = 0;
  
  hero.addEventListener('touchstart', (e) => {
    touchStartX = e.changedTouches[0].screenX;
  }, { passive: true });
  
  hero.addEventListener('touchend', (e) => {
    touchEndX = e.changedTouches[0].screenX;
    handleSwipe();
  }, { passive: true });
  
  function handleSwipe() {
    const swipeThreshold = 50; // min distance in px
    if (touchStartX - touchEndX > swipeThreshold) {
      // Swiped Left -> Next Slide
      nextSlide();
      startSlideshow(); // restart interval
    } else if (touchEndX - touchStartX > swipeThreshold) {
      // Swiped Right -> Prev Slide
      prevSlide();
      startSlideshow(); // restart interval
    }
  }
  
  // Start the slideshow loop
  startSlideshow();
}

function initSearchWizard() {
  const form = document.querySelector('.search-wizard-form');
  if (!form) return;
  
  window.handleQuickSearch = function() {
    const dest = document.getElementById('search-dest').value;
    const duration = document.getElementById('search-duration').value;
    const style = document.getElementById('search-style').value;
    
    // Redirect to packages.html with query parameters
    const queryParams = new URLSearchParams();
    if (dest !== 'all') queryParams.append('dest', dest);
    if (duration !== 'all') queryParams.append('duration', duration);
    if (style !== 'all') queryParams.append('vibe', style);
    
    window.location.href = `packages.html?${queryParams.toString()}`;
  };
}

function initLogoPlaneAnimation() {
  const plane = document.querySelector('.logo-flight-plane');
  const logoWrap = document.querySelector('.logo-flight-wrap');
  if (!plane || !logoWrap) return;

  const chars = logoWrap.querySelectorAll('.char');
  if (chars.length === 0) return;

  const charT = chars[0];
  const charS = chars[chars.length - 1];

  let tl;

  function buildFlightTimeline() {
    if (tl) {
      tl.kill();
    }

    const parentWidth = logoWrap.offsetWidth;
    const parentHeight = logoWrap.offsetHeight;

    // Calculate relative percentage coordinates for start (bottom of T) and end (top of S)
    const startX = (charT.offsetLeft + charT.offsetWidth / 2 - plane.offsetWidth / 2) / parentWidth * 100;
    const startY = (charT.offsetTop + charT.offsetHeight - plane.offsetHeight / 2) / parentHeight * 100;

    const endX = (charS.offsetLeft + charS.offsetWidth / 2 - plane.offsetWidth / 2) / parentWidth * 100;
    const endY = (charS.offsetTop - plane.offsetHeight / 2) / parentHeight * 100;

    tl = gsap.timeline({
      repeat: -1,
      repeatDelay: 6.0,
      delay: 1.5
    });

    let lastSpawn = 0;
    function spawnTrailParticle() {
      const parent = plane.parentElement;
      if (!parent) return;
      
      const particle = document.createElement('span');
      particle.className = 'flight-trail-particle';
      particle.style.left = (plane.offsetLeft + plane.offsetWidth / 2) + 'px';
      particle.style.top = (plane.offsetTop + plane.offsetHeight / 2) + 'px';
      
      parent.appendChild(particle);
      
      gsap.to(particle, {
        opacity: 0,
        scale: 0.1,
        y: '+=12',
        x: '+=3',
        duration: 1.0,
        onComplete: () => {
          particle.remove();
        }
      });
    }

    // Spawn trail particles while flying
    tl.eventCallback("onUpdate", function() {
      const now = Date.now();
      const progress = this.progress();
      // particle span window
      if (now - lastSpawn > 40 && progress > 0.08 && progress < 0.92) {
        spawnTrailParticle();
        lastSpawn = now;
      }
    });

    // Start exactly at the bottom of T, constant size
    tl.set(plane, { 
      left: `${startX}%`, 
      top: `${startY}%`, 
      scale: 1.0, 
      z: 20,
      rotation: 35, 
      opacity: 0 
    });
    tl.set(logoWrap, { transform: "perspective(1000px) rotateX(0deg) rotateY(0deg) translateZ(0px)" });

    // 1. Entry & Climb (Plane fades in and starts climbing over T, maintaining same scale)
    tl.to(plane, {
      left: `${startX + (endX - startX) * 0.2}%`,
      top: `${startY - 12}%`,
      rotation: 20,
      opacity: 1,
      duration: 0.8,
      ease: "power2.out"
    });
    tl.to(logoWrap, {
      transform: "perspective(1000px) rotateX(3deg) rotateY(-10deg) translateZ(10px)",
      duration: 0.8,
      ease: "power2.out"
    }, "<");

    // 2. Curvy Peak (Plane sweeps over the middle letters in a gentle arc, same scale)
    tl.to(plane, {
      left: `${startX + (endX - startX) * 0.5}%`,
      top: `${endY - 24}%`, // arcing above the letters
      rotation: 5,
      duration: 1.5,
      ease: "power1.inOut"
    });
    tl.to(logoWrap, {
      transform: "perspective(1000px) rotateX(-6deg) rotateY(0deg) translateZ(15px)",
      duration: 1.5,
      ease: "power1.inOut"
    }, "<");

    // Staggered 3D pop wave on characters as the plane flies over
    chars.forEach((char, idx) => {
      const delayFraction = idx / chars.length;
      const startTime = 0.5 + delayFraction * 2.5; // synchronizes with plane crossing
      
      tl.to(char, {
        z: 35,
        rotateX: -20,
        color: "var(--gold)",
        textShadow: "0 0 15px rgba(200, 160, 32, 0.75)",
        duration: 0.4,
        yoyo: true,
        repeat: 1,
        ease: "power1.out"
      }, startTime);
    });

    // 3. Descent & Glide (Plane glides down to top of S, same scale)
    tl.to(plane, {
      left: `${endX}%`,
      top: `${endY}%`,
      rotation: -18,
      duration: 1.3,
      ease: "power1.inOut"
    });
    tl.to(logoWrap, {
      transform: "perspective(1000px) rotateX(3deg) rotateY(10deg) translateZ(10px)",
      duration: 1.3,
      ease: "power1.inOut"
    }, "<");

    // 4. Exit & Fade Out (Plane glides off past S and fades out)
    tl.to(plane, {
      left: `${endX + 5}%`,
      top: `${endY - 6}%`,
      rotation: -28,
      opacity: 0,
      duration: 0.6,
      ease: "power2.in"
    });
    tl.to(logoWrap, {
      transform: "perspective(1000px) rotateX(0deg) rotateY(0deg) translateZ(0px)",
      duration: 0.6,
      ease: "power2.out"
    }, "<");
  }

  // Build the timeline on load
  buildFlightTimeline();

  // Rebuild timeline on window resize to ensure correct pixel offsets are re-calculated
  let resizeTimeout;
  window.addEventListener('resize', () => {
    clearTimeout(resizeTimeout);
    resizeTimeout = setTimeout(() => {
      buildFlightTimeline();
    }, 250);
  });

  // Interactive 3D Parallax Tilt on Mouse Hover (when plane is idle)
  logoWrap.addEventListener('mousemove', (e) => {
    if (tl && tl.isActive() && tl.progress() > 0.01 && tl.progress() < 0.99) return; 

    const rect = logoWrap.getBoundingClientRect();
    const x = e.clientX - rect.left;
    const y = e.clientY - rect.top;
    
    const xc = rect.width / 2;
    const yc = rect.height / 2;
    
    const rotateY = ((x - xc) / xc) * 14; 
    const rotateX = -((y - yc) / yc) * 10;  
    
    gsap.to(logoWrap, {
      transform: `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(15px)`,
      duration: 0.35,
      ease: "power2.out"
    });
  });

  logoWrap.addEventListener('mouseleave', () => {
    if (tl && tl.isActive() && tl.progress() > 0.01 && tl.progress() < 0.99) return; 

    gsap.to(logoWrap, {
      transform: "perspective(1000px) rotateX(0deg) rotateY(0deg) translateZ(0px)",
      duration: 0.6,
      ease: "power2.out"
    });
  });

}

function initRandomWanderingDecors() {
  const plane1 = document.querySelector('.float-plane-1');
  const plane2 = document.querySelector('.float-plane-2');
  const balloon = document.querySelector('.float-balloon');

  // 1. Jet Plane: Diagonal cross-sky flight (bottom-left to top-right) with smoke trail
  function flyJet() {
    if (!plane1) return;
    
    // Choose random starting bottom-left and ending top-right coordinates
    const startY = 70 + Math.random() * 20; // 70% to 90% (bottom-left)
    const endY = -15 + Math.random() * 25;  // -15% to 10% (top-right)
    
    // Calculate diagonal angle dynamically so the plane nose points exactly along its path
    const angleRad = Math.atan2((startY - endY), 130);
    const angleDeg = -angleRad * (180 / Math.PI); // negative rotation for upward direction
    
    gsap.set(plane1, {
      left: "-15%",
      top: `${startY}%`,
      x: 0,
      y: 0,
      scale: 0.65,
      rotation: angleDeg + 90, // Rotate by +90deg to orient the vertical SVG along the flight angle
      opacity: 0
    });
    
    const delay = 6 + Math.random() * 9; // random delay between flights
    let lastSpawn = 0;
    
    function spawnJetTrail() {
      const parent = plane1.parentElement;
      if (!parent) return;
      
      const particle = document.createElement('span');
      particle.className = 'jet-trail-particle';
      
      // Center particle at the tail of the plane
      particle.style.left = (plane1.offsetLeft + plane1.offsetWidth / 2) + 'px';
      particle.style.top = (plane1.offsetTop + plane1.offsetHeight / 2) + 'px';
      
      parent.appendChild(particle);
      
      // Expand and fade out to resemble expanding jet steam
      gsap.to(particle, {
        opacity: 0,
        scale: 4.8,
        x: '-=15', // drifts slightly opposite to jet heading
        y: '+=8',
        filter: 'blur(10px)',
        duration: 4.5,
        ease: "power1.out",
        onComplete: () => {
          particle.remove();
        }
      });
    }

    const flightTimeline = gsap.timeline({ delay: delay, onComplete: flyJet });
    
    // Fade in
    flightTimeline.to(plane1, {
      opacity: 0.55,
      duration: 3,
      ease: "power1.out"
    });
    
    // Flight path
    flightTimeline.to(plane1, {
      left: "115%",
      top: `${endY}%`,
      duration: 30,
      ease: "none"
    }, 0);
    
    // Fade out near end
    flightTimeline.to(plane1, {
      opacity: 0,
      duration: 3,
      ease: "power1.in"
    }, 27);
    
    // Spawn particles on update
    flightTimeline.eventCallback("onUpdate", function() {
      const now = Date.now();
      const progress = this.progress();
      if (now - lastSpawn > 75 && progress > 0.04 && progress < 0.96) {
        spawnJetTrail();
        lastSpawn = now;
      }
    });
  }

  // 2. Paper Plane: Swooping, gliding wave paths
  function flyPaperPlane() {
    if (!plane2) return;
    
    gsap.set(plane2, {
      left: "-10%",
      top: `${35 + Math.random() * 15}%`,
      x: 0,
      y: 0,
      scale: 0.55,
      rotation: 65, // point up-right to match initial climb angle
      opacity: 0
    });
    
    const delay = 4 + Math.random() * 6;
    const tl = gsap.timeline({ delay: delay, onComplete: flyPaperPlane });
    
    tl.to(plane2, { opacity: 0.55, duration: 2, ease: "power1.out" });
    
    tl.to(plane2, {
      left: "110%",
      duration: 18,
      ease: "none"
    }, 0);
    
    // Wave swoop motions mimicking wind changes (base heading is 90deg horizontal right)
    tl.to(plane2, {
      top: "+=12%",
      rotation: 105, // point down-right
      duration: 3.5,
      ease: "sine.inOut"
    }, 1.5)
    .to(plane2, {
      top: "-=25%",
      rotation: 65, // point up-right
      duration: 4.5,
      ease: "sine.inOut"
    }, 5.0)
    .to(plane2, {
      top: "+=18%",
      rotation: 100, // point down-right
      duration: 4.5,
      ease: "sine.inOut"
    }, 9.5)
    .to(plane2, {
      top: "-=10%",
      rotation: 80, // point slightly up-right
      duration: 3.5,
      ease: "sine.inOut"
    }, 14.0);
    
    tl.to(plane2, {
      opacity: 0,
      duration: 2.5,
      ease: "power1.in"
    }, 15.5);
  }

  // 3. Hot Air Balloon: Gentle floating up/down, swaying left/right
  function floatBalloon() {
    if (!balloon) return;
    
    gsap.to(balloon, {
      y: "-=35",
      duration: 6.5 + Math.random() * 2.5,
      ease: "sine.inOut",
      yoyo: true,
      repeat: -1
    });
    
    gsap.to(balloon, {
      x: "+=25",
      duration: 8.5 + Math.random() * 2.5,
      ease: "sine.inOut",
      yoyo: true,
      repeat: -1
    });
    
    gsap.to(balloon, {
      rotation: 3.5,
      duration: 5.5 + Math.random() * 1.5,
      ease: "sine.inOut",
      yoyo: true,
      repeat: -1
    });
  }

  // Launch animations
  flyJet();
  flyPaperPlane();
  floatBalloon();
}

function initCustomSelects() {
  const wrappers = document.querySelectorAll('.custom-select-wrapper');
  
  wrappers.forEach(wrapper => {
    const trigger = wrapper.querySelector('.custom-select-trigger');
    const panel = wrapper.querySelector('.custom-options-panel');
    const nativeSelect = wrapper.querySelector('select');
    const selectedTextSpan = wrapper.querySelector('.selected-text');
    const options = wrapper.querySelectorAll('.custom-option');
    
    if (!trigger || !panel || !nativeSelect || !selectedTextSpan) return;
    
    // Toggle dropdown open state
    trigger.addEventListener('click', (e) => {
      e.stopPropagation();
      
      // Close all other dropdowns
      wrappers.forEach(w => {
        if (w !== wrapper) {
          w.classList.remove('open');
        }
      });
      
      wrapper.classList.toggle('open');
    });
    
    // Handle option click
    options.forEach(option => {
      option.addEventListener('click', (e) => {
        e.stopPropagation();
        
        const value = option.getAttribute('data-value');
        const text = option.textContent;
        
        // Update selected text display
        selectedTextSpan.textContent = text;
        
        // Set native select value
        nativeSelect.value = value;
        
        // Trigger change event on native select (for validation or reactive changes)
        const event = new Event('change', { bubbles: true });
        nativeSelect.dispatchEvent(event);
        
        // Update active class on options list
        options.forEach(opt => opt.classList.remove('active'));
        option.classList.add('active');
        
        // Close dropdown
        wrapper.classList.remove('open');
      });
    });
  });
  
  // Close any open dropdowns if user clicks outside
  document.addEventListener('click', () => {
    wrappers.forEach(wrapper => {
      wrapper.classList.remove('open');
    });
  });
}
