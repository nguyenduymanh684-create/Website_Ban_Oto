// Điều hướng trên màn hình nhỏ và menu xe trong header.
const menuButton = document.querySelector('.menu-toggle');
const mainNav = document.querySelector('.main-nav');
menuButton?.addEventListener('click', () => {
  const opened = mainNav.classList.toggle('is-open');
  menuButton.setAttribute('aria-expanded', String(opened));
});
document.querySelector('.dropdown-toggle')?.addEventListener('click', (event) => {
  const button = event.currentTarget;
  const opened = button.closest('.nav-products').classList.toggle('is-open');
  button.setAttribute('aria-expanded', String(opened));
});
document.querySelector('.account-toggle')?.addEventListener('click', (event) => {
  const button = event.currentTarget;
  const opened = button.closest('.account-menu').classList.toggle('is-open');
  button.setAttribute('aria-expanded', String(opened));
});

// Slider tự chuyển sau 5 giây, tạm dừng khi rê chuột hoặc đặt tiêu điểm.
const slider = document.querySelector('[data-slider]');
if (slider) {
  const slides = [...slider.querySelectorAll('.hero-slide')];
  const dots = [...slider.querySelectorAll('.slide-dots button')];
  let current = 0;
  let timer;
  const show = (index) => {
    current = (index + slides.length) % slides.length;
    slides.forEach((slide, i) => {
      slide.classList.toggle('is-active', i === current);
      slide.setAttribute('aria-hidden', String(i !== current));
      slide.querySelectorAll('a').forEach(link => { link.tabIndex = i === current ? 0 : -1; });
      dots[i].classList.toggle('is-active', i === current);
      dots[i].setAttribute('aria-current', String(i === current));
    });
  };
  const stop = () => clearInterval(timer);
  const start = () => { stop(); timer = setInterval(() => show(current + 1), 5000); };
  slider.querySelector('.slide-prev').addEventListener('click', () => { show(current - 1); start(); });
  slider.querySelector('.slide-next').addEventListener('click', () => { show(current + 1); start(); });
  dots.forEach((dot, i) => dot.addEventListener('click', () => { show(i); start(); }));
  slider.addEventListener('mouseenter', stop);
  slider.addEventListener('mouseleave', start);
  slider.addEventListener('focusin', stop);
  slider.addEventListener('focusout', (event) => { if (!slider.contains(event.relatedTarget)) start(); });
  show(0);
  start();
}

// Kiểm tra biểu mẫu để người dùng thấy lỗi ngay tại ô nhập.
document.querySelectorAll('[data-validate]').forEach(form => {
  const mode = form.dataset.validate;
  const setError = (field, message) => {
    const input = form.elements[field];
    if (!input) return;
    input.classList.toggle('invalid', Boolean(message));
    input.closest('.form-field').querySelector('.field-error').textContent = message;
  };
  const check = (field) => {
    const input = form.elements[field];
    if (!input) return true;
    const value = input.value.trim();
    let message = '';
    if (field === 'full_name' && (!/^[\p{L}]+(?:\s[\p{L}]+)*$/u.test(value) || [...value].length < 2 || [...value].length > 100)) message = 'Họ tên phải có 2–100 ký tự và chỉ gồm chữ cái.';
    if (field === 'phone' && !/^0[35789][0-9]{8}$/.test(value)) message = 'Số di động phải gồm 10 chữ số và bắt đầu bằng 03, 05, 07, 08 hoặc 09.';
    if (field === 'email' && (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value) || value.length > 255)) message = 'Vui lòng nhập email hợp lệ.';
    if (field === 'password' && mode === 'register' && (new TextEncoder().encode(value).length < 8 || new TextEncoder().encode(value).length > 72 || !/\p{L}/u.test(value) || !/[0-9]/.test(value))) message = 'Mật khẩu cần 8–72 byte, có ít nhất một chữ cái và một chữ số.';
    if (field === 'password' && mode === 'login' && !value) message = 'Vui lòng nhập mật khẩu.';
    if (field === 'confirm_password' && (!value || value !== form.elements.password.value)) message = 'Xác nhận mật khẩu chưa khớp.';
    setError(field, message);
    return !message;
  };
  const fields = mode === 'register' ? ['full_name', 'phone', 'email', 'password', 'confirm_password'] : mode === 'offer' ? ['full_name', 'phone'] : ['email', 'password'];
  fields.forEach(field => form.elements[field]?.addEventListener('input', () => check(field)));
  form.addEventListener('submit', event => {
    const valid = fields.map(check).every(Boolean);
    if (!valid) { event.preventDefault(); form.querySelector('.invalid')?.focus(); }
  });
});
document.querySelectorAll('.password-toggle').forEach(button => button.addEventListener('click', () => {
  const input = button.parentElement.querySelector('input');
  input.type = input.type === 'password' ? 'text' : 'password';
  button.textContent = input.type === 'password' ? 'Hiện' : 'Ẩn';
  button.setAttribute('aria-label', `${button.textContent} mật khẩu`);
}));
