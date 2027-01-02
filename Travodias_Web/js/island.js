(() => {
  const $ = s => document.querySelector(s);
  const all = s => [...document.querySelectorAll(s)];
  const number = i => String(i + 1).padStart(2, '0');
  const photo = file => new URL('assets/' + file + '.png', document.baseURI).href;
  const picture = file => `style="--photo:url('${photo(file)}')"`;
  const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const catalog = {
    sigiriya: ['sigiriya_rock', 'Heritage', 'Climb past the lion paws to a ruined palace above a sea of trees.'],
    ella: ['ella_train', 'Highlands', 'Follow the blue train over Nine Arch Bridge and into the tea hills.'],
    kandy: ['kandy_temple', 'Heritage', 'Walk the lakeshore to the Temple of the Sacred Tooth Relic.'],
    trinco: ['trinco_beach', 'Beaches', 'Swim in clear eastern waters and explore the reefs around Pigeon Island.'],
    yala: ['yala_leopard', 'Wildlife', 'Head out at first light in search of elephants and elusive leopards.'],
    downsouth: ['downsouth_lighthouse', 'Beaches', 'Wander the lanes of the Dutch fort before sunset on the ramparts.'],
    jaffna: ['jaffna_temple', 'Heritage', 'Explore the northern peninsula through colourful temples and Tamil cooking.'],
    colombo: ['colombo_skyline', 'City', 'Start with a market walk and finish by the sea at the Colombo seafront.']
  };
  const places = Object.entries(catalog).map(([id,[file,group,story]]) => {
    const panel = $('.city-panel[data-city="' + id + '"]');
    const name = panel.querySelector('.city-title').textContent;
    const url = 'destinations.php#' + id;
    panel.style.setProperty('--photo', 'url(' + photo(file) + ')');
    panel.insertAdjacentHTML('beforeend', `<a class="sunrise" href="${url}">Explore ${name} ↗</a>`);
    return {id, name, file, group, story, panel, url};
  });
  const intro = $('.arrival');
  const skip = () => {
    if (!intro.isConnected) return;
    intro.remove();
    requestAnimationFrame(() => {
      if (!animate || visible !== 0 || window.scrollY > stage.clientHeight) return;
      revealCopy();
      $('.spotlight .actions').animate([
        { opacity: 0, translate: '0 10px' }, { opacity: 1, translate: '0 0' }
      ], { duration: 480, delay: 250, fill: 'backwards', easing: 'ease-out' });
    });
  };
  intro.querySelector('button').onclick = skip;
  if (reduced || location.hash) skip();
  try {
    if (sessionStorage.visited) skip();
    sessionStorage.visited = 'yes';
  } catch {}
  setTimeout(skip, 2800);

  const strip = $('.filmstrip');
  const stage = $('.hero-slideshow');
  stage.innerHTML = places.map((p,i) => `<img class="hero-slide" alt="" fetchpriority="${i ? 'low' : 'high'}" src="${photo(p.file)}">`).join('');
  strip.innerHTML = places.map((p,i) => `<button><i class="slide-fill" aria-hidden="true"></i><img alt="" src="${photo(p.file)}"><span>${number(i)}<b>${p.name}</b></span></button>`).join('');
  let index = 0, playing = !reduced, progress;
  const [prev, pause, next] = all('.slide-tools button');
  const track = $('.slide-track');
  $('.slide-count').textContent = number(places.length - 1);
  const slides = all('.hero-slide');
  const tabs = all('.filmstrip button');
  const copy = all('.spotlight .ribbon, .spotlight h2, .spotlight p');
  const animate = !reduced && typeof stage.animate === 'function';
  let visible = -1, request = 0;

  function updateCopy(p) {
    copy[0].textContent = p.group + ' / ' + p.panel.querySelector('.city-subtitle').textContent;
    copy[1].textContent = p.name;
    copy[2].textContent = p.story;
    $('.spotlight a').href = p.url;
  }

  function revealCopy() {
    copy.forEach((el, j) => {
      // Keep the heading intact for screen readers and natural line wrapping.
      const title = j === 1;
      const start = { opacity: 0, translate: title ? '0 24px' : '0 12px' };
      const end = { opacity: 1, translate: '0 0' };
      if (title) {
        start.clipPath = 'inset(-10% -5% 100%)';
        end.clipPath = 'inset(-10% -5% -15%)';
      }
      el.animate([start, end], {
        delay: j * 85, duration: title ? 680 : 500,
        easing: 'cubic-bezier(.2,.8,.2,1)', fill: 'backwards'
      });
    });
  }

  async function show(i) {
    const direction = Math.sign(i - index);
    index = (i + places.length) % places.length;
    const token = ++request;
    progress?.cancel();
    const incoming = slides[index];
    const transition = animate && visible !== -1;
    if (transition && incoming.decode) {
      try { await incoming.decode(); }
      catch {
        if (token === request) {
          index = visible;
          schedule();
        }
        return;
      }
    }
    if (token !== request) return;
    schedule();
    if (visible === index) {
      updateCopy(places[index]);
      return;
    }
    visible = index;
    const p = places[index];
    // Keep the outgoing photo opaque beneath the dissolve, even on rapid taps.
    stage.append(incoming);
    incoming.getAnimations?.().forEach(animation => animation.cancel());
    incoming.classList.add('active');
    const settle = () => {
      if (slides[visible] !== incoming) return;
      slides.forEach(slide => slide.classList.toggle('active', slide === incoming));
    };
    if (transition) {
      const reveal = incoming.animate([
        { opacity: 0, transform: `translateX(${direction * 2}%) scale(1.09)` },
        { opacity: 1, offset: .72 },
        { opacity: 1, transform: 'translateX(0) scale(1)' }
      ], { duration: 1150, easing: 'cubic-bezier(.22,.65,.24,1)' });
      reveal.onfinish = settle;
      copy.forEach(el => el.getAnimations().forEach(a => a.cancel()));
      const exits = copy.map(el => el.animate([
        { opacity: 1 }, { opacity: 0, transform: 'translateY(-7px)' }
      ], { duration: 140, fill: 'forwards' }));
      exits[0].onfinish = () => {
        exits.forEach(a => a.cancel());
        if (slides[visible] !== incoming) return;
        updateCopy(p);
        revealCopy();
      };
    } else {
      settle();
      updateCopy(p);
    }
    $('.slide-tools strong').textContent = number(index);
    track.style.setProperty('--position', (index + 1) / places.length);
    tabs.forEach((b,j) => {
      b.setAttribute('aria-pressed', j === index);
      if (index === j) strip.scrollTo({
        left: b.offsetLeft - strip.clientWidth / 2 + b.clientWidth / 2,
        behavior: transition ? 'smooth' : 'instant'
      });
    });
  }
  function schedule() {
    const fill = tabs[index].querySelector('.slide-fill');
    progress = fill.animate(
      { transform: ['scaleX(0)', 'scaleX(1)'] },
      { duration: 4000, easing: 'linear', fill: 'forwards' }
    );
    progress.onfinish = () => show(index + 1);
    updatePlayback();
  }
  function updatePlayback() {
    if (playing) progress.play();
    else progress.pause();
    pause.querySelector('path').setAttribute('d', playing ? 'M8 5v14M16 5v14' : 'M7 4l12 8-12 8Z');
    pause.setAttribute('aria-label', playing ? 'Pause slideshow' : 'Play slideshow');
  }
  prev.onclick = () => show(index - 1);
  next.onclick = () => show(index + 1);
  pause.onclick = () => { playing = !playing; updatePlayback(); };
  tabs.forEach((b,i) => b.onclick = () => show(i));
  onTravelSwipe($('#hero'), direction => show(index + direction));
  show(0);

  function choices(el, labels, onSelect) {
    el.innerHTML = labels.map(label => `<button>${label}</button>`).join('');
    const buttons = [...el.children];
    buttons.forEach((b,i) => b.onclick = () => {
      buttons.forEach(btn => btn.setAttribute('aria-pressed', b === btn));
      onSelect(i, labels[i]);
    });
    buttons[0].click();
  }
  const heading = (tag,title) => `<span class="ribbon">${tag}</span><h2>${title}</h2>`;
  const sides = ['Ancient','Wild','Coastal','Misty','Spirited'];
  const snapshots = [0,4,3,1,6].map((index,i) => {
    const p = places[index];
    return `<a class="snapshot" href="${p.url}" inert>
      <img loading="lazy" src="${photo(p.file)}" alt="${p.name}">
      <div><small><i class="fa-solid fa-location-dot" aria-hidden="true"></i> ${p.name}</small>
        <h3>${sides[i]} Sri Lanka</h3>
      </div>
    </a>`;
  });
  $('#discovery').innerHTML = `<div>${heading('Our philosophy','Discover the <em>many sides</em> of Sri Lanka.')}<div class="sides"></div></div>
    <div class="snapshot-stack">
      ${snapshots.join('')}
      <svg class="travel-stamp" viewBox="0 0 100 100" aria-hidden="true">
        <circle cx="50" cy="50" r="50" fill="#152631"/>
        <defs><path id="stamp-ring" d="M50 50m-39 0a39 39 0 1 1 78 0a39 39 0 1 1 -78 0"/></defs>
        <text fill="#ffc449" font-size="9" font-weight="700"><textPath href="#stamp-ring" textLength="243">TRAVODIAS TOURS &amp; TRAVELS • SRI LANKA • </textPath></text>
        <g stroke="#ff8956" stroke-width="2.3" fill="none" stroke-linejoin="round">
          <circle cx="50" cy="50" r="11"/><path d="M55 45l-3 7-7 3 3-7z"/>
        </g>
      </svg>
      <span class="welcome-tag">Ayubowan!</span>
    </div>`;
  const prints = all('#discovery .snapshot');
  choices($('.sides'), sides, i => {
    prints.forEach((card,j) => {
      card.dataset.depth = (j - i + prints.length) % prints.length;
      card.inert = i !== j;
    });
  });
  function filter(el, callback) {
    choices(el, ['All', ...new Set(places.map(p => p.group))], (_,label) =>
      callback(places.filter(p => label === 'All' || p.group === label)));
  }
  filter($('.island-filters'), list => {
    choices($('.city-tabs'), list.map(p => p.name), i => {
      const city = list[i];
      places.forEach(p => p.panel.classList.toggle('active', p === city));
      document.dispatchEvent(new CustomEvent('island-city',{detail:city.id}));
    });
  });
  const cityDeck = $('.map-scroll-cities');
  onTravelSwipe(cityDeck, direction => {
    const tabs = all('.city-tabs button');
    const position = tabs.findIndex(b => b.getAttribute('aria-pressed') === 'true');
    tabs[(position + direction + tabs.length) % tabs.length].click();
  });
  const whatsapp = '<a href="https://wa.me/94716524804">Chat on WhatsApp ↗</a>';
  const plan = '<a class="sunrise" href="#build">Plan your trip ↗</a>';
  $('#why').innerHTML = `<div class="container">${heading('Private journeys','Why travel with <em>Travodias?</em>')}
    <div class="reasons"><article ${picture('ella_train')}>Journeys designed around you</article>
    <article>Local knowledge and personal care</article><article ${picture('tuktuk_adventure')}>Transport with a private guide</article>
    <article>One point of contact</article><article ${picture('lankan_hoppers')}>A taste of home cooking</article></div></div>`;
  const files = ['trinco_beach','yala_leopard','ella_train','jaffna_temple','lankan_hoppers','local_tea_moment','downsouth_lighthouse','sigiriya_rock'];
  const cards = all('.exp-card');
  cards.forEach((card,i) => {
    const title = card.querySelector('h4').textContent;
    card.style.setProperty('--photo', 'url(' + photo(files[i]) + ')');
    card.insertAdjacentHTML('afterbegin', `<button aria-label="${title}">${number(i)}</button>`);
    card.insertAdjacentHTML('beforeend', `<a href="contact.php?request=${encodeURIComponent('Please include ' + title + ' in my trip.')}">Add to my enquiry ↗</a>`);
    const open = () => cards.forEach(c => {
      c.classList.toggle('expanded', c === card);
      c.querySelector('button').setAttribute('aria-expanded', c === card);
    });
    card.querySelector('button').onclick = open;
    card.addEventListener('pointerenter', e => {
      if (e.pointerType === 'mouse' && matchMedia('(hover:hover)').matches) open();
    });
  });
  cards[0].querySelector('button').click();
  $('#tailor').innerHTML = `<div class="container split"><div>${heading('Tailor-made travel','Your trip.<br><em>Your way.</em>')}
    <p>Choose your stops, set your pace and let our team shape the route.</p>
    <div class="actions">${plan} ${whatsapp}</div></div><div class="prints"><img src="${photo('ella_train')}" alt="Hill country train"><img src="${photo('sigiriya_rock')}" alt="Sigiriya"></div></div>`;
  $('#postcards').innerHTML = `<div class="container">${heading('Across the island','Explore the island,<br><em>one postcard at a time.</em>')}
    <div class="arrows"><button aria-label="Previous postcard">←</button><button aria-label="Next postcard">→</button></div></div>
    <div class="post-row">${places.map((p,i) => `<a class="print" href="${p.url}" ${picture(p.file)}><strong>${number(i)}</strong><small>${p.group}</small><h3>${p.name} ↗</h3></a>`).join('')}</div>`;
  all('.arrows button').forEach((b,i) => b.onclick = () => {
    const row = $('.post-row');
    row.scrollBy({left:(i ? 1 : -1) * (row.firstElementChild.offsetWidth + 16),behavior:reduced?'instant':'smooth'});
  });

  $('#island-gallery').innerHTML = `${heading('In pictures','Immersive <em>island gallery</em>')}
    <div class="photo-filters"></div><div class="mosaic"></div><a class="sunrise" href="gallery.php">All moments ↗</a>
    <dialog class="viewer"><form method="dialog"><button aria-label="Close photo">×</button></form><img><h3></h3></dialog>`;
  const viewer = $('.viewer');
  function photoButtons(container,list) {
    container.innerHTML = list.map(p => `<button><img loading="lazy" alt="${p.name}" src="${photo(p.file)}"><span>${p.name} ↗</span></button>`).join('');
    [...container.children].forEach((b,i) => b.onclick = () => {
      viewer.querySelector('img').src = photo(list[i].file);
      viewer.querySelector('img').alt = viewer.querySelector('h3').textContent = list[i].name;
      viewer.showModal();
    });
  }
  filter($('.photo-filters'), list => photoButtons($('.mosaic'), list));
  $('#memories').innerHTML = `<div class="container">${heading('The little things','Smiles across <em>the island</em>')}<a href="gallery.php">Explore all moments ↗</a></div><div class="wall"></div><div class="wall"></div>`;
  const moments = [...places,{name:'Tea time',file:'local_tea_moment'},{name:'Hoppers',file:'lankan_hoppers'},{name:'Tuk-tuk ride',file:'tuktuk_adventure'},{name:'In flight',file:'moment_plane-ride'}];
  all('.wall').forEach((row,i) => {
    const photos = moments.slice(i * 6,i * 6 + 6);
    photoButtons(row,photos.concat(photos));
  });

  $('#build').innerHTML = `${heading('Your itinerary','Build your <em>dream route.</em>')}
    <div class="route-layout"><div class="route-form"><small>01 Places　 02 Travel party　 03 Duration</small>
    <h3>Where would you love to go?</h3><div class="picks"></div>
    <div class="actions"><button id="back">Back</button><button class="sunrise" id="forward">Continue →</button></div></div>
    <aside><small>TRAVODIAS　 /　 BOARDING PASS</small><h3>YOU　✈　CMB</h3><p aria-live="polite"></p><a href="planner.php">Open full planner ↗</a></aside></div>`;
  let step = 0;
  const selected = [tripStops.route,[],[]];
  const fields = [places.map(p => p.name),['Solo','Couple','Family','Friends'],['3','5','7','10','14']];
  const forward = $('#forward');
  function renderStep() {
    $('#back').hidden = step === 0;
    forward.textContent = step === 2 ? 'Review enquiry ↗' : 'Continue →';
    $('.route-form h3').textContent = ['Where would you love to go?', 'Who is travelling?', 'How many days?'][step];
    $('.picks').innerHTML = fields[step].map((label,i) => `<button ${step ? '' : picture(places[i].file)}>${label}${step === 2 ? ' days' : ''}</button>`).join('');
    function update() {
      const ids = selected[0].map(name => places.find(place => place.name === name).id);
      tripStops.set(ids);
      $('.route-layout aside a').href = 'planner.php?' + new URLSearchParams({
        stops: ids.join(','), companion: selected[1][0]?.toLowerCase() || '', duration: selected[2][0] || ''
      });
      forward.disabled = !selected[step].length;
      all('.picks button').forEach((b,i) => b.setAttribute('aria-pressed',selected[step].includes(fields[step][i])));
      $('.route-layout aside p').textContent = [selected[0].join(' → ') || 'Select stops in travel order',selected[1][0],selected[2].length && selected[2][0] + ' days'].filter(Boolean).join('\n\n');
    }
    all('.picks button').forEach((b,i) => b.onclick = () => {
      const value = fields[step][i];
      if (step) selected[step] = [value];
      else if (selected[0].includes(value)) selected[0].splice(selected[0].indexOf(value),1);
      else selected[0].push(value);
      update();
    });
    update();
  }
  $('#back').onclick = () => { step--; renderStep(); };
  forward.onclick = () => {
    if (step < 2) { step++; renderStep(); return; }
    const request = `Please plan a ${selected[2][0]}-day trip for me (${selected[1][0]}). My preferred route is ${selected[0].join(' → ')}.`;
    location.href = 'contact.php?' + new URLSearchParams({request, interest:'Custom Private Tour',
      route:selected[0].join(' → '), duration:selected[2][0],
      travelers: {Solo:1,Couple:2,Family:4,Friends:6}[selected[1][0]]});
  };
  renderStep();
  $('#ready').innerHTML = `<div class="container">${heading('Start planning','Ready to feel <em>Sri Lanka?</em>')}<div class="actions">${plan}${whatsapp}<a href="contact.php">Send an enquiry ↗</a></div></div>`;
})();

window.addEventListener('load', () => {
  const target = document.getElementById(location.hash.slice(1));
  if (target) requestAnimationFrame(() => target.scrollIntoView({behavior:'instant'}));
});
