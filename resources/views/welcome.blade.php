<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AWS S3 File Uploader</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 48px 40px;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.4);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 32px;
        }

        .logo-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #f90, #ff6600);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .logo-text h1 {
            font-size: 20px;
            font-weight: 700;
            color: #fff;
        }

        .logo-text p {
            font-size: 13px;
            color: rgba(255,255,255,0.5);
        }

        h2 {
            font-size: 26px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 8px;
        }

        .subtitle {
            color: rgba(255, 255, 255, 0.5);
            font-size: 14px;
            margin-bottom: 32px;
        }

        .drop-zone {
            border: 2px dashed rgba(255, 153, 0, 0.4);
            border-radius: 16px;
            padding: 40px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            margin-bottom: 24px;
            background: rgba(255, 153, 0, 0.03);
        }

        .drop-zone:hover, .drop-zone.dragover {
            border-color: #ff9900;
            background: rgba(255, 153, 0, 0.08);
            transform: scale(1.01);
        }

        .drop-zone input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }

        .drop-icon {
            font-size: 48px;
            margin-bottom: 12px;
        }

        .drop-zone h3 {
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .drop-zone p {
            color: rgba(255,255,255,0.4);
            font-size: 13px;
        }

        .file-info {
            background: rgba(255, 153, 0, 0.1);
            border: 1px solid rgba(255, 153, 0, 0.3);
            border-radius: 12px;
            padding: 12px 16px;
            margin-bottom: 20px;
            display: none;
            align-items: center;
            gap: 12px;
        }

        .file-info.show {
            display: flex;
        }

        .file-info-icon {
            font-size: 24px;
        }

        .file-info-details {
            flex: 1;
        }

        .file-info-name {
            color: #fff;
            font-size: 14px;
            font-weight: 500;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 280px;
        }

        .file-info-size {
            color: rgba(255,255,255,0.4);
            font-size: 12px;
        }

        .btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-primary {
            background: linear-gradient(135deg, #ff9900, #ff6600);
            color: #fff;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 153, 0, 0.4);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-primary:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        .progress-wrap {
            margin-bottom: 16px;
            display: none;
        }

        .progress-wrap.show {
            display: block;
        }

        .progress-label {
            display: flex;
            justify-content: space-between;
            color: rgba(255,255,255,0.6);
            font-size: 13px;
            margin-bottom: 8px;
        }

        .progress-bar-bg {
            background: rgba(255,255,255,0.08);
            border-radius: 999px;
            height: 8px;
            overflow: hidden;
        }

        .progress-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, #ff9900, #ff6600);
            border-radius: 999px;
            width: 0%;
            transition: width 0.3s ease;
            animation: shimmer 1.5s infinite;
        }

        @keyframes shimmer {
            0% { filter: brightness(1); }
            50% { filter: brightness(1.3); }
            100% { filter: brightness(1); }
        }

        .alert {
            padding: 14px 16px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-size: 14px;
            display: none;
        }

        .alert.show {
            display: block;
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.15);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #4ade80;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #f87171;
        }

        .alert-title {
            font-weight: 700;
            margin-bottom: 4px;
        }

        .result-url {
            margin-top: 8px;
            word-break: break-all;
        }

        .result-url a {
            color: #60a5fa;
            text-decoration: none;
            font-size: 12px;
        }

        .result-url a:hover {
            text-decoration: underline;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: rgba(255, 153, 0, 0.15);
            border: 1px solid rgba(255, 153, 0, 0.3);
            color: #ff9900;
            font-size: 11px;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 999px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="card">
    <div class="logo">
        <div class="logo-icon">☁️</div>
        <div class="logo-text">
            <h1>AWS S3 Uploader</h1>
            <p>Laravel × Amazon S3</p>
        </div>
    </div>

    <div class="badge">🟠 Bucket: {{ env('AWS_BUCKET') }}</div>

    <h2>Upload File</h2>
    <p class="subtitle">Apni file chunein aur seedha AWS S3 mein upload karein</p>

    {{-- Success Alert --}}
    <div class="alert alert-success" id="alertSuccess">
        <div class="alert-title">✅ Upload Successful!</div>
        <div id="successMsg"></div>
        <div class="result-url" id="resultUrl"></div>
    </div>

    {{-- Error Alert --}}
    <div class="alert alert-error" id="alertError">
        <div class="alert-title">❌ Upload Failed</div>
        <div id="errorMsg"></div>
    </div>

    {{-- Progress Bar --}}
    <div class="progress-wrap" id="progressWrap">
        <div class="progress-label">
            <span>Uploading...</span>
            <span id="progressPct">0%</span>
        </div>
        <div class="progress-bar-bg">
            <div class="progress-bar-fill" id="progressFill"></div>
        </div>
    </div>

    {{-- Form --}}
    <form id="uploadForm">
        @csrf

        <div class="drop-zone" id="dropZone">
            <input type="file" name="file" id="fileInput">
            <div class="drop-icon">📁</div>
            <h3>Yahan file drop karein</h3>
            <p>ya click karein file chunne ke liye (max 10MB)</p>
        </div>

        <div class="file-info" id="fileInfo">
            <div class="file-info-icon">📄</div>
            <div class="file-info-details">
                <div class="file-info-name" id="fileName">—</div>
                <div class="file-info-size" id="fileSize">—</div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary" id="submitBtn">
            ☁️ Upload to S3
        </button>
    </form>
</div>

<script>
    const fileInput = document.getElementById('fileInput');
    const fileInfo  = document.getElementById('fileInfo');
    const fileName  = document.getElementById('fileName');
    const fileSize  = document.getElementById('fileSize');
    const dropZone  = document.getElementById('dropZone');
    const submitBtn = document.getElementById('submitBtn');
    const progressWrap = document.getElementById('progressWrap');
    const progressFill = document.getElementById('progressFill');
    const progressPct  = document.getElementById('progressPct');
    const alertSuccess = document.getElementById('alertSuccess');
    const alertError   = document.getElementById('alertError');

    // File selected
    fileInput.addEventListener('change', () => {
        const file = fileInput.files[0];
        if (file) {
            fileName.textContent = file.name;
            fileSize.textContent = formatBytes(file.size);
            fileInfo.classList.add('show');
        }
    });

    // Drag & Drop
    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('dragover');
    });
    dropZone.addEventListener('dragleave', () => dropZone.classList.remove('dragover'));
    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('dragover');
        const file = e.dataTransfer.files[0];
        if (file) {
            const dt = new DataTransfer();
            dt.items.add(file);
            fileInput.files = dt.files;
            fileName.textContent = file.name;
            fileSize.textContent = formatBytes(file.size);
            fileInfo.classList.add('show');
        }
    });

    // Form Submit via AJAX
    document.getElementById('uploadForm').addEventListener('submit', async (e) => {
        e.preventDefault();

        alertSuccess.classList.remove('show');
        alertError.classList.remove('show');

        if (!fileInput.files[0]) {
            showError('Pehle koi file chunein!');
            return;
        }

        const formData = new FormData(e.target);
        submitBtn.disabled = true;
        submitBtn.textContent = '⏳ Uploading...';
        progressWrap.classList.add('show');

        // Simulate progress
        let progress = 0;
        const interval = setInterval(() => {
            if (progress < 85) {
                progress += Math.random() * 12;
                progress = Math.min(progress, 85);
                progressFill.style.width = progress + '%';
                progressPct.textContent = Math.round(progress) + '%';
            }
        }, 200);

        try {
            const response = await fetch('/upload', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                }
            });

            const data = await response.json();
            clearInterval(interval);

            if (response.ok) {
                progressFill.style.width = '100%';
                progressPct.textContent = '100%';
                setTimeout(() => {
                    progressWrap.classList.remove('show');
                    showSuccess(data.message, data.url, data.path);
                }, 400);
            } else {
                progressWrap.classList.remove('show');
                showError(data.error || data.message || 'Unknown error');
            }
        } catch (err) {
            clearInterval(interval);
            progressWrap.classList.remove('show');
            showError('Network error: ' + err.message);
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = '☁️ Upload to S3';
        }
    });

    function showSuccess(msg, url, path) {
        document.getElementById('successMsg').textContent = msg + ' | Path: ' + path;
        if (url) {
            document.getElementById('resultUrl').innerHTML =
                '<a href="' + url + '" target="_blank">🔗 S3 URL dekhein: ' + url + '</a>';
        }
        alertSuccess.classList.add('show');
    }

    function showError(msg) {
        document.getElementById('errorMsg').textContent = msg;
        alertError.classList.add('show');
    }

    function formatBytes(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / 1048576).toFixed(1) + ' MB';
    }
</script>

</body>
</html>