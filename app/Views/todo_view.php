<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow — Catatan & To-Do List</title>
    
    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 50%, #f8fafc 100%);
            min-height: 100vh;
            color: #1e293b;
        }
        .header-banner {
            background: linear-gradient(135deg, #4f46e5 0%, #2563eb 100%);
            color: white;
            border-radius: 20px;
            padding: 2.2rem;
            box-shadow: 0 12px 24px rgba(37, 99, 235, 0.22);
        }
        .main-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        .form-control-modern {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 0.75rem 1rem;
            transition: all 0.2s;
        }
        .form-control-modern:focus {
            background-color: #ffffff;
            border-color: #4f46e5;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }
        .task-item {
            transition: all 0.2s ease;
            border-left: 5px solid transparent;
            border-bottom: 1px solid #f1f5f9;
        }
        .task-item:hover {
            background-color: #f8fafc;
        }
        .task-pending {
            border-left-color: #f59e0b;
        }
        .task-done {
            border-left-color: #10b981;
            background-color: #fcfdfd;
        }
        .btn-modern {
            border-radius: 12px;
            font-weight: 600;
            padding: 0.55rem 1.2rem;
            transition: transform 0.15s ease;
        }
        .btn-modern:active {
            transform: scale(0.97);
        }
    </style>
</head>
<body>

<div class="container py-5" style="max-width: 760px;">
    
    <!-- Header Banner -->
    <div class="header-banner mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold mb-1"><i class="bi bi-check2-circle me-2"></i>TaskFlow Harian</h3>
            <p class="mb-0 opacity-75 small">Atur prioritas dan selesaikan target harian Anda</p>
        </div>
        <div class="text-end">
            <?php 
                $tasks = $tasks ?? [];
                $selesai = count(array_filter($tasks, fn($t) => $t['status'] == 'selesai'));
                $total = count($tasks);
            ?>
            <div class="bg-white bg-opacity-25 px-3 py-2 rounded-4 text-center">
                <span class="fw-bold fs-5 d-block lh-1"><?= $selesai; ?> / <?= $total; ?></span>
                <small style="font-size: 0.7rem;" class="text-uppercase tracking-wider">Selesai</small>
            </div>
        </div>
    </div>

    <!-- Notifikasi Sukses -->
    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="alert alert-success border-0 shadow-sm rounded-4 alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle-fill fs-5 me-2"></i>
            <?php $pesan = session()->getFlashdata('pesan'); ?>
            <div><?= esc(is_string($pesan) ? $pesan : ''); ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Form Tambah Tugas -->
    <div class="card main-card mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold text-uppercase text-primary mb-3" style="font-size: 0.78rem; letter-spacing: 0.8px;">
                <i class="bi bi-plus-lg me-1"></i> Tambah Tugas Baru
            </h6>
            <form action="<?= base_url('todo/store'); ?>" method="post">
                <?= csrf_field(); ?>
                <div class="mb-3">
                    <input type="text" name="judul" class="form-control form-control-modern fw-medium" placeholder="Tulis judul tugas Anda..." required>
                </div>
                <div class="mb-3">
                    <textarea name="deskripsi" class="form-control form-control-modern" rows="2" placeholder="Catatan tambahan atau detail langkah (opsional)..."></textarea>
                </div>
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary btn-modern shadow-sm">
                        <i class="bi bi-plus-circle me-1"></i> Simpan Tugas
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Daftar Tugas -->
    <div class="card main-card overflow-hidden">
        <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="fw-bold text-dark"><i class="bi bi-journal-text me-2 text-primary"></i>Daftar Tugas</span>
            
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-light text-secondary border rounded-pill px-3 py-2">
                    <i class="bi bi-calendar3 me-1"></i> <?= date('d M Y'); ?>
                </span>

                <!-- Tombol Hapus Semua (muncul jika ada tugas) -->
                <?php if (!empty($tasks)) : ?>
                    <a href="<?= base_url('todo/delete-all'); ?>" class="btn btn-sm btn-danger rounded-pill px-3 fw-semibold" onclick="return confirm('Yakin ingin menghapus SEMUA tugas? Tindakan ini tidak bisa dibatalkan.')">
                        <i class="bi bi-trash3-fill me-1"></i> Hapus Semua
                    </a>
                <?php endif; ?>
            </div>
        </div>
        
        <ul class="list-group list-group-flush">
            <?php if (empty($tasks)) : ?>
                <li class="list-group-item text-center py-5 border-0">
                    <div class="bg-light rounded-circle d-inline-flex p-4 mb-3">
                        <i class="bi bi-clipboard2-check text-primary" style="font-size: 2.5rem;"></i>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">Belum ada tugas hari ini</h6>
                    <p class="text-muted small mb-0">Gunakan formulir di atas untuk mulai mencatat rencana Anda.</p>
                </li>
            <?php else : ?>
                <?php foreach ($tasks as $t) : ?>
                    <?php $isDone = ($t['status'] == 'selesai'); ?>
                    <li class="list-group-item task-item <?= $isDone ? 'task-done' : 'task-pending'; ?> p-4">
                        <div class="d-flex justify-content-between align-items-start gap-3">
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                                    <?php $judul = $t['judul'] ?? null; ?>
                                    <h5 class="mb-0 fw-bold <?= $isDone ? 'text-decoration-line-through text-muted' : 'text-dark'; ?>">
                                        <?= esc(is_string($judul) ? $judul : ''); ?>
                                    </h5>
                                    <?php if ($isDone) : ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1" style="font-size: 0.72rem;">
                                            <i class="bi bi-check-circle-fill me-1"></i>Selesai
                                        </span>
                                    <?php else : ?>
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2 py-1" style="font-size: 0.72rem;">
                                            <i class="bi bi-clock-history me-1"></i>Berjalan
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <?php if (!empty($t['deskripsi']) && is_string($t['deskripsi'])) : ?>
                                    <p class="mb-2 small <?= $isDone ? 'text-muted' : 'text-secondary'; ?>">
                                        <?= esc($t['deskripsi']); ?>
                                    </p>
                                <?php endif; ?>

                                <?php if (!empty($t['created_at'])) : ?>
                                    <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">
                                        <i class="bi bi-clock me-1"></i><?= date('d M Y • H:i', strtotime($t['created_at'])); ?>
                                    </small>
                                <?php endif; ?>
                            </div>

                            <div class="d-flex gap-2 flex-shrink-0">
                                <?php if (!$isDone) : ?>
                                    <a href="<?= base_url('todo/done/' . $t['id']); ?>" class="btn btn-sm btn-success btn-modern px-3" title="Tandai Selesai">
                                        <i class="bi bi-check-lg me-1"></i>Selesai
                                    </a>
                                <?php endif; ?>
                                <a href="<?= base_url('todo/delete/' . $t['id']); ?>" class="btn btn-sm btn-outline-danger btn-modern px-2" onclick="return confirm('Yakin ingin menghapus tugas ini?')" title="Hapus Tugas">
                                    <i class="bi bi-trash3"></i>
                                </a>
                            </div>
                        </div>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>
</div>

</body>
</html>
