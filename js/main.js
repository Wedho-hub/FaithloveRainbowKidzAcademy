// ── Mobile menu toggle ──
const toggle = document.getElementById('menu-toggle');
const mobileMenu = document.getElementById('mobile-menu');
toggle.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));
function closeMobile() { mobileMenu.classList.add('hidden'); }

// ── Scroll reveal ──
const observer = new IntersectionObserver((entries) => {
  entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
}, { threshold: 0.12 });
document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

// ── Navbar shadow on scroll ──
window.addEventListener('scroll', () => {
  document.getElementById('navbar').classList.toggle('shadow-lg', window.scrollY > 20);
});

// ── Contact form submit via AJAX ──
function handleFormSubmit() {
  const form = document.getElementById('contact-form');
  const name    = form.querySelector('[name="parent_name"]').value.trim();
  const phone   = form.querySelector('[name="phone"]').value.trim();
  const email   = form.querySelector('[name="email"]').value.trim();
  const age     = form.querySelector('[name="age_group"]').value;
  const message = form.querySelector('[name="message"]').value.trim();

  if (!name || !phone) {
    alert('Please fill in your name and phone number.');
    return;
  }

  const btn = form.querySelector('button[type="button"]');
  const originalText = btn.innerHTML;
  btn.disabled = true;
  btn.innerHTML = 'Sending... ⏳';

  fetch('contact.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ parent_name: name, phone, email, age_group: age, message })
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      alert('Thank you, ' + name + '! 🌈\nWe will get back to you soon on WhatsApp.');
      form.reset();
    } else {
      alert('Sorry, something went wrong. Please WhatsApp us directly.');
    }
  })
  .catch(() => {
    alert('Could not send message. Please WhatsApp us directly.');
  })
  .finally(() => {
    btn.disabled = false;
    btn.innerHTML = originalText;
  });
}
