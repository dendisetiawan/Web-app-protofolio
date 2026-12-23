<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MoU & SLA Generator - Wanter Solutions Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body * { visibility: hidden; }
            #printable-mou, #printable-mou * { visibility: visible; }
            #printable-mou { position: absolute; left: 0; top: 0; width: 100%; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-slate-100 font-sans text-slate-800">

    <div class="max-w-7xl mx-auto p-6 grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- FORM GENERATOR (LEFT SIDE) -->
        <div class="lg:col-span-5 bg-white p-6 rounded-xl shadow-sm border border-slate-200 no-print">
            <h2 class="text-lg font-bold text-slate-900 mb-4 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Generate MoU & SLA
            </h2>

            <form id="mouForm" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Nomor Dokumen</label>
                    <input type="text" id="docNum" value="001/MOU-WS/IX/2026" class="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-sky-500 outline-none">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Nama Klien / PT</label>
                        <input type="text" id="clientName" placeholder="PT Maju Bersama" class="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-sky-500 outline-none" required>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Penanggung Jawab</label>
                        <input type="text" id="clientPic" placeholder="Bpk. Budi Santoso" class="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-sky-500 outline-none" required>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Nama Proyek / Scope</label>
                    <input type="text" id="projectName" placeholder="Pengembangan Web E-Commerce & QA" class="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-sky-500 outline-none" required>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Garansi Bug (Hari)</label>
                        <input type="number" id="warrantyDays" value="30" class="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-sky-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Response Time (Jam)</label>
                        <input type="number" id="responseTime" value="4" class="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-sky-500 outline-none">
                    </div>
                </div>

                <div class="pt-2 flex gap-3">
                    <button type="button" onclick="updatePreview()" class="flex-1 bg-slate-800 hover:bg-slate-900 text-white font-medium py-2 rounded-lg text-sm transition-all">Update Preview</button>
                    <button type="button" onclick="window.print()" class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-4 py-2 rounded-lg text-sm transition-all flex items-center gap-1">
                        Cetak / PDF
                    </button>
                </div>
            </form>
        </div>

        <!-- PREVIEW DOKUMEN (RIGHT SIDE / PRINT AREA) -->
        <div class="lg:col-span-7 bg-white p-8 rounded-xl shadow-sm border border-slate-200" id="printable-mou">
            <!-- Header Dokumen -->
            <div class="border-b-2 border-slate-900 pb-4 mb-6 flex justify-between items-end">
                <div>
                    <h1 class="font-bold text-xl text-slate-900">WANTER SOLUTIONS</h1>
                    <p class="text-xs text-slate-500">PT ONEKSPOR MUDA SEJAHTERA</p>
                    <p class="text-xs text-slate-500">Bandung, Jawa Barat | hello@wantersolutions.com</p>
                </div>
                <div class="text-right">
                    <span class="text-xs font-mono font-bold bg-slate-100 text-slate-700 px-2 py-1 rounded">MOU & SLA</span>
                    <p class="text-xs font-mono text-slate-500 mt-1" id="prevDocNum">001/MOU-WS/IX/2026</p>
                </div>
            </div>

            <!-- Judul -->
            <div class="text-center mb-6">
                <h2 class="text-base font-bold uppercase underline tracking-wide">PERJANJIAN KERJA SAMA & SERVICE LEVEL AGREEMENT</h2>
            </div>

            <!-- Isi Perjanjian -->
            <div class="space-y-4 text-xs text-slate-700 leading-relaxed">
                <p>Pada hari ini disepakati perjanjian kerja sama antara <strong>Wanter Solutions (PT Onekspor Muda Sejahtera)</strong> selaku Penyedia Layanan dan <strong id="prevClientName">[Nama Klien]</strong> (diwakili oleh <span id="prevClientPic">[Nama PIC]</span>) selaku Pengguna Layanan.</p>

                <div class="space-y-2">
                    <h3 class="font-bold text-slate-900 uppercase">1. Ruang Lingkup Pekerjaan (Scope)</h3>
                    <p>Penyedia Layanan bertanggung jawab melakukan pengerjaan: <strong id="prevProjectName">[Nama Proyek]</strong> sesuai dengan spesifikasi teknis yang disepakati.</p>
                </div>

                <div class="space-y-2">
                    <h3 class="font-bold text-slate-900 uppercase">2. Skema Pembayaran & Syarat</h3>
                    <ul class="list-disc pl-4 space-y-1">
                        <li>DP sebesar 50% dibayarkan sebelum pengerjaan dimulai.</li>
                        <li>Pelunasan 50% dilakukan setelah proyek selesai diaudit/UAT dan sebelum penyerahan akses produksi penuh.</li>
                        <li>Seluruh pembayaran ditransfer resmi ke rekening <strong>PT ONEKSPOR MUDA SEJAHTERA</strong>.</li>
                    </ul>
                </div>

                <div class="space-y-2">
                    <h3 class="font-bold text-slate-900 uppercase">3. Service Level Agreement (SLA) & Garansi</h3>
                    <ul class="list-disc pl-4 space-y-1">
                        <li><strong>Garansi Bebas Bug:</strong> Selama <span id="prevWarranty">30</span> hari terhitung sejak sistem dirilis (*Go-Live*).</li>
                        <li><strong>Waktu Respon Penanganan Kendala:</strong> Maksimal <span id="prevResponse">4</span> jam kerja untuk masalah tingkat kritis.</li>
                    </ul>
                </div>

                <div class="space-y-2">
                    <h3 class="font-bold text-slate-900 uppercase">4. Kerahasiaan Data (NDA)</h3>
                    <p>Kedua belah pihak wajib menjaga kerahasiaan data bisnis, akses kredensial, dan kode sumber (*source code*) terkait proyek ini.</p>
                </div>
            </div>

            <!-- Tanda Tangan -->
            <div class="grid grid-cols-2 gap-8 mt-12 pt-6 border-t border-slate-200 text-center text-xs">
                <div>
                    <p class="text-slate-500 mb-12">Penyedia Layanan,<br><strong>Wanter Solutions</strong></p>
                    <p class="font-bold border-b border-slate-400 inline-block pb-1 px-4">Tim Manajemen</p>
                </div>
                <div>
                    <p class="text-slate-500 mb-12">Pengguna Layanan,<br><strong id="prevSignClient">[Nama Klien]</strong></p>
                    <p class="font-bold border-b border-slate-400 inline-block pb-1 px-4" id="prevSignPic">[Nama PIC]</p>
                </div>
            </div>
        </div>

    </div>

    <script>
        function updatePreview() {
            document.getElementById('prevDocNum').innerText = document.getElementById('docNum').value;
            document.getElementById('prevClientName').innerText = document.getElementById('clientName').value || '[Nama Klien]';
            document.getElementById('prevClientPic').innerText = document.getElementById('clientPic').value || '[Nama PIC]';
            document.getElementById('prevProjectName').innerText = document.getElementById('projectName').value || '[Nama Proyek]';
            document.getElementById('prevWarranty').innerText = document.getElementById('warrantyDays').value;
            document.getElementById('prevResponse').innerText = document.getElementById('responseTime').value;
            
            document.getElementById('prevSignClient').innerText = document.getElementById('clientName').value || '[Nama Klien]';
            document.getElementById('prevSignPic').innerText = document.getElementById('clientPic').value || '[Nama PIC]';
        }
    </script>
</body>
</html>