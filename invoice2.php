<?php
session_start();
include 'koneksi.php';

// Proteksi Halaman Admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$admin_name = $_SESSION['admin_name'] ?? $_SESSION['admin_username'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>International Invoice - WanterSolutions</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        wire: '#0284c7',
                        ink: '#0f172a',
                        slate: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                            600: '#475569',
                            800: '#1e293b',
                            900: '#0f172a',
                        }
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            background-image: 
                radial-gradient(at 0% 0%, rgba(2, 132, 199, 0.05) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(2, 132, 199, 0.03) 0px, transparent 50%),
                linear-gradient(to right, rgba(226, 232, 240, 0.5) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(226, 232, 240, 0.5) 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 32px 32px, 32px 32px;
        }
        .font-mono { font-family: 'JetBrains Mono', monospace; }

        @media print {
            aside, header, .no-print { display: none !important; }
            main { padding: 0 !important; overflow: visible !important; }
            body { background: white !important; }
            .print-container { border: none !important; box-shadow: none !important; }
            .print-border-none { border: none !important; }
        }
    </style>
</head>
<body class="h-full flex text-slate-800 antialiased">

    <!-- Sidebar -->
    <aside class="w-64 bg-white/80 backdrop-blur-md flex flex-col justify-between p-6 border-r border-slate-200/80 shrink-0 no-print">
        <div>
            <!-- Logo Brand Sidebar -->
            <div class="flex items-center gap-3 mb-10">
                <img src="img/logo3.PNG" alt="WanterSolutions Logo" class="w-9 h-9 object-contain">
                <span class="font-extrabold text-lg tracking-tight text-slate-900">Wanter<span class="text-wire">Solutions</span></span>
            </div>

            <!-- Navigation Menu -->
            <nav class="space-y-1.5">
                <a href="admin.php#hero" class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:text-slate-900 hover:bg-slate-100/70 rounded-2xl font-medium text-sm transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Hero Section
                </a>
                <a href="admin.php#fitur" class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:text-slate-900 hover:bg-slate-100/70 rounded-2xl font-medium text-sm transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
                    Kelola Layanan
                </a>
                <a href="admin.php#users" class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:text-slate-900 hover:bg-slate-100/70 rounded-2xl font-medium text-sm transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    Akses Admin / User
                </a>
                <a href="invoice.php" class="flex items-center gap-3 px-4 py-3 bg-sky-50 text-wire rounded-2xl font-semibold text-sm transition-all border border-sky-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Kelola Invoice
                </a>
            </nav>
        </div>

        <div class="pt-6 border-t border-slate-100 space-y-3 no-print">
            <a href="logout.php" onclick="return confirm('Apakah Anda yakin ingin keluar?');" 
               class="flex items-center gap-2.5 px-3 py-2.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 rounded-xl transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                Keluar (Logout)
            </a>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-1 overflow-y-auto">
        <!-- Header TopBar -->
        <header class="bg-white/80 backdrop-blur-md border-b border-slate-200/80 px-8 py-4 sticky top-0 z-10 flex justify-between items-center no-print">
            <div>
                <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Create International Invoice</h1>
                <p class="text-xs text-slate-500 mt-0.5">Official Billing Generator WanterSolutions</p>
            </div>
            <div class="flex items-center gap-3">
                <!-- Currency Selector -->
                <div class="flex items-center gap-2 bg-slate-100 p-1.5 rounded-2xl border border-slate-200">
                    <span class="text-xs font-semibold text-slate-500 pl-2">Currency:</span>
                    <select id="currencySelect" onchange="calculateTotal()" class="bg-white border border-slate-200 text-slate-800 text-xs font-bold rounded-xl px-3 py-1.5 focus:outline-none focus:border-wire">
                        <option value="USD" data-symbol="$">USD ($) - US Dollar</option>
                        <option value="SAR" data-symbol="﷼">SAR (﷼) - Saudi Riyal</option>
                        <option value="KWD" data-symbol="KD">KWD (KD) - Kuwaiti Dinar</option>
                        <option value="EUR" data-symbol="€">EUR (€) - Euro</option>
                        <option value="IDR" data-symbol="Rp">IDR (Rp) - Indonesian Rupiah</option>
                    </select>
                </div>

                <button onclick="window.print()" class="bg-slate-900 hover:bg-slate-800 text-white px-4 py-2.5 rounded-2xl text-xs font-semibold transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Print / Save PDF
                </button>
            </div>
        </header>

        <!-- Container Invoice -->
        <div class="p-8 max-w-4xl mx-auto">
            <div class="relative bg-white rounded-3xl border border-slate-200/80 p-8 shadow-sm print-container space-y-8 overflow-hidden">
                
                <!-- Watermark Samar Background -->
                <div class="absolute inset-0 flex items-center justify-center pointer-events-none z-0">
                    <img src="img/logo3.PNG" alt="Watermark" class="w-96 h-auto object-contain opacity-10">
                </div>

                <!-- Content Wrapper agar posisi berada di atas Watermark -->
                <div class="relative z-10 space-y-8">

                    <!-- Invoice Header -->
                    <div class="flex justify-between items-start pb-6 border-b border-slate-100">
                        <div>
                            <div class="flex items-center gap-2.5 mb-2">
                                <img src="img/logo3.PNG" alt="WanterSolutions Logo Header" class="h-9 w-auto object-contain">
                                <span class="font-extrabold text-lg text-slate-900">Wanter<span class="text-wire">Solutions</span></span>
                            </div>
                            <p class="text-xs text-slate-500 leading-relaxed">
                                IT Consulting & Software Engineering<br>
                                Email: finance@wantersolutions.com
                            </p>
                        </div>
                        <div class="text-right">
                            <span class="text-xs font-mono font-bold text-wire bg-sky-50 px-3 py-1 rounded-full uppercase tracking-wider">INVOICE</span>
                            <div class="mt-3">
                                <label class="block text-[10px] font-mono text-slate-400">INVOICE NO.</label>
                                <input type="text" value="INV-<?php echo date('Ymd-His'); ?>" class="text-sm font-mono font-bold text-slate-900 text-right bg-transparent border-b border-dashed border-slate-300 focus:outline-none focus:border-wire">
                            </div>
                        </div>
                    </div>

                    <!-- Detail Pelanggan & Tanggal -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pb-6 border-b border-slate-100">
                        <div class="space-y-3">
                            <h3 class="text-xs font-bold text-slate-400 font-mono uppercase tracking-wider">Billed To:</h3>
                            <input type="text" placeholder="Client / Company Name" class="w-full text-sm font-bold text-slate-900 bg-slate-50/80 border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:border-wire">
                            <textarea rows="2" placeholder="Client Address / Country..." class="w-full text-xs text-slate-600 bg-slate-50/80 border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:border-wire"></textarea>
                        </div>
                        <div class="space-y-3 md:text-right">
                            <h3 class="text-xs font-bold text-slate-400 font-mono uppercase tracking-wider">Invoice Details:</h3>
                            <div class="grid grid-cols-2 gap-2 text-xs">
                                <span class="text-slate-500 text-left md:text-right font-medium">Issue Date:</span>
                                <input type="date" value="<?php echo date('Y-m-d'); ?>" class="bg-slate-50/80 border border-slate-200 rounded-lg px-2 py-1 font-mono text-xs">
                                
                                <span class="text-slate-500 text-left md:text-right font-medium">Due Date:</span>
                                <input type="date" value="<?php echo date('Y-m-d', strtotime('+7 days')); ?>" class="bg-slate-50/80 border border-slate-200 rounded-lg px-2 py-1 font-mono text-xs">
                            </div>
                        </div>
                    </div>

                    <!-- Item Layanan / Produk -->
                    <div>
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="font-mono text-slate-400 border-b border-slate-200 uppercase">
                                    <th class="pb-3 font-semibold">Service Description</th>
                                    <th class="pb-3 font-semibold w-20 text-center">Qty</th>
                                    <th class="pb-3 font-semibold w-36 text-right">Price (<span class="currency-label">USD</span>)</th>
                                    <th class="pb-3 font-semibold w-36 text-right">Total (<span class="currency-label">USD</span>)</th>
                                    <th class="pb-3 font-semibold w-10 text-center no-print"></th>
                                </tr>
                            </thead>
                            <tbody id="invoiceItems" class="divide-y divide-slate-100">
                                <tr>
                                    <td class="py-3">
                                        <input type="text" placeholder="Service / Project Name" class="w-full font-semibold text-slate-800 bg-transparent focus:outline-none border-b border-transparent focus:border-wire">
                                    </td>
                                    <td class="py-3">
                                        <input type="number" value="1" min="1" oninput="calculateTotal()" class="qty-input w-full text-center bg-slate-50/80 border border-slate-200 rounded-lg py-1 font-mono">
                                    </td>
                                    <td class="py-3">
                                        <input type="number" value="0" step="any" oninput="calculateTotal()" class="price-input w-full text-right bg-slate-50/80 border border-slate-200 rounded-lg py-1 font-mono">
                                    </td>
                                    <td class="py-3 text-right font-mono font-bold text-slate-900 item-total">
                                        $ 0.00
                                    </td>
                                    <td class="py-3 text-center no-print">
                                        <button type="button" onclick="removeRow(this)" class="text-rose-400 hover:text-rose-600 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <button type="button" onclick="addItemRow()" class="mt-4 no-print text-xs font-semibold text-wire hover:text-sky-600 flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Add Item Line
                        </button>
                    </div>

                    <!-- Summary Total -->
                    <div class="flex justify-end pt-6 border-t border-slate-100">
                        <div class="w-72 space-y-2 text-xs font-medium">
                            <div class="flex justify-between text-slate-500">
                                <span>Subtotal:</span>
                                <span id="subtotalVal" class="font-mono font-semibold text-slate-800">$ 0.00</span>
                            </div>
                            <div class="flex justify-between text-slate-500 items-center">
                                <div class="flex items-center gap-1.5">
                                    <span>Tax / VAT (<input type="number" id="taxPercent" value="11" oninput="calculateTotal()" class="w-10 bg-slate-50/80 border border-slate-200 rounded text-center py-0.5 font-mono text-[11px]">%):</span>
                                </div>
                                <input type="checkbox" id="taxCheckbox" onchange="calculateTotal()" class="rounded border-slate-300 text-wire focus:ring-wire">
                            </div>
                            <div class="flex justify-between text-sm font-extrabold text-slate-900 pt-2 border-t border-slate-200">
                                <span>Total Amount:</span>
                                <span id="grandTotalVal" class="font-mono text-wire">$ 0.00</span>
                            </div>
                        </div>
                    </div>

                    <!-- Footer / Catatan Pembayaran Internasional -->
                    <div class="pt-6 border-t border-slate-200 text-xs text-slate-600 space-y-4">
    <div class="flex items-center justify-between">
        <h3 class="font-bold text-slate-900 text-sm tracking-tight flex items-center gap-2">
            <svg class="w-4 h-4 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            Payment Instructions
        </h3>
        <span class="text-[10px] font-mono uppercase bg-slate-100 text-slate-600 px-2 py-0.5 rounded-full font-medium">Multiple Options</span>
    </div>

    <!-- Grid Method Payment -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
        
        <!-- 1. Direct Bank Transfer (BCA / SWIFT) -->
        <div class="p-3.5 bg-slate-50 border border-slate-200/80 rounded-2xl flex flex-col justify-between hover:border-sky-300 transition-colors">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <span class="font-bold text-slate-800 text-[11px] uppercase tracking-wider">Bank Transfer</span>
                    <!-- Badge / Logo BCA Simple SVG -->
                    <span class="text-[10px] font-extrabold text-blue-700 bg-blue-50 px-1.5 py-0.5 rounded border border-blue-200">BCA</span>
                </div>
                <div class="font-mono text-[11px] space-y-1 text-slate-700">
                    <p class="text-[10px] text-slate-400 font-sans">Bank Name:</p>
                    <p class="font-semibold text-slate-900">Bank Central Asia (BCA)</p>
                    
                    <p class="text-[10px] text-slate-400 font-sans pt-1">Account Name:</p>
                    <p class="font-medium text-slate-800">Dendi Setiawan</p>
                    
                    <p class="text-[10px] text-slate-400 font-sans pt-1">Account Number:</p>
                    <p class="font-bold text-sky-600 text-xs tracking-wide">3372174631</p>

                    <p class="text-[10px] text-slate-400 font-sans pt-1">SWIFT / BIC Code:</p>
                    <p class="font-medium text-slate-700">CENAIDJAXXX</p>
                </div>
            </div>
            <p class="text-[9px] text-slate-400 mt-3 border-t border-slate-200/60 pt-2">Best for Local IDR & SWIFT Wire Transfers</p>
        </div>

        <!-- 2. Wise Payment -->
<!-- Opsi Wise Payment di Invoice -->
<div class="p-3.5 bg-slate-50 border border-slate-200/80 rounded-2xl flex flex-col justify-between hover:border-emerald-300 transition-colors">
    <div>
        <div class="flex items-center justify-between mb-2">
            <span class="font-bold text-slate-800 text-[11px] uppercase tracking-wider">Wise Transfer</span>
            <span class="text-[10px] font-extrabold text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded border border-emerald-200">WISE</span>
        </div>
        <div class="font-mono text-[11px] space-y-1 text-slate-700">
            <p class="text-[10px] text-slate-400 font-sans">Registered Wise Email:</p>
            <!-- MASUKKAN EMAIL AKUN WISE ANDA DI SINI -->
            <p class="font-bold text-emerald-600 text-xs tracking-wide">dendisetiawan2505@gmail.com</p>

            <p class="text-[10px] text-slate-400 font-sans pt-1">Account Holder Name:</p>
            <p class="font-semibold text-slate-900">PT ONEKSPOR MUDA SEJAHTERA</p>
        </div>
    </div>
    <p class="text-[9px] text-slate-400 mt-3 border-t border-slate-200/60 pt-2">Pay directly via Wise app/web using the email above</p>
</div>
        <!-- 3. PayPal Payment -->
        <div class="p-3.5 bg-slate-50 border border-slate-200/80 rounded-2xl flex flex-col justify-between hover:border-indigo-300 transition-colors">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <span class="font-bold text-slate-800 text-[11px] uppercase tracking-wider">PayPal</span>
                    <!-- Logo / Badge PayPal -->
                    <span class="text-[10px] font-extrabold text-indigo-600 bg-indigo-50 px-1.5 py-0.5 rounded border border-indigo-200">PAYPAL</span>
                </div>
                <div class="font-mono text-[11px] space-y-1 text-slate-700">
                    <p class="text-[10px] text-slate-400 font-sans">PayPal Email:</p>
                    <p class="font-semibold text-slate-900 truncate">dendisetiawan2505@gmail.com</p>
                    
                </div>
            </div>
            <p class="text-[9px] text-slate-400 mt-3 border-t border-slate-200/60 pt-2">Credit Card / Debit Card accepted via PayPal</p>
        </div>

    </div>

    <!-- Footnote & Terms -->
    <div class="pt-2 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 text-[10px] text-slate-400 italic">
        <p>Thank you for working with WanterSolutions. All bank charges & transfer fees are to be borne by the remitter.</p>
        <p class="font-mono not-italic text-slate-500 font-medium whitespace-nowrap">Currency: USD / IDR</p>
    </div>
</div>

                </div><!-- End Content Wrapper -->

            </div>
        </div>
    </main>

    <!-- Script Penghitung Otomatis dengan Format Mata Uang -->
    <script>
        function getSelectedCurrency() {
            let select = document.getElementById('currencySelect');
            let selectedOption = select.options[select.selectedIndex];
            return {
                code: select.value,
                symbol: selectedOption.getAttribute('data-symbol')
            };
        }

        function formatMoney(amount, currencyCode) {
            if (currencyCode === 'IDR') {
                return amount.toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
            } else {
                return amount.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            }
        }

        function calculateTotal() {
            let currency = getSelectedCurrency();
            
            // Update teks label mata uang di header tabel
            document.querySelectorAll('.currency-label').forEach(el => {
                el.innerText = currency.code;
            });

            let rows = document.querySelectorAll('#invoiceItems tr');
            let subtotal = 0;

            rows.forEach(row => {
                let qty = parseFloat(row.querySelector('.qty-input').value) || 0;
                let price = parseFloat(row.querySelector('.price-input').value) || 0;
                let total = qty * price;

                row.querySelector('.item-total').innerText = currency.symbol + ' ' + formatMoney(total, currency.code);
                subtotal += total;
            });

            document.getElementById('subtotalVal').innerText = currency.symbol + ' ' + formatMoney(subtotal, currency.code);

            let taxPercent = parseFloat(document.getElementById('taxPercent').value) || 0;
            let tax = document.getElementById('taxCheckbox').checked ? (subtotal * (taxPercent / 100)) : 0;
            let grandTotal = subtotal + tax;

            document.getElementById('grandTotalVal').innerText = currency.symbol + ' ' + formatMoney(grandTotal, currency.code);
        }

        function addItemRow() {
            let currency = getSelectedCurrency();
            let tbody = document.getElementById('invoiceItems');
            let tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="py-3">
                    <input type="text" placeholder="Service / Project Name" class="w-full font-semibold text-slate-800 bg-transparent focus:outline-none border-b border-transparent focus:border-wire">
                </td>
                <td class="py-3">
                    <input type="number" value="1" min="1" oninput="calculateTotal()" class="qty-input w-full text-center bg-slate-50/80 border border-slate-200 rounded-lg py-1 font-mono">
                </td>
                <td class="py-3">
                    <input type="number" value="0" step="any" oninput="calculateTotal()" class="price-input w-full text-right bg-slate-50/80 border border-slate-200 rounded-lg py-1 font-mono">
                </td>
                <td class="py-3 text-right font-mono font-bold text-slate-900 item-total">
                    ${currency.symbol} 0.00
                </td>
                <td class="py-3 text-center no-print">
                    <button type="button" onclick="removeRow(this)" class="text-rose-400 hover:text-rose-600 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </td>
            `;
            tbody.appendChild(tr);
            calculateTotal();
        }

        function removeRow(btn) {
            let row = btn.closest('tr');
            let tbody = document.getElementById('invoiceItems');
            if (tbody.querySelectorAll('tr').length > 1) {
                row.remove();
                calculateTotal();
            } else {
                alert('Invoice must contain at least one row.');
            }
        }

        // Jalankan hitung otomatis saat halaman pertama kali dimuat
        document.addEventListener('DOMContentLoaded', calculateTotal);
    </script>
</body>
</html>