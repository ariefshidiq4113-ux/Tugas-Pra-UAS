<?php
// includes/header.php
// Parameter yang bisa diset sebelum include:
// $page_title - judul halaman
// $active_nav - menu yang aktif (untuk mahasiswa)
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? htmlspecialchars($page_title) . ' — ' : '' ?>Universitas Nusantara | PMB 2026</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    navy:  { DEFAULT: '#1a3668', 50: '#eef2f9', 100: '#d5dfef', 500: '#4a6fa5', 700: '#1e4080', 800: '#1a3668', 900: '#12254a' },
                    gold:  { DEFAULT: '#c9922a', 50: '#fdf6e8', 100: '#faeacc', 400: '#e6b85c', 500: '#d4a843', 600: '#c9922a', 700: '#b07a1e' },
                },
                fontFamily: {
                    display: ['Playfair Display', 'serif'],
                    body:    ['Poppins', 'sans-serif'],
                },
            }
        }
    }
    </script>

    <style>
        body { font-family: 'Poppins', sans-serif; }
        .font-display { font-family: 'Playfair Display', serif; }
        
        /* Sidebar & Topbar */
        .nav-link { @apply flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200; }
        .nav-link:hover { @apply bg-white/10 text-white; }
        .nav-link.active { @apply bg-gold text-navy-800 font-semibold; }
        
        /* Card */
        .card { @apply bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden; }
        
        /* Steps */
        .step-item.done .step-circle { background: #1a3668; color: white; border-color: #1a3668; }
        .step-item.active .step-circle { background: #c9922a; color: white; border-color: #c9922a; }
        .step-item.pending .step-circle { background: white; color: #9ca3af; border-color: #e5e7eb; }
        .step-item.done .step-line, .step-item.active .step-line { background: #1a3668; }
        .step-circle { @apply w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold border-2 transition-all; }
        
        /* Btn */
        .btn-primary { @apply bg-navy-800 hover:bg-navy-900 text-white font-semibold px-6 py-2.5 rounded-xl transition-all duration-200 shadow-md hover:shadow-lg; }
        .btn-gold { @apply bg-gold-600 hover:bg-gold-700 text-white font-semibold px-6 py-2.5 rounded-xl transition-all duration-200 shadow-md hover:shadow-lg; }
        .btn-outline { @apply border-2 border-navy-800 text-navy-800 hover:bg-navy-800 hover:text-white font-semibold px-6 py-2.5 rounded-xl transition-all duration-200; }
        
        /* Input */
        .form-input { @apply w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-navy-800 focus:border-navy-800 transition-all; }
        .form-label { @apply block text-sm font-semibold text-gray-700 mb-1.5; }
        
        /* Alert */
        .alert-success { @apply bg-green-50 border-l-4 border-green-500 text-green-800 p-4 rounded-r-xl mb-4; }
        .alert-error   { @apply bg-red-50 border-l-4 border-red-500 text-red-800 p-4 rounded-r-xl mb-4; }
        .alert-warning { @apply bg-yellow-50 border-l-4 border-yellow-500 text-yellow-800 p-4 rounded-r-xl mb-4; }
        .alert-info    { @apply bg-blue-50 border-l-4 border-blue-500 text-blue-800 p-4 rounded-r-xl mb-4; }
        
        /* Table */
        .table th { @apply px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider bg-gray-50; }
        .table td { @apply px-4 py-3 text-sm text-gray-700 border-t border-gray-100; }
        .table tr:hover td { @apply bg-gray-50; }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">