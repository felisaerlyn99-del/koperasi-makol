/**
 * auth-pages.js — logika halaman login.html dan register.html (memanggil backend NestJS).
 * Ubah KOPERASI_API_URL jika alamat backend berbeda.
 */
(function () {
  var API = window.KOPERASI_API_URL || 'http://localhost:8000';

  var errorBox = document.getElementById('authError');
  function showError(msg) {
    if (!errorBox) return;
    errorBox.textContent = msg;
    errorBox.hidden = false;
  }

  function saveSession(data) {
    localStorage.setItem('koperasi_token', data.access_token);
    localStorage.setItem('koperasi_user', JSON.stringify(data.user));
    // 'anggota' = petani mitra; selain itu dianggap pembeli (dipakai untuk tampilan menu)
    localStorage.setItem('koperasi_role', data.user.role === 'anggota' ? 'petani' : 'pembeli');
  }

  function destination(user) {
    var redirect = new URLSearchParams(window.location.search).get('redirect');
    // hanya izinkan tujuan berupa nama halaman lokal (cegah open redirect)
    if (redirect && /^[a-z0-9\-]+\.html(\?.*)?$/i.test(redirect)) return redirect;
    return user.role === 'anggota' ? 'dashboard-petani.html' : 'toko.html';
  }

  async function submitTo(path, payload, button) {
    button.disabled = true;
    var oldText = button.textContent;
    button.textContent = 'Memproses...';
    if (errorBox) errorBox.hidden = true;
    try {
      var res = await fetch(API + path, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });
      var body = await res.json().catch(function () { return {}; });
      if (!res.ok) {
        var msg = Array.isArray(body.message) ? body.message.join(', ') : body.message;
        showError(msg || 'Terjadi kesalahan, coba lagi.');
        return;
      }
      saveSession(body.data);
      window.location.href = destination(body.data.user);
    } catch (err) {
      showError('Tidak bisa terhubung ke server. Pastikan backend sudah berjalan.');
    } finally {
      button.disabled = false;
      button.textContent = oldText;
    }
  }

  var loginForm = document.getElementById('loginForm');
  if (loginForm) {
    loginForm.addEventListener('submit', function (e) {
      e.preventDefault();
      submitTo('/api/auth/login', {
        email: document.getElementById('emailInput').value,
        password: document.getElementById('passwordInput').value
      }, document.getElementById('submitBtn'));
    });
  }

  var registerForm = document.getElementById('registerForm');
  if (registerForm) {
    registerForm.addEventListener('submit', function (e) {
      e.preventDefault();
      submitTo('/api/auth/register', {
        name: document.getElementById('nameRegisterInput').value,
        email: document.getElementById('emailRegisterInput').value,
        phone_number: document.getElementById('phoneRegisterInput').value,
        password: document.getElementById('passwordRegisterInput').value
      }, document.getElementById('submitBtn'));
    });
  }
})();
