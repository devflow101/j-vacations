// Banner photos
const slides = [...document.querySelectorAll('.slide')];
const place = document.getElementById('place');
const tag = document.querySelector('.tag');
const play = document.getElementById('play');
const icons = { pause: 'M9 5v14M15 5v14', play: 'm8 5 11 7-11 7z' };
let current = 0, timer = null;

// Each photo loads just before it is needed, so the page opens quickly
function load(i) {
  const slide = slides[(i + slides.length) % slides.length];
  const img = slide.querySelector('img');
  if (img.dataset.src) {
    const phone = slide.querySelector('source');
    phone.srcset = phone.dataset.srcset;
    img.src = img.dataset.src; delete img.dataset.src; }
}
let wanted = 0;
async function show(i) {
  wanted = (i + slides.length) % slides.length;
  const target = wanted;
  load(target);
  // Wait for the photo, so the name never changes before the picture does
  await slides[target].querySelector('img').decode().catch(() => {});
  if (target !== wanted || target === current) return;
  slides[current].classList.remove('on');
  current = target;
  slides[current].classList.add('on');
  place.textContent = slides[current].dataset.place;
  tag.classList.remove('pop');
  void tag.offsetWidth;
  tag.classList.add('pop');
  load(current + 1);
}
function run(on) {
  clearInterval(timer);
  timer = on ? setInterval(() => show(current + 1), 5000) : null;
  play.setAttribute('aria-label', on ? 'Pause photos' : 'Play photos');
  play.querySelector('path').setAttribute('d', on ? icons.pause : icons.play);
}
play.onclick = () => run(!timer);
addEventListener('load', () => load(1));
run(!matchMedia('(prefers-reduced-motion: reduce)').matches);

// Enquiry form: "Send on WhatsApp" turns the answers into a ready-written message
const form = document.getElementById('form');
const viaWa = document.getElementById('viaWa');
const total = document.getElementById('total');
const hint = total.textContent;
function travellers() {
  const [adults, children, infants] = ['adults', 'children', 'infants'].map(k => Number(form.elements[k].value) || 0);
  const sum = adults + children + infants;
  if (!sum) return null;
  const say = (n, one, many) => `${n} ${n === 1 ? one : many}`;
  return { sum, text: `${sum} in total: ${say(adults, 'adult', 'adults')} (12+), ${say(children, 'child', 'children')} (2 to 11), ${say(infants, 'infant', 'infants')} (under 2)` };
}
document.getElementById('who').addEventListener('input', () => {
  const t = travellers();
  total.textContent = t ? `Total travellers: ${t.sum}` : hint;
});
viaWa.addEventListener('click', e => {
  if (!form.reportValidity()) { e.preventDefault(); return; }
  const f = new FormData(form);
  const rows = [['Name', 'name'], ['Phone', 'phone'], ['Email', 'email'], ['I need', 'service'],
    ['Destination', 'destination'], ['When', 'when'], ['Travellers', 'travellers'], ['Notes', 'message']];
  f.set('travellers', travellers().text);
  const text = 'Hello Joy, I have an enquiry from your website.\n' +
    rows.filter(([, k]) => f.get(k).trim()).map(([l, k]) => `${l}: ${f.get(k).trim()}`).join('\n');
  viaWa.href = 'https://wa.me/917707812574?text=' + encodeURIComponent(text);
});

// Close the WhatsApp menu when clicking elsewhere or pressing Escape
const chat = document.querySelector('.chat');
new IntersectionObserver(([hero]) => {
  chat.classList.toggle('wait', hero.isIntersecting);
}, { rootMargin: '-120px 0px 0px' }).observe(document.querySelector('.hero'));
// Tapping a destination opens the quote form with that place filled in
document.querySelectorAll('.places [data-place]').forEach(link => link.addEventListener('click', () => {
  const { place } = link.dataset;
  form.elements.destination.value = place;
  if (!form.elements.service.value) form.elements.service.value = 'Tour package';
  document.getElementById('ask').textContent = `Planning a trip to ${place}? Add your details and Joy will get back to you.`;
}));
// The arrows bounce when the destinations first come into view, then stay still
const places = document.querySelector('.places');
new IntersectionObserver(([p], watch) => {
  if (p.isIntersecting) { places.classList.add('nudge'); watch.disconnect(); }
}, { threshold: .5 }).observe(places);
document.addEventListener('click', e => { if (!chat.contains(e.target)) chat.open = false; });
document.addEventListener('keydown', e => { if (e.key === 'Escape') chat.open = false; });
