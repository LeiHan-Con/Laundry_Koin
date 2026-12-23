<?php
  $actionUrl = $editPelanggan ? url('/pelanggan/update/' . $editPelanggan->id) : url('/pelanggan/simpan');
  $valNama   = old('nama', $editPelanggan->nama ?? '');
  $valNoHp   = old('no_hp', $editPelanggan->no_hp ?? '');
  $valAlamat = old('alamat', $editPelanggan->alamat ?? '');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Pelanggan - Laundry Koin</title>
  <style>
    * { box-sizing: border-box; }
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      margin: 0;
      background: #eef3f8;
      color: #13294b;
    }
    .navbar {
      background: #13294b;
      padding: 14px 24px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 12px;
    }
    .brand {
      color: white;
      font-size: 20px;
      font-weight: 700;
      text-decoration: none;
    }
    .nav-links {
      display: flex;
      gap: 10px;
      align-items: center;
    }
    .nav-links a {
      color: #dbe4f0;
      text-decoration: none;
      padding: 8px 14px;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 500;
    }
    .nav-links a:hover { background: rgba(255,255,255,0.1); }
    .nav-links a.active { background: #1e90e8; color: white; }

    .container {
      max-width: 980px;
      margin: 28px auto;
      padding: 0 20px;
    }
    .card {
      background: white;
      border-radius: 14px;
      padding: 24px;
      margin-bottom: 22px;
      box-shadow: 0 8px 24px rgba(19,41,75,0.08);
    }
    .card-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 12px;
      margin-bottom: 16px;
    }
    h2 { margin: 0 0 16px; font-size: 19px; color: #13294b; }
    .card-header h2 { margin: 0; }

    .alert {
      padding: 12px 16px;
      border-radius: 8px;
      margin-bottom: 18px;
      font-size: 14px;
    }
    .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

    .form-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 14px;
    }
    .full-width { grid-column: 1 / -1; }
    label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #334155; }
    input, textarea {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #a9bfd6;
      border-radius: 8px;
      font-size: 14px;
      font-family: inherit;
    }
    textarea { resize: vertical; min-height: 70px; }
    .form-actions {
      margin-top: 16px;
      display: flex;
      gap: 10px;
      align-items: center;
    }
    .search-form {
      display: flex;
      gap: 8px;
      align-items: center;
    }
    .search-form input { width: 220px; padding: 8px 12px; }

    .btn {
      border: 0;
      padding: 10px 18px;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      display: inline-block;
    }
    .btn-primary { background: #1e90e8; color: white; }
    .btn-primary:hover { background: #1677c5; }
    .btn-secondary { background: #e2e8f0; color: #334155; }
    .btn-sm { padding: 8px 14px; font-size: 13px; }
    .btn-edit { background: #e0f2fe; color: #0369a1; padding: 6px 12px; font-size: 13px; border-radius: 6px; text-decoration: none; font-weight: 600; }
    .btn-delete { background: #fee2e2; color: #b91c1c; padding: 6px 12px; font-size: 13px; border-radius: 6px; border: 0; cursor: pointer; font-weight: 600; }

    .table-wrap { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; font-size: 14px; }
    th, td { padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0; }
    th { background: #f8fafc; color: #475569; font-weight: 600; }
    .aksi { display: flex; gap: 6px; align-items: center; }
    .empty { text-align: center; color: #64748f; padding: 24px 0; }
  </style>
</head>
<body>
  <nav class="navbar">
    <a href="<?php echo url('/paket'); ?>" class="brand">Laundry Koin</a>
    <div class="nav-links">
      <a href="<?php echo url('/paket'); ?>">Paket Layanan</a>
      <a href="<?php echo url('/pelanggan'); ?>" class="active">Data Pelanggan</a>
      <a href="<?php echo url('/login'); ?>">Keluar</a>
    </div>
  </nav>

  <div class="container">
    <?php if (session('success')): ?>
      <div class="alert alert-success"><?php echo htmlspecialchars(session('success'), ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <?php if (isset($errors) && $errors->any()): ?>
      <div class="alert alert-error">
        <?php foreach ($errors->all() as $err): ?>
          <div><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="card">
      <h2><?php echo $editPelanggan ? 'Edit Data Pelanggan' : 'Tambah Data Pelanggan'; ?></h2>
      <form method="POST" action="<?php echo $actionUrl; ?>">
        <?php echo csrf_field(); ?>
        <div class="form-grid">
          <div>
            <label for="nama">Nama Pelanggan</label>
            <input type="text" id="nama" name="nama" placeholder="Nama lengkap" value="<?php echo htmlspecialchars($valNama, ENT_QUOTES, 'UTF-8'); ?>" required>
          </div>
          <div>
            <label for="no_hp">No. HP / WhatsApp</label>
            <input type="text" id="no_hp" name="no_hp" placeholder="Contoh: 081234567890" value="<?php echo htmlspecialchars($valNoHp, ENT_QUOTES, 'UTF-8'); ?>" required>
          </div>
          <div class="full-width">
            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" placeholder="Alamat pelanggan (opsional)"><?php echo htmlspecialchars($valAlamat, ENT_QUOTES, 'UTF-8'); ?></textarea>
          </div>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn btn-primary"><?php echo $editPelanggan ? 'Simpan Perubahan' : 'Tambah Pelanggan'; ?></button>
          <?php if ($editPelanggan): ?>
            <a href="<?php echo url('/pelanggan'); ?>" class="btn btn-secondary">Batal</a>
          <?php endif; ?>
        </div>
      </form>
    </div>

    <div class="card">
      <div class="card-header">
        <h2>Daftar Pelanggan</h2>
        <form method="GET" action="<?php echo url('/pelanggan'); ?>" class="search-form">
          <input type="text" name="cari" placeholder="Cari nama atau no. HP..." value="<?php echo htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8'); ?>">
          <button type="submit" class="btn btn-primary btn-sm">Cari</button>
          <?php if ($keyword !== ''): ?>
            <a href="<?php echo url('/pelanggan'); ?>" class="btn btn-secondary btn-sm">Reset</a>
          <?php endif; ?>
        </form>
      </div>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>No</th>
              <th>Nama</th>
              <th>No. HP</th>
              <th>Alamat</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($pelanggan->isEmpty()): ?>
              <tr>
                <td colspan="5" class="empty">
                  <?php echo $keyword !== '' ? 'Data pelanggan tidak ditemukan.' : 'Belum ada data pelanggan. Silakan tambah lewat form di atas.'; ?>
                </td>
              </tr>
            <?php else: ?>
              <?php $no = 1; foreach ($pelanggan as $row): ?>
                <tr>
                  <td><?php echo $no++; ?></td>
                  <td><?php echo htmlspecialchars($row->nama, ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars($row->no_hp, ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo $row->alamat ? htmlspecialchars($row->alamat, ENT_QUOTES, 'UTF-8') : '-'; ?></td>
                  <td>
                    <div class="aksi">
                      <a href="<?php echo url('/pelanggan?edit=' . $row->id); ?>" class="btn-edit">Edit</a>
                      <form method="POST" action="<?php echo url('/pelanggan/hapus/' . $row->id); ?>" onsubmit="return confirm('Yakin hapus pelanggan ini?');">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn-delete">Hapus</button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>