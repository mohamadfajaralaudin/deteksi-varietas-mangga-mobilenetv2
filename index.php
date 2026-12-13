<?php
// ==============================================
// KONFIGURASI FOLDER
// ==============================================
$uploadDir    = __DIR__ . '/uploads/';
$annotatedDir = __DIR__ . '/uploads/annotated/';

if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
if (!is_dir($annotatedDir)) mkdir($annotatedDir, 0777, true);

// ==============================================
// INISIALISASI
// ==============================================
$multiResult       = null;
$errorMessage      = null;
$uploadedImagePath = null;

// ==============================================
// HANDLE UPLOAD
// ==============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {

    if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {

        $tmpName  = $_FILES['image']['tmp_name'];
        $fileName = basename($_FILES['image']['name']);
        $ext      = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($ext, ['jpg','jpeg','png'])) {
            $errorMessage = "Format file harus JPG / JPEG / PNG.";
        } else {

            $newName    = 'img_' . time() . '_' . rand(1000,9999) . '.' . $ext;
            $targetPath = $uploadDir . $newName;

            if (move_uploaded_file($tmpName, $targetPath)) {

                set_time_limit(120);
$python = 'C:/Users/HP/AppData/Local/Programs/Python/Python310/python.exe';
$script = __DIR__ . '/predict_multi.py';

$cmd    = escapeshellarg($python) . ' ' . escapeshellarg($script) . ' ' . escapeshellarg($targetPath);
$output = shell_exec($cmd);

                if ($output === null) {
                    $errorMessage = "Gagal menjalankan Python.";
                } else {

                    $lines   = explode("\n", trim($output));
                    $jsonStr = trim(end($lines));
                    $data    = json_decode($jsonStr, true);

                    if ($data === null || isset($data['error'])) {
                        $errorMessage = "Gagal membaca hasil dari Python.";
                    } else {
                        $uploadedImagePath = 'uploads/' . $newName;
                        $multiResult       = $data;
                    }
                }

            } else {
                $errorMessage = "Gagal upload file.";
            }
        }

    } else {
        $errorMessage = "Terjadi error saat upload.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Deteksi Multi Mangga</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

<style>
:root {
    --cream:    #faf8f3;
    --ivory:    #f2ede3;
    --sage:     #4a7c59;
    --sage-dk:  #2e5439;
    --sage-lt:  #a8c5b0;
    --gold:     #c9a84c;
    --gold-lt:  #e8d49a;
    --ink:      #1c2b1e;
    --muted:    #7a8c7d;
    --white:    #ffffff;
    --shadow:   rgba(28,43,30,0.10);
    --radius:   20px;
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body {
    background: var(--cream);
    color: var(--ink);
    font-family: 'DM Sans', sans-serif;
    font-weight: 300;
    min-height: 100vh;
    overflow-x: hidden;
}

/* ── Background texture ── */
body::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image:
        radial-gradient(ellipse 80% 60% at 15% 10%, rgba(74,124,89,0.07) 0%, transparent 60%),
        radial-gradient(ellipse 60% 50% at 85% 90%, rgba(201,168,76,0.06) 0%, transparent 55%);
    pointer-events: none;
    z-index: 0;
}

/* ── Layout ── */
.page-wrap {
    position: relative;
    z-index: 1;
    max-width: 980px;
    margin: 0 auto;
    padding: 60px 20px 80px;
}

/* ── Header ── */
.site-header {
    text-align: center;
    margin-bottom: 52px;
}

.header-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--ivory);
    border: 1px solid var(--gold-lt);
    color: var(--sage-dk);
    font-size: 11px;
    font-weight: 500;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    padding: 6px 18px;
    border-radius: 50px;
    margin-bottom: 20px;
}

.site-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2rem, 5vw, 3rem);
    font-weight: 700;
    color: var(--ink);
    line-height: 1.15;
    margin-bottom: 12px;
    letter-spacing: -0.02em;
}

.site-title span { color: var(--sage); }

.site-subtitle {
    color: var(--muted);
    font-size: 15px;
    font-weight: 400;
    letter-spacing: 0.01em;
}

/* ── Cards ── */
.glass-card {
    background: var(--white);
    border: 1px solid rgba(74,124,89,0.12);
    border-radius: var(--radius);
    box-shadow: 0 4px 24px var(--shadow);
    overflow: hidden;
    margin-bottom: 28px;
}

.card-inner { padding: 32px; }

.section-label {
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--sage);
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.section-label::after {
    content: '';
    flex: 1;
    height: 1px;
    background: linear-gradient(to right, var(--sage-lt), transparent);
}

/* ── Upload area ── */
.upload-area-modern {
    border-radius: 14px;
    text-align: center;
    background: var(--cream);
    cursor: pointer;
    transition: background 0.25s;
    position: relative;
    overflow: hidden;
}

.upload-area-modern:hover { background: #f4faf5; }
.upload-area-modern.dragover { background: #e8f4eb; }

/* two-column action row inside the upload area */
.upload-actions-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    border: 2px dashed var(--sage-lt);
    border-radius: 14px;
    overflow: hidden;
    transition: border-color 0.25s;
}

.upload-area-modern:hover .upload-actions-row,
.upload-area-modern.dragover .upload-actions-row {
    border-color: var(--sage);
}

.upload-action-btn {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 32px 20px;
    background: transparent;
    border: none;
    cursor: pointer;
    font-family: 'DM Sans', sans-serif;
    color: var(--ink);
    transition: background 0.2s;
    position: relative;
}

.upload-action-btn:first-child {
    border-right: 1px solid var(--sage-lt);
}

.upload-action-btn:hover { background: rgba(74,124,89,0.05); }

.upload-action-icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    transition: transform 0.2s;
}

.upload-action-btn:hover .upload-action-icon { transform: translateY(-3px); }

.upload-action-btn.file-btn .upload-action-icon {
    background: linear-gradient(135deg, var(--sage), var(--sage-dk));
    box-shadow: 0 4px 14px rgba(74,124,89,0.28);
}

.upload-action-btn.cam-btn .upload-action-icon {
    background: linear-gradient(135deg, var(--gold), #a8782a);
    box-shadow: 0 4px 14px rgba(201,168,76,0.28);
}

.upload-action-label {
    font-family: 'Playfair Display', serif;
    font-size: 14px;
    font-weight: 600;
    color: var(--ink);
}

.upload-action-sub {
    font-size: 11.5px;
    color: var(--muted);
    letter-spacing: 0.03em;
}

/* Preview state */
.upload-preview-wrap {
    display: none;
    position: relative;
}

.upload-preview-wrap img {
    width: 100%;
    max-height: 240px;
    object-fit: cover;
    border-radius: 14px;
    display: block;
}

.upload-preview-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 4px 0;
}

.upload-preview-name {
    font-size: 13px;
    color: var(--muted);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 200px;
}

.btn-reset-preview {
    font-size: 12px;
    color: var(--sage);
    background: none;
    border: 1px solid var(--sage-lt);
    border-radius: 6px;
    padding: 4px 12px;
    cursor: pointer;
    font-family: 'DM Sans', sans-serif;
    transition: background 0.2s, color 0.2s;
    flex-shrink: 0;
}
.btn-reset-preview:hover { background: var(--sage); color: var(--white); }

.preview-img {
    max-height: 220px;
    margin-top: 18px;
    border-radius: 10px;
    box-shadow: 0 4px 14px var(--shadow);
    object-fit: contain;
}

/* ── Analyze button ── */
.btn-primary-custom {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    width: 100%;
    margin-top: 14px;
    padding: 16px 28px;
    background: linear-gradient(135deg, var(--sage) 0%, var(--sage-dk) 100%);
    color: var(--white);
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    font-weight: 500;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    transition: opacity 0.2s, transform 0.2s, box-shadow 0.2s;
    box-shadow: 0 4px 16px rgba(74,124,89,0.28);
    text-decoration: none;
}

.btn-primary-custom:hover {
    opacity: 0.93;
    transform: translateY(-1px);
    box-shadow: 0 8px 22px rgba(74,124,89,0.32);
    color: var(--white);
}

.btn-outline-custom {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 9px 20px;
    border: 1.5px solid currentColor;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 500;
    letter-spacing: 0.04em;
    cursor: pointer;
    transition: background 0.2s, color 0.2s;
    background: transparent;
    text-decoration: none;
}

.btn-outline-ink  { color: var(--ink);  }
.btn-outline-sage { color: var(--sage); }

.btn-outline-ink:hover  { background: var(--ink);  color: var(--white); }
.btn-outline-sage:hover { background: var(--sage); color: var(--white); }

/* ── Alert ── */
.alert-custom {
    background: #fff5f5;
    border: 1px solid #f5c6c6;
    color: #7b2c2c;
    border-radius: 12px;
    padding: 14px 20px;
    font-size: 14px;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 10px;
}

/* ── Loading ── */
.loading-wrap {
    text-align: center;
    padding: 20px 0 4px;
    display: none;
}

.loading-wrap .spinner-border {
    color: var(--sage);
    width: 28px;
    height: 28px;
    border-width: 3px;
}

.loading-wrap p {
    margin-top: 10px;
    font-size: 13px;
    color: var(--muted);
    letter-spacing: 0.04em;
}

/* ── Results ── */
.result-card { animation: fadeUp 0.6s ease both; }

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0);    }
}

.result-header {
    background: linear-gradient(135deg, var(--sage-dk), var(--sage));
    padding: 28px 32px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
}

.result-header-title {
    font-family: 'Playfair Display', serif;
    font-size: 20px;
    font-weight: 700;
    color: var(--white);
}

.result-header-subtitle {
    font-size: 12px;
    color: rgba(255,255,255,0.7);
    margin-top: 2px;
    letter-spacing: 0.05em;
}

.count-badge {
    background: rgba(255,255,255,0.18);
    border: 1px solid rgba(255,255,255,0.3);
    color: var(--white);
    font-family: 'Times New Roman', Times, serif;
    font-size: 28px;
    font-weight: 700;
    width: 60px;
    height: 60px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(4px);
}

.export-row {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    padding: 20px 32px;
    border-bottom: 1px solid var(--ivory);
    background: var(--cream);
}

/* ── Annotated image ── */
.img-panel {
    padding: 28px 32px;
}

.img-panel-label {
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: var(--muted);
    margin-bottom: 12px;
}

.annotated-img {
    width: 100%;
    border-radius: 12px;
    box-shadow: 0 6px 22px var(--shadow);
    cursor: zoom-in;
    display: block;
    transition: transform 0.2s;
}

.annotated-img:hover { transform: scale(1.008); }

.original-img {
    width: 100%;
    border-radius: 12px;
    box-shadow: 0 4px 14px var(--shadow);
    display: block;
}

/* ── Detection table ── */
.detect-table {
    width: 100%;
    border-collapse: collapse;
}

.detect-table thead tr {
    background: var(--ivory);
}

.detect-table th {
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--muted);
    padding: 12px 16px;
    text-align: left;
    border-bottom: 1px solid var(--ivory);
}

.detect-table tbody tr {
    border-bottom: 1px solid var(--ivory);
    transition: background 0.15s;
}

.detect-table tbody tr:last-child { border-bottom: none; }
.detect-table tbody tr:hover { background: #f8fdf9; }

.detect-table td {
    padding: 13px 16px;
    font-size: 14px;
    vertical-align: middle;
    color: var(--ink);
}

.detect-table td:first-child {
    width: 44px;
    font-weight: 500;
    color: var(--muted);
    font-size: 12px;
}

.class-chip {
    display: inline-block;
    background: var(--ivory);
    border: 1px solid var(--gold-lt);
    color: var(--sage-dk);
    border-radius: 6px;
    padding: 3px 10px;
    font-size: 13px;
    font-weight: 500;
}

/* Progress bar */
.prog-wrap {
    display: flex;
    align-items: center;
    gap: 10px;
}

.prog-track {
    flex: 1;
    height: 6px;
    background: var(--ivory);
    border-radius: 99px;
    overflow: hidden;
}

.prog-fill {
    height: 100%;
    background: linear-gradient(to right, var(--sage-lt), var(--sage));
    border-radius: 99px;
    transition: width 0.8s ease;
}

.prog-value {
    font-size: 12px;
    font-weight: 500;
    color: var(--sage-dk);
    min-width: 42px;
    text-align: right;
}

/* ── Camera modal ── */
.camera-modal {
    position: fixed;
    inset: 0;
    background: rgba(10,15,11,0.92);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 9998;
    backdrop-filter: blur(8px);
}

.camera-modal.active { display: flex; }

.camera-box {
    background: var(--ink);
    border-radius: 20px;
    padding: 24px;
    width: min(480px, 95vw);
    box-shadow: 0 24px 64px rgba(0,0,0,0.7);
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.camera-title {
    font-family: 'Playfair Display', serif;
    color: var(--white);
    font-size: 18px;
    font-weight: 600;
    text-align: center;
}

#cameraVideo {
    width: 100%;
    border-radius: 12px;
    background: #000;
    aspect-ratio: 4/3;
    object-fit: cover;
}

#cameraCanvas { display: none; }

.camera-actions {
    display: flex;
    gap: 10px;
}

.btn-capture {
    flex: 1;
    padding: 12px;
    background: linear-gradient(135deg, var(--sage), var(--sage-dk));
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 500;
    cursor: pointer;
    transition: opacity 0.2s, transform 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.btn-capture:hover { opacity: 0.9; transform: translateY(-1px); }

.btn-close-cam {
    padding: 12px 20px;
    background: rgba(255,255,255,0.1);
    color: white;
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 10px;
    font-size: 14px;
    cursor: pointer;
    transition: background 0.2s;
}

.btn-close-cam:hover { background: rgba(255,255,255,0.2); }

.camera-preview-wrap {
    display: none;
    flex-direction: column;
    gap: 12px;
}

#capturedPreview {
    width: 100%;
    border-radius: 12px;
    object-fit: cover;
}

.camera-preview-actions {
    display: flex;
    gap: 10px;
}

.btn-use-photo {
    flex: 1;
    padding: 12px;
    background: linear-gradient(135deg, var(--gold), #a8782a);
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: opacity 0.2s;
}

.btn-use-photo:hover { opacity: 0.9; }

.btn-retake {
    padding: 12px 20px;
    background: rgba(255,255,255,0.1);
    color: white;
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 10px;
    font-size: 14px;
    cursor: pointer;
    transition: background 0.2s;
}

.btn-retake:hover { background: rgba(255,255,255,0.2); }

/* ── Zoom overlay ── */
.zoom-overlay {
    position: fixed;
    inset: 0;
    background: rgba(10,15,11,0.88);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 9999;
    backdrop-filter: blur(6px);
}

.zoom-overlay img {
    max-width: 90%;
    max-height: 90%;
    border-radius: 12px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.6);
}

/* ── Divider ── */
.v-divider {
    border: none;
    border-top: 1px solid var(--ivory);
    margin: 0;
}

/* ── Print ── */
@media print {
    body { background: #fff; }
    body::before { display: none; }
    .no-print { display: none !important; }
    .glass-card { box-shadow: none; border: 1px solid #ddd; }
}
</style>
</head>

<body>

<div class="page-wrap">

    <!-- ── Header ── -->
    <header class="site-header">
        <div class="header-badge">🥭 MobileNetV2 Detection System</div>
        <h1 class="site-title">Deteksi <span>Multi Mangga</span></h1>
        <p class="site-subtitle">Unggah gambar untuk mendeteksi dan mengklasifikasi mangga secara otomatis</p>
    </header>

    <!-- ── Error ── -->
    <?php if (!empty($errorMessage)): ?>
    <div class="alert-custom">
        <span>⚠️</span>
        <span><?= htmlspecialchars($errorMessage) ?></span>
    </div>
    <?php endif; ?>

    <!-- ── Upload card ── -->
    <div class="glass-card no-print">
        <div class="card-inner">
            <div class="section-label">Unggah Gambar</div>

            <form method="POST" enctype="multipart/form-data">

                <div class="upload-area-modern" id="dropZone">
                    <input type="file" name="image" id="fileInput" hidden required accept="image/jpg,image/jpeg,image/png">
                    <input type="file" id="cameraInput" hidden accept="image/*" capture="environment">

                    <!-- Default: two-column action buttons -->
                    <div id="uploadDefault">
                        <div class="upload-actions-row">
                            <button type="button" class="upload-action-btn file-btn" id="openGalleryBtn">
                                <div class="upload-action-icon">🥭</div>
                                <div class="upload-action-label">Pilih Gambar</div>
                            </button>
                            <button type="button" class="upload-action-btn cam-btn" id="openCameraBtn">
                                <div class="upload-action-icon">📷</div>
                                <div class="upload-action-label">Buka Kamera</div>
                            </button>
                        </div>
                    </div>

                    <!-- Preview state -->
                    <div id="uploadPreview" class="upload-preview-wrap">
                        <img id="preview" alt="Preview">
                        <div class="upload-preview-footer">
                            <span class="upload-preview-name" id="previewFileName"></span>
                            <button type="button" class="btn-reset-preview" id="btnReset">Ganti Gambar</button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-primary-custom">
                    DETEKSI
                    <span>🔍</span>
                </button>

                <div class="loading-wrap" id="loading">
                    <div class="spinner-border"></div>
                    <p>Sedang memproses gambar…</p>
                </div>

            </form>
        </div>
    </div>

    <!-- ── Result card ── -->
    <?php if (!empty($uploadedImagePath) && !empty($multiResult)): ?>

    <div class="glass-card result-card">

        <!-- Header strip -->
        <div class="result-header">
            <div>
                <div class="result-header-title">Hasil Deteksi</div>
                <div class="result-header-subtitle">Model berhasil menganalisis gambar</div>
            </div>
            <div style="display:flex;align-items:center;gap:14px;">
                <div>
                    <div style="font-size:10px;color:rgba(255,255,255,0.6);letter-spacing:0.1em;text-transform:uppercase;margin-bottom:4px;">Total Objek</div>
                    <div class="count-badge"><?= $multiResult['count'] ?></div>
                </div>
            </div>
        </div>

        <!-- Warning keterbatasan sistem -->
        <div style="
            margin: 18px 0;
            padding: 14px 16px;
            border-left: 5px solid #f0ad4e;
            background: rgba(240, 173, 78, 0.12);
            border-radius: 10px;
            color: #4a3b12;
            font-size: 14px;
            line-height: 1.6;
        ">
            <strong>Catatan:</strong>
            Sistem menggunakan segmentasi kontur berbasis OpenCV. 
            Hasil deteksi dapat kurang optimal apabila objek saling bertumpuk,
            saling bersentuhan, pencahayaan tidak merata, atau latar belakang terlalu kompleks.
        </div>

        <!-- Images -->
        <div class="img-panel">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="img-panel-label">Gambar Asli</div>
                    <img src="<?= htmlspecialchars($uploadedImagePath) ?>"
                         class="original-img"
                         alt="Original">
                </div>
                <div class="col-md-6">
                    <div class="img-panel-label">Gambar Anotasi — klik untuk perbesar</div>
                    <img src="<?= htmlspecialchars($multiResult['annotated_image']) ?>"
                         class="annotated-img"
                         onclick="zoomImage(this.src)"
                         alt="Annotated">
                </div>
            </div>
        </div>

        <hr class="v-divider">

        <!-- Detection table -->
        <div class="img-panel">
            <div class="section-label">Daftar Deteksi</div>
            <table class="detect-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Jenis/Kelas</th>
                        <th>Confidence</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($multiResult['detections'] as $i => $d): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><span class="class-chip"><?= htmlspecialchars($d['class']) ?></span></td>
                        <td>
                            <div class="prog-wrap">
                                <div class="prog-track">
                                    <div class="prog-fill" style="width:<?= $d['confidence'] * 100 ?>%"></div>
                                </div>
                                <div class="prog-value"><?= round($d['confidence'] * 100, 1) ?>%</div>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </div>

    <?php endif; ?>

</div>

<!-- ── Camera modal ── -->
<div id="cameraModal" class="camera-modal">
    <div class="camera-box">
        <div class="camera-title">📷 Ambil Foto</div>

        <!-- Live viewfinder -->
        <div id="viewfinderWrap">
            <video id="cameraVideo" autoplay playsinline muted></video>
            <div class="camera-actions">
                <button type="button" class="btn-capture" id="captureBtn">
                    <span>📸</span> Ambil Foto
                </button>
                <button type="button" class="btn-close-cam" id="closeCameraBtn">Batal</button>
            </div>
        </div>

        <!-- Captured preview -->
        <div class="camera-preview-wrap" id="previewWrap">
            <img id="capturedPreview" alt="Hasil Foto">
            <div class="camera-preview-actions">
                <button type="button" class="btn-use-photo" id="usePhotoBtn">
                    ✅ Gunakan Foto Ini
                </button>
                <button type="button" class="btn-retake" id="retakeBtn">🔄 Ulangi</button>
            </div>
        </div>

        <canvas id="cameraCanvas"></canvas>
    </div>
</div>

<!-- ── Zoom overlay ── -->
<div id="zoomOverlay" class="zoom-overlay" onclick="this.style.display='none'">
    <img id="zoomImg" alt="Zoom">
</div>

<script>
/* ── Drop Zone & Preview ── */
const dropZone        = document.getElementById('dropZone');
const fileInput       = document.getElementById('fileInput');
const cameraInput     = document.getElementById('cameraInput');
const uploadDefault   = document.getElementById('uploadDefault');
const uploadPreview  = document.getElementById('uploadPreview');
const preview        = document.getElementById('preview');
const previewFileName = document.getElementById('previewFileName');

function showPreview(file) {
    if (!file) return;
    preview.src = URL.createObjectURL(file);
    previewFileName.textContent = file.name;
    uploadDefault.style.display = 'none';
    uploadPreview.style.display = 'block';
}

function resetPreview() {
    uploadDefault.style.display = 'block';
    uploadPreview.style.display = 'none';
    fileInput.value = '';
}

document.getElementById('openGalleryBtn').addEventListener('click', e => {
    e.stopPropagation();
    fileInput.click();
});

document.getElementById('btnReset').addEventListener('click', e => {
    e.stopPropagation();
    resetPreview();
    fileInput.click();
});

fileInput.addEventListener('change', e => showPreview(e.target.files[0]));

dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.classList.add('dragover'); });
dropZone.addEventListener('dragleave', () => dropZone.classList.remove('dragover'));
dropZone.addEventListener('drop', e => {
    e.preventDefault();
    dropZone.classList.remove('dragover');
    const file = e.dataTransfer.files[0];
    if (file) { fileInput.files = e.dataTransfer.files; showPreview(file); }
});

/* ─────────────────────────────
   CAMERA UNIVERSAL
   HP + LAPTOP
───────────────────────────── */

const openCameraBtn = document.getElementById('openCameraBtn');

const cameraModal   = document.getElementById('cameraModal');
const cameraVideo   = document.getElementById('cameraVideo');
const cameraCanvas  = document.getElementById('cameraCanvas');

const captureBtn    = document.getElementById('captureBtn');
const closeCameraBtn= document.getElementById('closeCameraBtn');

const previewWrap   = document.getElementById('previewWrap');
const viewfinderWrap= document.getElementById('viewfinderWrap');

const capturedPreview = document.getElementById('capturedPreview');

const usePhotoBtn   = document.getElementById('usePhotoBtn');
const retakeBtn     = document.getElementById('retakeBtn');

let stream = null;
let capturedBlob = null;


/* ===== buka kamera ===== */
openCameraBtn.addEventListener('click', async () => {

    // MOBILE → langsung pakai kamera native
    if (/Android|iPhone|iPad|iPod/i.test(navigator.userAgent)) {
        cameraInput.click();
        return;
    }

    // DESKTOP/LAPTOP → webcam
    try {

        stream = await navigator.mediaDevices.getUserMedia({
            video: true,
            audio: false
        });

        cameraVideo.srcObject = stream;

        cameraModal.classList.add('active');

        viewfinderWrap.style.display = 'block';
        previewWrap.style.display = 'none';

    } catch (err) {
        alert("Webcam tidak dapat diakses.");
        console.error(err);
    }
});


/* ===== capture ===== */
captureBtn.addEventListener('click', () => {

    const ctx = cameraCanvas.getContext('2d');

    cameraCanvas.width  = cameraVideo.videoWidth;
    cameraCanvas.height = cameraVideo.videoHeight;

    ctx.drawImage(
        cameraVideo,
        0,
        0,
        cameraCanvas.width,
        cameraCanvas.height
    );

    cameraCanvas.toBlob(blob => {

        capturedBlob = blob;

        const imgURL = URL.createObjectURL(blob);

        capturedPreview.src = imgURL;

        viewfinderWrap.style.display = 'none';
        previewWrap.style.display = 'flex';

    }, 'image/jpeg', 0.95);
});


/* ===== gunakan foto ===== */
usePhotoBtn.addEventListener('click', () => {

    const file = new File(
        [capturedBlob],
        "webcam_capture.jpg",
        { type: "image/jpeg" }
    );

    const dt = new DataTransfer();
    dt.items.add(file);

    fileInput.files = dt.files;

    showPreview(file);

    closeCamera();
});


/* ===== ulangi ===== */
retakeBtn.addEventListener('click', () => {

    previewWrap.style.display = 'none';
    viewfinderWrap.style.display = 'block';

});


/* ===== tutup kamera ===== */
function closeCamera() {

    cameraModal.classList.remove('active');

    if (stream) {
        stream.getTracks().forEach(track => track.stop());
        stream = null;
    }
}

closeCameraBtn.addEventListener('click', closeCamera);


/* ===== fallback mobile ===== */
cameraInput.addEventListener('change', e => {

    const file = e.target.files[0];

    if (file) {

        fileInput.files = e.target.files;

        showPreview(file);
    }
});

/* ── Loading ── */
document.querySelector('form').onsubmit = () => {
    document.getElementById('loading').style.display = 'block';
};

/* ── Zoom ── */
function zoomImage(src) {
    document.getElementById('zoomImg').src = src;
    document.getElementById('zoomOverlay').style.display = 'flex';
}
</script>

</body>
</html>