@extends('layouts.app')

@section('title', 'BesurekAI - Dashboard Deteksi')

@section('content')
<div class="pt-12 pb-12 px-6 max-w-7xl mx-auto">
    <!-- Header Section -->
    <div class="mb-10">
        <h1 class="font-headline-xl text-4xl font-bold text-primary">Dashboard Deteksi</h1>
        <p class="text-on-surface-variant mt-2 font-medium">Unggah kain Batik Besurek Anda untuk mengidentifikasi motif kaligrafi dan flora secara otomatis.</p>
    </div>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Panel Kiri: Input -->
        <section class="flex flex-col gap-6">
            <!-- Upload Area -->
            <div class="glass-card rounded-2xl p-8 flex-grow flex flex-col items-center justify-center min-h-[400px] border-dashed border-2 border-primary/20 hover:border-primary/50 transition-all cursor-pointer group relative overflow-hidden"
                 id="drop-area">
                <!-- Default state (no image) -->
                <div id="upload-placeholder" class="flex flex-col items-center justify-center">
                    <div class="w-20 h-20 bg-primary/10 rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-primary text-4xl" style="font-variation-settings: 'FILL' 0;">cloud_upload</span>
                    </div>
                    <h3 class="font-headline-lg text-2xl font-bold text-on-surface mb-2">Unggah Gambar</h3>
                    <p class="text-on-surface-variant text-center mb-8 max-w-sm font-medium">Tarik dan lepas gambar di sini, atau klik untuk memilih file dari komputer Anda (JPG, PNG, maks 10MB).</p>
                    <span class="bg-surface-container-high text-primary px-8 py-3 rounded-xl font-bold hover:bg-surface-container-highest transition-colors inline-block">
                        Pilih Berkas
                    </span>
                </div>
                <!-- Preview state (image selected) -->
                <div id="upload-preview" class="hidden w-full h-full absolute inset-0">
                    <img id="preview-image" class="w-full h-full object-contain" src="" alt="Preview"/>
                    <div class="absolute top-3 right-3">
                        <button id="remove-image-btn" class="bg-red-500/90 hover:bg-red-600 text-white w-9 h-9 rounded-full flex items-center justify-center shadow-lg transition-all hover:scale-110" title="Hapus gambar">
                            <span class="material-symbols-outlined text-lg">close</span>
                        </button>
                    </div>
                    <div class="absolute bottom-3 left-3 bg-black/60 backdrop-blur-sm px-3 py-1.5 rounded-lg">
                        <span id="file-info" class="text-white text-xs font-mono"></span>
                    </div>
                </div>
                <input accept="image/jpeg,image/png,image/webp" class="hidden" id="file-input" type="file"/>
            </div>

            <!-- Process Button -->
            <button id="process-btn" disabled
                    class="w-full bg-primary text-white py-4 rounded-xl font-bold text-lg flex items-center justify-center gap-2 hover:bg-primary-container transition-all active:scale-[0.98] shadow-md disabled:opacity-40 disabled:cursor-not-allowed disabled:active:scale-100">
                <span class="material-symbols-outlined" id="process-icon">analytics</span>
                <span id="process-text">Proses Gambar</span>
            </button>

            <!-- Status Messages -->
            <div id="status-message" class="hidden glass-card rounded-xl p-4 text-center"></div>
        </section>

        <!-- Panel Kanan: Hasil -->
        <section class="flex flex-col gap-6">
            <!-- Result Image -->
            <div class="glass-card rounded-2xl overflow-hidden relative aspect-[4/3] group shadow-sm" id="result-container">
                <div class="w-full h-full bg-surface-container flex items-center justify-center relative overflow-hidden" id="result-placeholder">
                    <div class="flex flex-col items-center gap-4 text-on-surface-variant/50">
                        <span class="material-symbols-outlined text-6xl" style="font-variation-settings: 'FILL' 0;">image_search</span>
                        <p class="font-medium text-sm">Hasil deteksi akan muncul di sini</p>
                    </div>
                </div>
                <div class="w-full h-full hidden" id="result-image-wrapper">
                    <img id="result-image" class="w-full h-full object-contain bg-surface-container" src="" alt="Detection Result"/>
                    <!-- AI HUD Elements -->
                    <div class="absolute top-4 left-4 flex gap-2">
                        <span class="bg-primary/90 text-white text-[10px] px-2 py-1 rounded font-mono uppercase tracking-widest flex items-center gap-1">
                            <span class="w-1.5 h-1.5 bg-green-400 rounded-full animate-pulse"></span> Detection Complete
                        </span>
                    </div>
                    <div class="absolute bottom-4 right-4">
                        <span id="result-resolution" class="text-white font-mono text-[10px] bg-black/40 backdrop-blur px-2 py-1 rounded"></span>
                    </div>
                </div>
            </div>

            <!-- Metrics Table -->
            <div class="glass-card rounded-2xl p-6 overflow-hidden shadow-sm" id="metrics-panel">
                <div class="flex items-center justify-between mb-6 px-2">
                    <h4 class="font-headline-lg text-xl font-bold text-on-surface">Hasil Analisis AI</h4>
                    <span id="detection-count-badge" class="bg-secondary-container text-on-secondary-container px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
                        Menunggu Input
                    </span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left" id="results-table">
                        <thead class="bg-surface-container-low/50">
                            <tr>
                                <th class="py-3 px-4 font-label-caps text-xs font-bold text-on-surface-variant uppercase tracking-wider">NAMA MOTIF</th>
                                <th class="py-3 px-4 font-label-caps text-xs font-bold text-on-surface-variant uppercase tracking-wider">CONFIDENCE</th>
                                <th class="py-3 px-4 font-label-caps text-xs font-bold text-on-surface-variant uppercase tracking-wider">JUMLAH</th>
                            </tr>
                        </thead>
                        <tbody id="results-body" class="divide-y divide-outline-variant/10">
                            <tr>
                                <td colspan="3" class="py-8 px-4 text-center text-on-surface-variant/50">
                                    <div class="flex flex-col items-center gap-2">
                                        <span class="material-symbols-outlined text-3xl" style="font-variation-settings: 'FILL' 0;">pending</span>
                                        <span class="text-sm font-medium">Unggah gambar dan tekan "Proses Gambar" untuk memulai</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
</div>

{{-- Loading Overlay --}}
<div id="loading-overlay" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[9999] hidden flex items-center justify-center">
    <div class="glass-card rounded-2xl p-10 flex flex-col items-center gap-6 max-w-sm mx-4 shadow-2xl">
        <div class="relative w-20 h-20">
            <div class="absolute inset-0 rounded-full border-4 border-primary/20"></div>
            <div class="absolute inset-0 rounded-full border-4 border-transparent border-t-primary animate-spin"></div>
            <div class="absolute inset-3 rounded-full border-4 border-transparent border-b-secondary animate-spin" style="animation-direction: reverse; animation-duration: 1.5s;"></div>
            <span class="material-symbols-outlined text-primary text-2xl absolute inset-0 flex items-center justify-center">analytics</span>
        </div>
        <div class="text-center">
            <h3 class="font-headline-lg text-xl font-bold text-on-surface mb-2">Menganalisis Motif...</h3>
            <p class="text-on-surface-variant text-sm font-medium">Model YOLOv11+CBAM sedang mendeteksi pola batik</p>
        </div>
        <div class="w-full bg-surface-container rounded-full h-2 overflow-hidden">
            <div class="h-full bg-gradient-to-r from-primary to-secondary rounded-full animate-pulse" style="width: 100%;"></div>
        </div>
    </div>
</div>

<style>
    .scan-line-active {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, transparent, var(--md-sys-color-primary), transparent);
        animation: scanDown 2s ease-in-out infinite;
        z-index: 10;
    }

    @keyframes scanDown {
        0% { top: 0; opacity: 0; }
        10% { opacity: 1; }
        90% { opacity: 1; }
        100% { top: 100%; opacity: 0; }
    }

    #drop-area.drag-over {
        border-color: var(--md-sys-color-primary) !important;
        background: rgba(var(--md-sys-color-primary-rgb, 98, 91, 113), 0.05);
    }

    #drop-area.drag-over .group-hover\:scale-110 {
        transform: scale(1.1);
    }

    .result-row-enter {
        animation: slideInRight 0.4s ease-out forwards;
        opacity: 0;
    }

    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const MODEL_URL = @json(asset('models/best.onnx'));
    const MODEL_SIZE = 640;
    const CLASS_NAMES = [
        'Burung Punai', 'Burung kuau', 'Burung kuau_1', 'Dol', 'Gajah-Seblat',
        'Kaligrafi', 'Kaligrafi lawas', 'Kembang Cempaka', 'Kembang Cengkeh',
        'Kembang Melati', 'Pohon Hayat', 'rafflesia', 'rembulan'
    ];
    const CONF_THRESHOLD = 0.25;
    const IOU_THRESHOLD = 0.45;
    const MAX_DETECTIONS = 300;

    const dropArea = document.getElementById('drop-area');
    const fileInput = document.getElementById('file-input');
    const uploadPlaceholder = document.getElementById('upload-placeholder');
    const uploadPreview = document.getElementById('upload-preview');
    const previewImage = document.getElementById('preview-image');
    const fileInfo = document.getElementById('file-info');
    const removeBtn = document.getElementById('remove-image-btn');
    const processBtn = document.getElementById('process-btn');
    const processIcon = document.getElementById('process-icon');
    const processText = document.getElementById('process-text');
    const statusMessage = document.getElementById('status-message');
    const resultPlaceholder = document.getElementById('result-placeholder');
    const resultImageWrapper = document.getElementById('result-image-wrapper');
    const resultImage = document.getElementById('result-image');
    const resultResolution = document.getElementById('result-resolution');
    const detectionCountBadge = document.getElementById('detection-count-badge');
    const resultsBody = document.getElementById('results-body');
    const loadingOverlay = document.getElementById('loading-overlay');

    let selectedFile = null;
    let ortSessionPromise = null;

    const iconMap = {
        'Burung Punai': 'flutter_dash', 'Burung kuau': 'flutter_dash',
        'Burung kuau_1': 'flutter_dash', 'Dol': 'music_note',
        'Gajah-Seblat': 'pets', 'Kaligrafi': 'history_edu',
        'Kaligrafi lawas': 'history_edu', 'Kembang Cempaka': 'local_florist',
        'Kembang Cengkeh': 'filter_vintage', 'Kembang Melati': 'eco',
        'Pohon Hayat': 'park', 'rafflesia': 'spa', 'rembulan': 'dark_mode'
    };

    function getIcon(name) { return iconMap[name] || 'category'; }

    function showStatus(message, type = 'info') {
        statusMessage.classList.remove('hidden');
        const colors = { info: 'text-primary', error: 'text-red-500', success: 'text-green-500' };
        statusMessage.className = `glass-card rounded-xl p-4 text-center font-medium text-sm ${colors[type] || colors.info}`;
        statusMessage.textContent = message;
    }
    function hideStatus() { statusMessage.classList.add('hidden'); }

    function loadOrtScript() {
        if (window.ort) return Promise.resolve();
        if (window.__besurekOrtLoading) return window.__besurekOrtLoading;
        window.__besurekOrtLoading = new Promise((resolve, reject) => {
            const script = document.createElement('script');
            script.src = 'https://cdn.jsdelivr.net/npm/onnxruntime-web@1.20.1/dist/ort.min.js';
            script.onload = () => window.ort ? resolve() : reject(new Error('ONNX Runtime Web gagal dimuat.'));
            script.onerror = () => reject(new Error('Tidak dapat memuat ONNX Runtime Web. Periksa koneksi internet.'));
            document.head.appendChild(script);
        });
        return window.__besurekOrtLoading;
    }

    async function getSession() {
        if (!ortSessionPromise) {
            ortSessionPromise = (async () => {
                await loadOrtScript();
                // Prefer WebGPU when supported; fall back to WASM on unsupported devices.
                const providers = navigator.gpu ? ['webgpu', 'wasm'] : ['wasm'];
                window.ort.env.wasm.numThreads = Math.min(4, navigator.hardwareConcurrency || 1);
                window.ort.env.wasm.simd = true;
                return window.ort.InferenceSession.create(MODEL_URL, {
                    executionProviders: providers,
                    graphOptimizationLevel: 'all'
                });
            })().catch(err => { ortSessionPromise = null; throw err; });
        }
        return ortSessionPromise;
    }

    function loadImage(file) {
        return new Promise((resolve, reject) => {
            const url = URL.createObjectURL(file);
            const img = new Image();
            img.onload = () => { URL.revokeObjectURL(url); resolve(img); };
            img.onerror = () => { URL.revokeObjectURL(url); reject(new Error('Gambar tidak dapat dibaca.')); };
            img.src = url;
        });
    }

    // Ultralytics letterbox: resize with aspect ratio preserved and RGB padding value 114.
    function preprocess(img) {
        const w = img.naturalWidth, h = img.naturalHeight;
        const ratio = Math.min(MODEL_SIZE / w, MODEL_SIZE / h);
        const nw = Math.round(w * ratio), nh = Math.round(h * ratio);
        const dw = MODEL_SIZE - nw, dh = MODEL_SIZE - nh;
        const left = Math.round(dw / 2 - 0.1), top = Math.round(dh / 2 - 0.1);
        const canvas = document.createElement('canvas');
        canvas.width = MODEL_SIZE; canvas.height = MODEL_SIZE;
        const ctx = canvas.getContext('2d', { willReadFrequently: true });
        ctx.fillStyle = 'rgb(114,114,114)'; ctx.fillRect(0, 0, MODEL_SIZE, MODEL_SIZE);
        ctx.drawImage(img, left, top, nw, nh);
        const pixels = ctx.getImageData(0, 0, MODEL_SIZE, MODEL_SIZE).data;
        const plane = MODEL_SIZE * MODEL_SIZE;
        const input = new Float32Array(3 * plane);
        for (let i = 0; i < plane; i++) {
            input[i] = pixels[i * 4] / 255;
            input[plane + i] = pixels[i * 4 + 1] / 255;
            input[2 * plane + i] = pixels[i * 4 + 2] / 255;
        }
        return {
            tensor: new window.ort.Tensor('float32', input, [1, 3, MODEL_SIZE, MODEL_SIZE]),
            scale: ratio, padX: left, padY: top, originalWidth: w, originalHeight: h
        };
    }

    function intersectionOverUnion(a, b) {
        const x1 = Math.max(a.x1, b.x1), y1 = Math.max(a.y1, b.y1);
        const x2 = Math.min(a.x2, b.x2), y2 = Math.min(a.y2, b.y2);
        const inter = Math.max(0, x2 - x1) * Math.max(0, y2 - y1);
        const areaA = Math.max(0, a.x2 - a.x1) * Math.max(0, a.y2 - a.y1);
        const areaB = Math.max(0, b.x2 - b.x1) * Math.max(0, b.y2 - b.y1);
        return inter / (areaA + areaB - inter + 1e-7);
    }

    // Exported tensor layout from this checkpoint: [1, 4 + 13 classes, 8400].
    function decodeOutput(output, meta) {
        const dims = output.dims;
        if (dims.length !== 3 || dims[0] !== 1 || dims[1] !== 17) {
            throw new Error(`Bentuk output model tidak sesuai. Diterima: ${dims.join(' × ')}, diharapkan 1 × 17 × 8400.`);
        }
        const data = output.data;
        const anchors = dims[2];
        const candidates = [];
        for (let i = 0; i < anchors; i++) {
            let bestClass = -1, bestScore = 0;
            for (let c = 0; c < CLASS_NAMES.length; c++) {
                const score = data[(4 + c) * anchors + i];
                if (score > bestScore) { bestScore = score; bestClass = c; }
            }
            if (bestScore < CONF_THRESHOLD) continue;
            const cx = data[i], cy = data[anchors + i];
            const bw = data[2 * anchors + i], bh = data[3 * anchors + i];
            const x1 = (cx - bw / 2 - meta.padX) / meta.scale;
            const y1 = (cy - bh / 2 - meta.padY) / meta.scale;
            const x2 = (cx + bw / 2 - meta.padX) / meta.scale;
            const y2 = (cy + bh / 2 - meta.padY) / meta.scale;
            candidates.push({
                class_id: bestClass, class_name: CLASS_NAMES[bestClass], confidence: bestScore,
                x1: Math.max(0, Math.min(meta.originalWidth, x1)),
                y1: Math.max(0, Math.min(meta.originalHeight, y1)),
                x2: Math.max(0, Math.min(meta.originalWidth, x2)),
                y2: Math.max(0, Math.min(meta.originalHeight, y2))
            });
        }
        candidates.sort((a, b) => b.confidence - a.confidence);
        const kept = [];
        for (const candidate of candidates) {
            if (kept.length >= MAX_DETECTIONS) break;
            const suppressed = kept.some(item => item.class_id === candidate.class_id && intersectionOverUnion(item, candidate) > IOU_THRESHOLD);
            if (!suppressed) kept.push(candidate);
        }
        return kept;
    }

    function renderResult(img, detections) {
        const canvas = document.createElement('canvas');
        canvas.width = img.naturalWidth; canvas.height = img.naturalHeight;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(img, 0, 0);
        const lineWidth = Math.max(2, Math.round(Math.min(canvas.width, canvas.height) / 300));
        ctx.lineWidth = lineWidth;
        ctx.font = `bold ${Math.max(14, Math.round(Math.min(canvas.width, canvas.height) / 35))}px Arial`;
        detections.forEach(det => {
            const color = `hsl(${(det.class_id * 43) % 360} 85% 45%)`;
            const label = `${det.class_name} ${(det.confidence * 100).toFixed(1)}%`;
            const textWidth = ctx.measureText(label).width;
            const labelHeight = Math.max(22, lineWidth * 9);
            ctx.strokeStyle = color; ctx.fillStyle = color;
            ctx.strokeRect(det.x1, det.y1, det.x2 - det.x1, det.y2 - det.y1);
            const labelY = Math.max(labelHeight, det.y1);
            ctx.fillRect(det.x1, labelY - labelHeight, textWidth + 12, labelHeight);
            ctx.fillStyle = '#fff';
            ctx.fillText(label, det.x1 + 6, labelY - Math.round(labelHeight * 0.25));
        });
        return canvas.toDataURL('image/jpeg', 0.9);
    }

    function displayResults(img, detections) {
        const summaryMap = new Map();
        detections.forEach(det => {
            if (!summaryMap.has(det.class_name)) summaryMap.set(det.class_name, { class_name: det.class_name, count: 0, confidences: [] });
            const item = summaryMap.get(det.class_name);
            item.count++;
            item.confidences.push(det.confidence * 100);
        });
        const summary = [...summaryMap.values()].map(item => ({
            ...item,
            avg_confidence: Number((item.confidences.reduce((a, b) => a + b, 0) / item.confidences.length).toFixed(1))
        })).sort((a, b) => b.count - a.count);

        resultPlaceholder.classList.add('hidden');
        resultImageWrapper.classList.remove('hidden');
        resultImage.src = renderResult(img, detections);
        resultResolution.textContent = `RES: ${img.naturalWidth}x${img.naturalHeight}`;
        detectionCountBadge.textContent = detections.length ? `${detections.length} Objek Terdeteksi` : 'Tidak Ada Deteksi';
        resultsBody.innerHTML = '';

        if (summary.length) {
            summary.forEach((item, index) => {
                const row = document.createElement('tr');
                row.className = 'hover:bg-primary/5 transition-colors group result-row-enter';
                row.style.animationDelay = `${index * 100}ms`;
                const tdName = document.createElement('td');
                tdName.className = 'py-4 px-4';
                const wrap = document.createElement('div'); wrap.className = 'flex items-center gap-3';
                const iconWrap = document.createElement('div'); iconWrap.className = 'w-8 h-8 rounded bg-primary/10 flex items-center justify-center';
                const icon = document.createElement('span'); icon.className = 'material-symbols-outlined text-primary text-sm'; icon.textContent = getIcon(item.class_name);
                iconWrap.appendChild(icon);
                const name = document.createElement('span'); name.className = 'font-medium text-on-surface'; name.textContent = item.class_name;
                wrap.append(iconWrap, name); tdName.appendChild(wrap);

                const tdConf = document.createElement('td'); tdConf.className = 'py-4 px-4 min-w-[150px]';
                const barWrap = document.createElement('div'); barWrap.className = 'flex items-center gap-3';
                const bar = document.createElement('div'); bar.className = 'flex-1 h-2 bg-surface-container rounded-full overflow-hidden';
                const fill = document.createElement('div'); fill.className = 'h-full bg-primary rounded-full transition-all duration-700'; fill.style.width = `${item.avg_confidence}%`; bar.appendChild(fill);
                const percent = document.createElement('span'); percent.className = 'font-mono text-sm font-bold text-primary'; percent.textContent = `${item.avg_confidence}%`;
                barWrap.append(bar, percent); tdConf.appendChild(barWrap);
                const tdCount = document.createElement('td'); tdCount.className = 'py-4 px-4 font-medium text-on-surface'; tdCount.textContent = item.count;
                row.append(tdName, tdConf, tdCount); resultsBody.appendChild(row);
            });
        } else {
            resultsBody.innerHTML = `<tr><td colspan="3" class="py-8 px-4 text-center text-on-surface-variant"><div class="flex flex-col items-center gap-2"><span class="material-symbols-outlined text-3xl text-amber-500">warning</span><span class="text-sm font-medium">Tidak ada motif batik yang terdeteksi pada gambar ini</span></div></td></tr>`;
        }
        showStatus(`Deteksi selesai! Ditemukan ${detections.length} objek dari ${summary.length} jenis motif. Pemrosesan dilakukan di browser.`, 'success');
    }

    function handleFile(file) {
        const validTypes = ['image/jpeg', 'image/png', 'image/webp'];
        if (!validTypes.includes(file.type)) { showStatus('Format file tidak didukung. Gunakan JPG, PNG, atau WebP.', 'error'); return; }
        if (file.size > 10 * 1024 * 1024) { showStatus('Ukuran file terlalu besar. Maksimum 10MB.', 'error'); return; }
        selectedFile = file;
        const reader = new FileReader();
        reader.onload = e => {
            previewImage.src = e.target.result;
            uploadPlaceholder.classList.add('hidden');
            uploadPreview.classList.remove('hidden'); uploadPreview.classList.add('flex');
            processBtn.disabled = false;
            fileInfo.textContent = `${file.name} • ${(file.size / (1024 * 1024)).toFixed(2)} MB`;
        };
        reader.readAsDataURL(file); hideStatus();
    }

    dropArea.addEventListener('click', e => { if (!e.target.closest('#remove-image-btn')) fileInput.click(); });
    fileInput.addEventListener('change', e => { if (e.target.files?.length) handleFile(e.target.files[0]); });
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(name => dropArea.addEventListener(name, e => { e.preventDefault(); e.stopPropagation(); }));
    ['dragenter', 'dragover'].forEach(name => dropArea.addEventListener(name, () => dropArea.classList.add('drag-over')));
    ['dragleave', 'drop'].forEach(name => dropArea.addEventListener(name, () => dropArea.classList.remove('drag-over')));
    dropArea.addEventListener('drop', e => { if (e.dataTransfer.files?.length) handleFile(e.dataTransfer.files[0]); });
    removeBtn.addEventListener('click', e => {
        e.stopPropagation(); selectedFile = null; fileInput.value = ''; previewImage.src = '';
        uploadPlaceholder.classList.remove('hidden'); uploadPreview.classList.add('hidden'); uploadPreview.classList.remove('flex');
        processBtn.disabled = true; hideStatus();
    });

    processBtn.addEventListener('click', async () => {
        if (!selectedFile) return;
        loadingOverlay.classList.remove('hidden'); loadingOverlay.classList.add('flex');
        processBtn.disabled = true; processIcon.textContent = 'hourglass_empty'; processText.textContent = 'Memproses...';
        try {
            showStatus('Memuat model ONNX dan menyiapkan gambar...', 'info');
            const [session, img] = await Promise.all([getSession(), loadImage(selectedFile)]);
            const input = preprocess(img);
            const feeds = { [session.inputNames[0]]: input.tensor };
            const outputMap = await session.run(feeds);
            const output = outputMap[session.outputNames[0]];
            const detections = decodeOutput(output, input);
            displayResults(img, detections);
        } catch (err) {
            console.error('Besurek AI ONNX error:', err);
            showStatus(`Gagal menjalankan deteksi ONNX: ${err.message || err}. Pastikan file public/models/best.onnx tersedia dan browser mendukung WebAssembly.`, 'error');
        } finally {
            loadingOverlay.classList.add('hidden'); loadingOverlay.classList.remove('flex');
            processBtn.disabled = !selectedFile; processIcon.textContent = 'analytics'; processText.textContent = 'Proses Gambar';
        }
    });

    // Warm up model lazily when the detection page is opened, without blocking uploads.
    getSession().then(() => showStatus('Model ONNX siap. Pilih gambar untuk memulai deteksi.', 'success'))
        .catch(err => showStatus(`Model belum dapat dimuat: ${err.message}`, 'error'));
});
</script>
@endsection
