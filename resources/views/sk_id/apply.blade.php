@extends('layouts.user')

@section('header_title', 'SK ID Details')
@section('header_subtitle', 'Complete your details for your official SK ID.')

@section('content')
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 sm:p-6 md:p-8">
        <div class="mb-6 sm:mb-8 border-b pb-4">
            <h3 class="text-xl sm:text-2xl font-bold text-sk-darkgreen">Official SK ID Application</h3>
            <p class="text-gray-600 mt-1 text-sm sm:text-base">Fill out this form to claim your official youth passport. All fields are required.</p>

            @if ($skId && $skId->status === 'rejected')
                <div class="mt-4 p-4 bg-red-50 text-red-700 rounded-lg border border-red-200 text-sm">
                    <strong><i class="fas fa-times-circle mr-1"></i> Your previous application was rejected:</strong>
                    <p class="mt-1">{{ $skId->remarks }}</p>
                    <p class="mt-2">Please correct the issues and submit a new application below.</p>
                </div>
            @endif
        </div>

        <form action="{{ route('sk_id.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" id="sk-id-form">
            @csrf

            <div class="bg-green-50 p-4 sm:p-5 rounded-xl border border-green-200 shadow-sm">
                <p class="text-sm text-green-800 font-medium"><i class="fas fa-info-circle mr-2 text-lg align-middle"></i> Your personal details (Name, Address, DOB) are pulled from your registration profile for your ID.</p>
            </div>

            <!-- Emergency Contact -->
            <div>
                <h4 class="font-black text-gray-900 text-lg sm:text-xl mb-4 border-b-2 border-gray-100 pb-3">In Case of Emergency</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-800 mb-2">Contact Person Name</label>
                        <input type="text" name="emergency_contact_name" value="{{ old('emergency_contact_name', $skId->emergency_contact_name ?? '') }}" required
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:bg-white focus:border-sk-green focus:ring-2 focus:ring-sk-green/30 transition-all text-gray-900 font-medium">
                        @error('emergency_contact_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-800 mb-2">Emergency Contact Number</label>
                        <input type="text" name="emergency_contact_number" value="{{ old('emergency_contact_number', $skId->emergency_contact_number ?? '') }}" required
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:bg-white focus:border-sk-green focus:ring-2 focus:ring-sk-green/30 transition-all text-gray-900 font-medium">
                        @error('emergency_contact_number') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-gray-800 mb-2">Emergency Contact Address</label>
                        <input type="text" name="emergency_contact_address" value="{{ old('emergency_contact_address', $skId->emergency_contact_address ?? '') }}" placeholder="e.g. Poblacion, Lake Sebu, South Cotabato" required
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:bg-white focus:border-sk-green focus:ring-2 focus:ring-sk-green/30 transition-all text-gray-900 font-medium placeholder-gray-400">
                        @error('emergency_contact_address') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <!-- 2x2 Photo -->
            <div class="pt-2 border-t border-gray-100">
                <label class="block text-sm font-bold text-gray-800 mb-2">Upload 2x2 ID Picture</label>
                <p class="text-xs text-gray-500 mb-3 font-medium">Must be a clear photo with a white background. Format: JPG or PNG. Max size: 2MB.</p>
                <input type="file" name="id_photo" accept="image/jpeg,image/png" required
                    class="w-full text-sm text-gray-700 bg-gray-50 border border-gray-300 rounded-lg p-1.5 cursor-pointer file:mr-4 file:py-2.5 file:px-5 file:rounded-md file:border-0 file:text-sm file:font-bold file:bg-[#00a651] file:text-white hover:file:bg-green-700 transition-all">
                @error('id_photo') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <!-- E-Signature -->
            <div class="pt-2 border-t border-gray-100">
                <label class="block text-sm font-bold text-gray-800 mb-1">E-Signature</label>
                <p class="text-xs text-gray-500 mb-3 font-medium">Draw your signature below, or upload a picture of it. Your signature will show on your SK ID and on your attendance records.</p>

                <div class="inline-flex rounded-lg bg-gray-100 p-1 mb-4" role="tablist">
                    <button type="button" id="tab-draw" onclick="setSignatureMode('draw')"
                        class="px-4 py-2 text-xs sm:text-sm font-bold rounded-md bg-white shadow-sm text-sk-darkgreen">
                        <i class="fas fa-signature mr-1"></i> Draw
                    </button>
                    <button type="button" id="tab-upload" onclick="setSignatureMode('upload')"
                        class="px-4 py-2 text-xs sm:text-sm font-bold rounded-md text-gray-600">
                        <i class="fas fa-upload mr-1"></i> Upload
                    </button>
                </div>

                <!-- Draw panel -->
                <div id="panel-draw">
                    <div class="border-2 border-dashed border-gray-300 rounded-xl bg-white overflow-hidden">
                        <canvas id="signature-pad" class="w-full h-44 sm:h-48 touch-none cursor-crosshair block"></canvas>
                    </div>
                    <div class="flex items-center justify-between mt-2">
                        <p class="text-[11px] text-gray-500">Use your mouse or finger to sign inside the box.</p>
                        <button type="button" onclick="clearSignature()" class="text-xs font-bold text-red-600 hover:underline">
                            <i class="fas fa-eraser mr-1"></i>Clear
                        </button>
                    </div>
                </div>

                <!-- Upload panel -->
                <div id="panel-upload" class="hidden">
                    <input type="file" name="signature_file" id="signature-file" accept="image/png,image/jpeg" onchange="handleSignatureUpload(this)"
                        class="w-full text-sm text-gray-700 bg-gray-50 border border-gray-300 rounded-lg p-1.5 cursor-pointer file:mr-4 file:py-2.5 file:px-5 file:rounded-md file:border-0 file:text-sm file:font-bold file:bg-[#00a651] file:text-white hover:file:bg-green-700 transition-all">
                    <p class="text-[11px] text-gray-500 mt-2">PNG or JPG. A clear photo or scan of your signature on white paper works best. Max size: 2MB. The white background is removed for you.</p>

                    <div id="signature-preview-box" class="hidden mt-4 p-3 rounded-xl border border-gray-200 bg-[repeating-conic-gradient(#f3f4f6_0%_25%,#ffffff_0%_50%)] bg-[length:16px_16px] text-center">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-gray-500 mb-2 text-left">Signature Preview</p>
                        <img id="signature-preview" alt="Signature preview" class="mx-auto max-h-28 max-w-full object-contain">
                    </div>
                </div>

                <input type="hidden" name="signature_data" id="signature-data">
                @error('signature') <span class="text-red-500 text-xs block mt-2">{{ $message }}</span> @enderror
                @error('signature_file') <span class="text-red-500 text-xs block mt-2">{{ $message }}</span> @enderror
            </div>

            <div class="pt-6 border-t border-gray-100 flex justify-end">
                <button type="submit" class="w-full sm:w-auto px-8 py-3.5 bg-[#00a651] hover:bg-green-700 text-white font-black rounded-lg transition-colors shadow-md flex items-center justify-center gap-2 text-base sm:text-lg">
                    Submit Application <i class="fas fa-paper-plane ml-1"></i>
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    let signatureMode = 'draw';
    let hasSignature = false;

    const canvas = document.getElementById('signature-pad');
    const ctx = canvas.getContext('2d');
    const dataInput = document.getElementById('signature-data');
    const fileInput = document.getElementById('signature-file');
    const tabDraw = document.getElementById('tab-draw');
    const tabUpload = document.getElementById('tab-upload');
    const panelDraw = document.getElementById('panel-draw');
    const panelUpload = document.getElementById('panel-upload');

    function resizeCanvas() {
        const ratio = window.devicePixelRatio || 1;
        const rect = canvas.getBoundingClientRect();
        canvas.width = rect.width * ratio;
        canvas.height = rect.height * ratio;
        ctx.scale(ratio, ratio);
        ctx.lineWidth = 2.5;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
        ctx.strokeStyle = '#111827';
    }

    function setSignatureMode(mode) {
        signatureMode = mode;

        if (mode === 'draw') {
            panelDraw.classList.remove('hidden');
            panelUpload.classList.add('hidden');
            tabDraw.classList.add('bg-white', 'shadow-sm', 'text-sk-darkgreen');
            tabDraw.classList.remove('text-gray-600');
            tabUpload.classList.remove('bg-white', 'shadow-sm', 'text-sk-darkgreen');
            tabUpload.classList.add('text-gray-600');
            fileInput.value = '';
        } else {
            panelDraw.classList.add('hidden');
            panelUpload.classList.remove('hidden');
            tabUpload.classList.add('bg-white', 'shadow-sm', 'text-sk-darkgreen');
            tabUpload.classList.remove('text-gray-600');
            tabDraw.classList.remove('bg-white', 'shadow-sm', 'text-sk-darkgreen');
            tabDraw.classList.add('text-gray-600');
            dataInput.value = '';
        }
    }

    function clearSignature() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        hasSignature = false;
        dataInput.value = '';
    }

    let drawing = false;
    function pointerPos(e) {
        const rect = canvas.getBoundingClientRect();
        return { x: e.clientX - rect.left, y: e.clientY - rect.top };
    }

    canvas.addEventListener('pointerdown', function (e) {
        drawing = true;
        hasSignature = true;
        canvas.setPointerCapture(e.pointerId);
        const p = pointerPos(e);
        ctx.beginPath();
        ctx.moveTo(p.x, p.y);
    });

    canvas.addEventListener('pointermove', function (e) {
        if (!drawing) return;
        const p = pointerPos(e);
        ctx.lineTo(p.x, p.y);
        ctx.stroke();
    });

    function endDraw() {
        drawing = false;
    }
    canvas.addEventListener('pointerup', endDraw);
    canvas.addEventListener('pointercancel', endDraw);
    canvas.addEventListener('pointerleave', endDraw);

    resizeCanvas();
    window.addEventListener('resize', function () {
        const saved = hasSignature ? canvas.toDataURL('image/png') : null;
        resizeCanvas();
        if (saved) {
            const img = new Image();
            img.onload = function () {
                ctx.drawImage(img, 0, 0, canvas.getBoundingClientRect().width, canvas.getBoundingClientRect().height);
            };
            img.src = saved;
        }
    });

    // Crop a canvas to the area that has ink and keep the background transparent
    function cropToInk(sourceCanvas) {
        const w = sourceCanvas.width;
        const h = sourceCanvas.height;
        const data = sourceCanvas.getContext('2d').getImageData(0, 0, w, h).data;

        let minX = w, minY = h, maxX = -1, maxY = -1;

        for (let y = 0; y < h; y++) {
            for (let x = 0; x < w; x++) {
                const a = data[(y * w + x) * 4 + 3];
                if (a > 20) {
                    if (x < minX) minX = x;
                    if (x > maxX) maxX = x;
                    if (y < minY) minY = y;
                    if (y > maxY) maxY = y;
                }
            }
        }

        if (maxX < 0) return null;

        const pad = Math.max(4, Math.round(w * 0.01));
        minX = Math.max(0, minX - pad);
        minY = Math.max(0, minY - pad);
        maxX = Math.min(w - 1, maxX + pad);
        maxY = Math.min(h - 1, maxY + pad);

        const out = document.createElement('canvas');
        out.width = maxX - minX + 1;
        out.height = maxY - minY + 1;
        out.getContext('2d').drawImage(sourceCanvas, minX, minY, out.width, out.height, 0, 0, out.width, out.height);

        return out.toDataURL('image/png');
    }

    // Remove the white or light paper background and crop the uploaded signature
    function cleanUploadedImage(img) {
        const maxSide = 1200;
        let w = img.naturalWidth;
        let h = img.naturalHeight;
        const scale = Math.min(1, maxSide / Math.max(w, h));
        w = Math.max(1, Math.round(w * scale));
        h = Math.max(1, Math.round(h * scale));

        const c = document.createElement('canvas');
        c.width = w;
        c.height = h;
        const context = c.getContext('2d');
        context.drawImage(img, 0, 0, w, h);

        const imageData = context.getImageData(0, 0, w, h);
        const px = imageData.data;

        // Turn light pixels into transparent and keep the dark ink
        for (let i = 0; i < px.length; i += 4) {
            const r = px[i], g = px[i + 1], b = px[i + 2];
            const lum = 0.299 * r + 0.587 * g + 0.114 * b;
            const threshold = 210;

            if (lum >= threshold) {
                px[i + 3] = 0;
            } else {
                const alpha = Math.round(((threshold - lum) / threshold) * 255);
                px[i] = 0;
                px[i + 1] = 0;
                px[i + 2] = 0;
                px[i + 3] = Math.min(255, alpha + 40);
            }
        }

        context.putImageData(imageData, 0, 0);

        return cropToInk(c);
    }

    function handleSignatureUpload(input) {
        const previewBox = document.getElementById('signature-preview-box');
        const preview = document.getElementById('signature-preview');
        dataInput.value = '';

        if (!input.files || !input.files[0]) {
            previewBox.classList.add('hidden');
            return;
        }

        const file = input.files[0];
        const reader = new FileReader();

        reader.onload = function (e) {
            const img = new Image();
            img.onload = function () {
                try {
                    const cleaned = cleanUploadedImage(img);
                    if (cleaned) {
                        dataInput.value = cleaned;
                        preview.src = cleaned;
                        previewBox.classList.remove('hidden');
                        return;
                    }
                } catch (err) {
                    // Fall back to the raw file upload
                }
                preview.src = e.target.result;
                previewBox.classList.remove('hidden');
            };
            img.src = e.target.result;
        };

        reader.readAsDataURL(file);
    }

    document.getElementById('sk-id-form').addEventListener('submit', function () {
        if (signatureMode === 'draw' && hasSignature) {
            const cropped = cropToInk(canvas);
            dataInput.value = cropped || canvas.toDataURL('image/png');
        } else if (signatureMode === 'upload') {
            // If the image was cleaned in the browser, send the clean PNG only
            if (dataInput.value) {
                fileInput.value = '';
            }
        } else {
            dataInput.value = '';
        }
    });
</script>
@endpush
