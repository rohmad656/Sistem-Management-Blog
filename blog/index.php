<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistem Manajemen Blog (CMS)</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      display: flex;
      height: 100vh;
      margin: 0;
    }

    .sidebar {
      width: 250px;
      background-color: #2c3e50;
      color: white;
      padding-top: 20px;
    }

    .sidebar a {
      color: white;
      padding: 15px;
      display: block;
      text-decoration: none;
      cursor: pointer;
    }

    .sidebar a:hover {
      background-color: #34495e;
    }

    .content {
      flex: 1;
      padding: 20px;
      background-color: #ecf0f1;
      overflow-y: auto;
    }

    .header {
      background-color: #fff;
      padding: 15px;
      margin-bottom: 20px;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
  </style>
</head>

<body>
  <div class="sidebar">
    <h4 class="text-center mb-4">CMS Blog</h4>
    <a onclick="loadMenu('penulis')">Kelola Penulis</a>
    <a onclick="loadMenu('kategori')">Kelola Kategori</a>
    <a onclick="loadMenu('artikel')">Kelola Artikel</a>
  </div>
  <div class="content">
    <div class="header">
      <h2 id="judulHalaman">Selamat Datang di CMS Blog</h2>
    </div>
    <div id="appContainer">
      <p>Pilih menu di samping untuk mulai mengelola data.</p>
    </div>
  </div>

  <div class="modal fade" id="mainModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTitle">Form</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" id="modalBody">
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const appContainer = document.getElementById('appContainer');
    const modal = new bootstrap.Modal(document.getElementById('mainModal'));
    const modalBody = document.getElementById('modalBody');

    function loadMenu(menu) {
      document.getElementById('judulHalaman').innerText = 'Kelola ' + menu.charAt(0).toUpperCase() + menu.slice(1);
      if (menu === 'penulis') loadPenulis();
      else if (menu === 'kategori') loadKategori();
      else if (menu === 'artikel') loadArtikel();
    }

    // ==== LOGIKA PENULIS ====
    function loadPenulis() {
      fetch('ambil_penulis.php')
        .then(res => res.json())
        .then(data => {
          let html = `<button class="btn btn-primary mb-3" onclick="showFormPenulis()">Tambah Penulis</button>
                <table class="table table-bordered bg-white">
                    <thead><tr><th>Foto</th><th>Nama</th><th>Username</th><th>Aksi</th></tr></thead><tbody>`;

          data.forEach(p => {
            html += `<tr>
                        <td><img src="uploads_penulis/${p.foto}" width="50" height="50" style="object-fit:cover"></td>
                        <td>${p.nama_depan} ${p.nama_belakang}</td>
                        <td>${p.user_name}</td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick="showFormPenulis(${p.id})">Edit</button>
                            <button class="btn btn-sm btn-danger" onclick="hapusPenulis(${p.id})">Hapus</button>
                        </td>
                    </tr>`;
          });
          html += `</tbody></table>`;
          appContainer.innerHTML = html;
        });
    }

    function showFormPenulis(id = null) {
      document.getElementById('modalTitle').innerText = id ? 'Edit Penulis' : 'Tambah Penulis';

      let formHtml = `
            <form id="formPenulis" onsubmit="simpanPenulis(event)">
                <input type="hidden" name="id" id="penulisId" value="${id || ''}">
                <div class="mb-3">
                    <label>Nama Depan</label>
                    <input type="text" name="nama_depan" id="nama_depan" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Nama Belakang</label>
                    <input type="text" name="nama_belakang" id="nama_belakang" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Username</label>
                    <input type="text" name="user_name" id="user_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Password ${id ? '<small>(Kosongkan jika tidak diubah)</small>' : ''}</label>
                    <input type="password" name="password" id="password" class="form-control" ${id ? '' : 'required'}>
                </div>
                <div class="mb-3">
                    <label>Foto <small>(Max 2MB, jpg/png)</small></label>
                    <input type="file" name="foto" id="foto" class="form-control" accept="image/jpeg, image/png">
                </div>
                <button type="submit" class="btn btn-success w-100">Simpan</button>
            </form>`;

      modalBody.innerHTML = formHtml;
      modal.show();

      if (id) {
        fetch(`ambil_satu_penulis.php?id=${id}`)
          .then(res => res.json())
          .then(data => {
            document.getElementById('nama_depan').value = data.nama_depan;
            document.getElementById('nama_belakang').value = data.nama_belakang;
            document.getElementById('user_name').value = data.user_name;
          });
      }
    }

    function simpanPenulis(e) {
      e.preventDefault();
      let formData = new FormData(document.getElementById('formPenulis'));
      let url = formData.get('id') ? 'update_penulis.php' : 'simpan_penulis.php';

      fetch(url, {
          method: 'POST',
          body: formData
        })
        .then(res => res.json())
        .then(res => {
          if (res.status === 'sukses') {
            modal.hide();
            loadPenulis();
          } else {
            alert('Error: ' + res.pesan);
          }
        });
    }

    function hapusPenulis(id) {
      if (confirm('Yakin ingin menghapus penulis ini? (Gagal jika masih memiliki artikel)')) {
        fetch(`hapus_penulis.php?id=${id}`)
          .then(res => res.json())
          .then(res => {
            if (res.status === 'sukses') loadPenulis();
            else alert(res.pesan);
          });
      }
    }

    // ==== LOGIKA KATEGORI ARTIKEL ====
    function loadKategori() {
      fetch('ambil_kategori.php')
        .then(res => res.json())
        .then(data => {
          let html = `<button class="btn btn-primary mb-3" onclick="showFormKategori()">Tambah Kategori</button>
                <table class="table table-bordered bg-white">
                    <thead><tr><th>Nama Kategori</th><th>Keterangan</th><th>Aksi</th></tr></thead><tbody>`;

          data.forEach(k => {
            html += `<tr>
                        <td>${k.nama_kategori}</td>
                        <td>${k.keterangan}</td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick="showFormKategori(${k.id})">Edit</button>
                            <button class="btn btn-sm btn-danger" onclick="hapusKategori(${k.id})">Hapus</button>
                        </td>
                    </tr>`;
          });
          html += `</tbody></table>`;
          appContainer.innerHTML = html;
        });
    }

    function showFormKategori(id = null) {
      document.getElementById('modalTitle').innerText = id ? 'Edit Kategori' : 'Tambah Kategori';
      let formHtml = `
            <form id="formKategori" onsubmit="simpanKategori(event)">
                <input type="hidden" name="id" value="${id || ''}">
                <div class="mb-3">
                    <label>Nama Kategori</label>
                    <input type="text" name="nama_kategori" id="nama_kategori" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Keterangan</label>
                    <textarea name="keterangan" id="keterangan" class="form-control"></textarea>
                </div>
                <button type="submit" class="btn btn-success w-100">Simpan</button>
            </form>`;
      modalBody.innerHTML = formHtml;
      modal.show();

      if (id) {
        fetch(`ambil_satu_kategori.php?id=${id}`)
          .then(res => res.json())
          .then(data => {
            document.getElementById('nama_kategori').value = data.nama_kategori;
            document.getElementById('keterangan').value = data.keterangan;
          });
      }
    }

    function simpanKategori(e) {
      e.preventDefault();
      let formData = new FormData(document.getElementById('formKategori'));
      let url = formData.get('id') ? 'update_kategori.php' : 'simpan_kategori.php';

      fetch(url, {
          method: 'POST',
          body: formData
        })
        .then(res => res.json())
        .then(res => {
          if (res.status === 'sukses') {
            modal.hide();
            loadKategori();
          } else {
            alert(res.pesan);
          }
        });
    }

    function hapusKategori(id) {
      if (confirm('Yakin ingin menghapus kategori ini? (Gagal jika masih memiliki artikel)')) {
        fetch(`hapus_kategori.php?id=${id}`)
          .then(res => res.json())
          .then(res => {
            if (res.status === 'sukses') loadKategori();
            else alert(res.pesan);
          });
      }
    }

    // ==== LOGIKA ARTIKEL ====
    function loadArtikel() {
      fetch('ambil_artikel.php')
        .then(res => res.json())
        .then(data => {
          let html = `<button class="btn btn-primary mb-3" onclick="showFormArtikel()">Tambah Artikel</button>
                <table class="table table-bordered bg-white">
                    <thead><tr><th>Gambar</th><th>Judul</th><th>Kategori</th><th>Penulis</th><th>Tanggal</th><th>Aksi</th></tr></thead><tbody>`;

          data.forEach(a => {
            html += `<tr>
                        <td><img src="uploads_artikel/${a.gambar}" width="80" height="50" style="object-fit:cover"></td>
                        <td>${a.judul}</td>
                        <td>${a.kategori}</td>
                        <td>${a.penulis}</td>
                        <td><small>${a.hari_tanggal}</small></td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick="showFormArtikel(${a.id})">Edit</button>
                            <button class="btn btn-sm btn-danger" onclick="hapusArtikel(${a.id})">Hapus</button>
                        </td>
                    </tr>`;
          });
          html += `</tbody></table>`;
          appContainer.innerHTML = html;
        });
    }

    async function showFormArtikel(id = null) {
      document.getElementById('modalTitle').innerText = id ? 'Edit Artikel' : 'Tambah Artikel';

      const [resPen, resKat] = await Promise.all([
        fetch('ambil_penulis.php'), fetch('ambil_kategori.php')
      ]);
      const penulis = await resPen.json();
      const kategori = await resKat.json();

      let optPenulis = penulis.map(p => `<option value="${p.id}">${p.nama_depan} ${p.nama_belakang}</option>`).join('');
      let optKategori = kategori.map(k => `<option value="${k.id}">${k.nama_kategori}</option>`).join('');

      let formHtml = `
            <form id="formArtikel" onsubmit="simpanArtikel(event)">
                <input type="hidden" name="id" value="${id || ''}">
                <div class="mb-3">
                    <label>Judul Artikel</label>
                    <input type="text" name="judul" id="judul" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Kategori</label>
                    <select name="id_kategori" id="id_kategori" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        ${optKategori}
                    </select>
                </div>
                <div class="mb-3">
                    <label>Penulis</label>
                    <select name="id_penulis" id="id_penulis" class="form-control" required>
                        <option value="">-- Pilih Penulis --</option>
                        ${optPenulis}
                    </select>
                </div>
                <div class="mb-3">
                    <label>Isi Artikel</label>
                    <textarea name="isi" id="isi" class="form-control" rows="5" required></textarea>
                </div>
                <div class="mb-3">
                    <label>Gambar <small>(Max 2MB, jpg/png)</small></label>
                    <input type="file" name="gambar" id="gambar" class="form-control" accept="image/jpeg, image/png" ${id ? '' : 'required'}>
                </div>
                <button type="submit" class="btn btn-success w-100">Simpan</button>
            </form>`;

      modalBody.innerHTML = formHtml;
      modal.show();

      if (id) {
        fetch(`ambil_satu_artikel.php?id=${id}`)
          .then(res => res.json())
          .then(data => {
            document.getElementById('judul').value = data.judul;
            document.getElementById('id_kategori').value = data.id_kategori;
            document.getElementById('id_penulis').value = data.id_penulis;
            document.getElementById('isi').value = data.isi;
          });
      }
    }

    function simpanArtikel(e) {
      e.preventDefault();
      let formData = new FormData(document.getElementById('formArtikel'));
      let url = formData.get('id') ? 'update_artikel.php' : 'simpan_artikel.php';

      fetch(url, {
          method: 'POST',
          body: formData
        })
        .then(res => res.json())
        .then(res => {
          if (res.status === 'sukses') {
            modal.hide();
            loadArtikel();
          } else {
            alert(res.pesan);
          }
        });
    }

    function hapusArtikel(id) {
      if (confirm('Yakin ingin menghapus artikel beserta gambarnya?')) {
        fetch(`hapus_artikel.php?id=${id}`)
          .then(res => res.json())
          .then(res => {
            if (res.status === 'sukses') loadArtikel();
            else alert(res.pesan);
          });
      }
    }
  </script>
</body>

</html>