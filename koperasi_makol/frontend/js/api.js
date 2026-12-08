/**
 * api.js — mengambil katalog produk dari backend NestJS (menggantikan data.php).
 * Dimuat SESUDAH js/data.js. Jika backend mati, halaman tetap jalan dengan data contoh.
 *
 * Ubah KOPERASI_API_URL jika alamat backend berbeda.
 */
(function () {
  var KOPERASI_API_URL = window.KOPERASI_API_URL || 'http://localhost:8000';

  try {
    // Sengaja sinkron: skrip halaman (toko.js dll.) langsung memakai KOPERASI_DATA saat dimuat.
    var xhr = new XMLHttpRequest();
    xhr.open('GET', KOPERASI_API_URL + '/api/ecommerce/products', false);
    xhr.send();

    if (xhr.status === 200) {
      var res = JSON.parse(xhr.responseText);
      KOPERASI_DATA.products = res.data;
      KOPERASI_DATA.categories = res.meta.categories;
    } else {
      console.warn('[api.js] Backend membalas status ' + xhr.status + ', memakai data contoh.');
    }
  } catch (err) {
    console.warn('[api.js] Backend tidak bisa dihubungi, memakai data contoh.', err);
  }
})();
