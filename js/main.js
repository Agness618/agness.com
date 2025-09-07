// Smooth scroll
document.querySelectorAll('.nav-links a').forEach(link => {
  link.addEventListener('click', e => {
    const href = link.getAttribute('href');
    if (href?.startsWith('#')) {
      e.preventDefault();
      document.querySelector(href)?.scrollIntoView({ behavior: 'smooth' });
    }
  });
});

// Testimonials carousel
let tIndex = 0;
const testimonials = document.querySelectorAll('.testimonial');
if (testimonials.length) {
  setInterval(() => {
    testimonials[tIndex].classList.remove('active');
    tIndex = (tIndex + 1) % testimonials.length;
    testimonials[tIndex].classList.add('active');
  }, 4000);
}

// Contact form AJAX submit
const form = document.getElementById('contactForm');
const statusEl = document.getElementById('formStatus');

if (form) {
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const data = new FormData(form);
    const name = data.get('name').trim();
    const email = data.get('email').trim();
    const message = data.get('message').trim();

    if (!name || !email.includes('@') || message.length < 10) {
      statusEl.textContent = 'Please fill all fields correctly (message ≥ 10 chars).';
      statusEl.style.color = 'red';
      return;
    }

    statusEl.textContent = 'Sending...';
    statusEl.style.color = '';

    try {
      const res = await fetch('php/contact.php', { method: 'POST', body: data });
      const json = await res.json();
      if (json.ok) {
        statusEl.textContent = json.message || 'Thanks! Your message has been received.';
        statusEl.style.color = 'green';
        form.reset();
      } else {
        statusEl.textContent = json.message || 'Something went wrong.';
        statusEl.style.color = 'red';
      }
    } catch (err) {
      statusEl.textContent = 'Network error. Please try again.';
      statusEl.style.color = 'red';
    }
  });
}
