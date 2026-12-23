<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>International MoU & SLA Generator - Wanter Solutions Admin</title>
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
                <span class="w-2 h-2 rounded-full bg-sky-500"></span> International MoU Generator
            </h2>

            <form id="mouForm" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Document Number</label>
                    <input type="text" id="docNum" value="INT-001/MOU-WS/IX/2026" class="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-sky-500 outline-none">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Currency</label>
                        <select id="currencySelect" onchange="updatePreview()" class="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-sky-500 outline-none bg-white">
                            <option value="USD">USD ($)</option>
                            <option value="GBP">GBP (£)</option>
                            <option value="SAR">SAR (SR)</option>
                            <option value="KWD">KWD (KD)</option>
                            <option value="SGD">SGD (S$)</option>
                            <option value="EUR">EUR (€)</option>
                            <option value="AUD">AUD (A$)</option>
                            <option value="IDR">IDR (Rp)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Payment Method</label>
                        <select id="payMethodSelect" onchange="updatePreview()" class="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-sky-500 outline-none bg-white">
                            <option value="SWIFT Wire Transfer (BRI)">SWIFT Wire Transfer (BRI)</option>
                            <option value="Wise / Payoneer">Wise / Payoneer</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Client Company Name</label>
                        <input type="text" id="clientName" placeholder="Acme Global Inc." class="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-sky-500 outline-none" required>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Representative (PIC)</label>
                        <input type="text" id="clientPic" placeholder="John Doe" class="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-sky-500 outline-none" required>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Project Name / Scope</label>
                    <input type="text" id="projectName" placeholder="Web Application & Automated QA Testing" class="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-sky-500 outline-none" required>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Warranty (Days)</label>
                        <input type="number" id="warrantyDays" value="30" class="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-sky-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Response Time (Hours)</label>
                        <input type="number" id="responseTime" value="4" class="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-sky-500 outline-none">
                    </div>
                </div>

                <div class="pt-2 flex gap-3">
                    <button type="button" onclick="updatePreview()" class="flex-1 bg-slate-800 hover:bg-slate-900 text-white font-medium py-2 rounded-lg text-sm transition-all">Update Preview</button>
                    <button type="button" onclick="window.print()" class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-4 py-2 rounded-lg text-sm transition-all flex items-center gap-1">
                        Print / PDF
                    </button>
                </div>
            </form>
        </div>

        <!-- PREVIEW DOKUMEN (RIGHT SIDE / PRINT AREA) -->
        <div class="lg:col-span-7 bg-white p-8 rounded-xl shadow-sm border border-slate-200 relative overflow-hidden" id="printable-mou">
            
            <!-- WATERMARK LOGO BACKGROUND -->
            <div class="absolute inset-0 flex items-center justify-center pointer-events-none opacity-[0.04] z-0">
                <img src="img/logo3.PNG" alt="Watermark Logo" class="w-96 h-96 object-contain">
            </div>

            <!-- KONTEN DOKUMEN -->
            <div class="relative z-10">
                <!-- Header Kop Surat -->
                <div class="border-b-2 border-slate-900 pb-4 mb-6 flex justify-between items-center">
                    <div class="flex items-center gap-3">
                        <img src="img/logo3.PNG" alt="Wanter Solutions Logo" class="h-14 w-auto object-contain">
                        <div>
                            <h1 class="font-bold text-xl text-slate-900 tracking-tight">WANTER SOLUTIONS</h1>
                            <p class="text-xs font-semibold text-sky-600">PT ONEKSPOR MUDA SEJAHTERA</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">Bandung, West Java, Indonesia | hello@wantersolutions.com | www.wantersolutions.com</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="text-xs font-mono font-bold bg-slate-100 text-slate-700 px-2 py-1 rounded border border-slate-200">INT'L MOU & SLA</span>
                        <p class="text-xs font-mono text-slate-500 mt-2" id="prevDocNum">INT-001/MOU-WS/IX/2026</p>
                    </div>
                </div>

                <!-- Judul Dokumen -->
                <div class="text-center mb-6">
                    <h2 class="text-base font-bold uppercase underline tracking-wide text-slate-900">MEMORANDUM OF UNDERSTANDING & SERVICE LEVEL AGREEMENT</h2>
                </div>

                <!-- Isi Perjanjian -->
                <div class="space-y-4 text-xs text-slate-700 leading-relaxed">
                    <p>This Agreement is made on this day between <strong>Wanter Solutions (PT Onekspor Muda Sejahtera)</strong> ("Service Provider") and <strong id="prevClientName">[Client Company Name]</strong> represented by <span id="prevClientPic">[Representative Name]</span> ("Client").</p>

                    <div class="space-y-1.5">
                        <h3 class="font-bold text-slate-900 uppercase">1. Scope of Work</h3>
                        <p>The Service Provider agrees to deliver the following services: <strong id="prevProjectName">[Project Name]</strong> in accordance with agreed technical specifications.</p>
                    </div>

                    <div class="space-y-1.5">
                        <h3 class="font-bold text-slate-900 uppercase">2. Payment Terms & Currency</h3>
                        <ul class="list-disc pl-4 space-y-1">
                            <li>All amounts billed and payments made shall be in <strong id="prevCurrency" class="text-sky-700">USD</strong>.</li>
                            <li>A deposit payment of 50% is required prior to project kickoff.</li>
                            <li>The remaining 50% balance shall be paid upon User Acceptance Testing (UAT) completion and prior to production environment access delivery.</li>
                            <li>Payment channel: <strong id="prevPayMethod">SWIFT Wire Transfer (BRI)</strong>. All intermediary bank charges and transfer fees shall be borne by the Client.</li>
                        </ul>
                    </div>

                    <div class="space-y-1.5">
                        <h3 class="font-bold text-slate-900 uppercase">3. Service Level Agreement (SLA) & Warranty</h3>
                        <ul class="list-disc pl-4 space-y-1">
                            <li><strong>Bug Guarantee Period:</strong> <span id="prevWarranty">30</span> calendar days starting from system Go-Live date.</li>
                            <li><strong>Critical Incident Response Time:</strong> Maximum <span id="prevResponse">4</span> business hours for critical system breakdowns.</li>
                        </ul>
                    </div>

                    <div class="space-y-1.5">
                        <h3 class="font-bold text-slate-900 uppercase">4. Non-Disclosure & Intellectual Property</h3>
                        <p>Both parties agree to protect proprietary data and source code credentials. Full Intellectual Property (IP) rights shall transfer to the Client upon receipt of full payment.</p>
                    </div>
                </div>

                <!-- Tanda Tangan -->
                <div class="grid grid-cols-2 gap-8 mt-12 pt-6 border-t border-slate-200 text-center text-xs">
                    <div>
                        <p class="text-slate-500 mb-12">Service Provider,<br><strong>Wanter Solutions</strong></p>
                        <p class="font-bold border-b border-slate-400 inline-block pb-1 px-4">Dendi Setiawan.S.Kom</p>
                    </div>
                    <div>
                        <p class="text-slate-500 mb-12">Client Representative,<br><strong id="prevSignClient">[Client Company]</strong></p>
                        <p class="font-bold border-b border-slate-400 inline-block pb-1 px-4" id="prevSignPic">[Representative Name]</p>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <script>
        function updatePreview() {
            document.getElementById('prevDocNum').innerText = document.getElementById('docNum').value;
            document.getElementById('prevCurrency').innerText = document.getElementById('currencySelect').value;
            document.getElementById('prevPayMethod').innerText = document.getElementById('payMethodSelect').value;
            
            document.getElementById('prevClientName').innerText = document.getElementById('clientName').value || '[Client Company Name]';
            document.getElementById('prevClientPic').innerText = document.getElementById('clientPic').value || '[Representative Name]';
            document.getElementById('prevProjectName').innerText = document.getElementById('projectName').value || '[Project Name]';
            document.getElementById('prevWarranty').innerText = document.getElementById('warrantyDays').value;
            document.getElementById('prevResponse').innerText = document.getElementById('responseTime').value;
            
            document.getElementById('prevSignClient').innerText = document.getElementById('clientName').value || '[Client Company Name]';
            document.getElementById('prevSignPic').innerText = document.getElementById('clientPic').value || '[Representative Name]';
        }
    </script>
</body>
</html>