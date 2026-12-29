<?php
  $actionUrl   = $editPaket ? url('/paket/update/' . $editPaket->id) : url('/paket/simpan');
  $valNama     = old('nama_paket', $editPaket->nama_paket ?? '');
  $valHarga    = old('harga', $editPaket->harga ?? '');
  $valSatuan   = old('satuan', $editPaket->satuan ?? 'kg');
  $valEstimasi = old('estimasi', $editPaket->estimasi ?? '');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Paket Layanan - Laundry Koin</title>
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
    h2 { margin: 0 0 16px; font-size: 19px; color: #13294b; }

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
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 14px;
    }
    label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #334155; }
    input, select {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #a9bfd6;
      border-radius: 8px;
      font-size: 14px;
    }
    .form-actions {
      margin-top: 16px;
      display: flex;
      gap: 10px;
      align-items: center;
    }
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
      <a href="<?php echo url('/paket'); ?>" class="active">Paket Layanan</a>
      <a href="<?php echo url('/pelanggan'); ?>">Data Pelanggan</a>
      <a href="<?php echo url('/orders'); ?>">Transaksi</a>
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
      <h2><?php echo $editPaket ? 'Edit Paket Layanan' : 'Tambah Paket Layanan'; ?></h2>
      <form method="POST" action="<?php echo $actionUrl; ?>">
        <?php echo csrf_field(); ?>
        <div class="form-grid">
          <div>
            <label for="nama_paket">Nama Paket</label>
            <input type="text" id="nama_paket" name="nama_paket" placeholder="Contoh: Cuci Kering" value="<?php echo htmlspecialchars($valNama, ENT_QUOTES, 'UTF-8'); ?>" required>
          </div>
          <div>
            <label for="harga">Harga (Rp)</label>
            <input type="number" id="harga" name="harga" min="0" placeholder="Contoh: 7000" value="<?php echo htmlspecialchars((string) $valHarga, ENT_QUOTES, 'UTF-8'); ?>" required>
          </div>
          <div>
            <label for="satuan">Satuan</label>
            <select id="satuan" name="satuan" required>
              <option value="kg" <?php echo $valSatuan === 'kg' ? 'selected' : ''; ?>>Per Kg</option>
              <option value="koin" <?php echo $valSatuan === 'koin' ? 'selected' : ''; ?>>Per Koin</option>
              <option value="pcs" <?php echo $valSatuan === 'pcs' ? 'selected' : ''; ?>>Per Pcs</option>
            </select>
          </div>
          <div>
            <label for="estimasi">Estimasi Selesai</label>
            <input type="text" id="estimasi" name="estimasi" placeholder="Contoh: 1-2 Hari" value="<?php echo htmlspecialchars($valEstimasi, ENT_QUOTES, 'UTF-8'); ?>">
          </div>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn btn-primary"><?php echo $editPaket ? 'Simpan Perubahan' : 'Tambah Paket'; ?></button>
          <?php if ($editPaket): ?>
            <a href="<?php echo url('/paket'); ?>" class="btn btn-secondary">Batal</a>
          <?php endif; ?>
        </div>
      </form>
    </div>

    <div class="card">
      <h2>Daftar Paket Layanan</h2>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Paket</th>
              <th>Harga</th>
              <th>Estimasi</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($paket->isEmpty()): ?>
              <tr>
                <td colspan="5" class="empty">Belum ada paket layanan. Silakan tambah lewat form di atas.</td>
              </tr>
            <?php else: ?>
              <?php $no = 1; foreach ($paket as $row): ?>
                <tr>
                  <td><?php echo $no++; ?></td>
                  <td><?php echo htmlspecialchars($row->nama_paket, ENT_QUOTES, 'UTF-8'); ?></td>
                  <td>Rp <?php echo number_format((int) $row->harga, 0, ',', '.'); ?> / <?php echo htmlspecialchars($row->satuan, ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo $row->estimasi ? htmlspecialchars($row->estimasi, ENT_QUOTES, 'UTF-8') : '-'; ?></td>
                  <td>
                    <div class="aksi">
                      <a href="<?php echo url('/paket?edit=' . $row->id); ?>" class="btn-edit">Edit</a>
                      <form method="POST" action="<?php echo url('/paket/hapus/' . $row->id); ?>" onsubmit="return confirm('Yakin hapus paket ini?');">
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