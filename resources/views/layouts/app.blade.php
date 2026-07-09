<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ROAR & RUMBLE PLAY AREA - @yield('title', 'Dashboard')</title>
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <meta name="description" content="Roar & Rumble Play Area dashboard to manage customers, sessions, play packages, billing, and reports in one place.">
    <meta name="description" content="Manage customers, play sessions, packages, billing, and reports efficiently with the Roar & Rumble Play Area dashboard.">

    <!-- Optional modern -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <!-- @vite(['resources/css/app.css', 'resources/js/app.js']) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!--dropdown search-->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        [data-menu-panel] {
            transition: max-height 0.3s ease-in-out, opacity 0.3s ease-in-out;
            max-height: 1000px;
            opacity: 1;
            overflow: hidden;
        }
        [data-menu-panel].hidden-accordion {
            max-height: 0;
            opacity: 0;
            margin-top: 0 !important;
            padding-top: 0 !important;
        }

        nav::-webkit-scrollbar {
            display: none;
        }

        nav {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        
        .select2-container {
            width: 100% !important;
        }
        
        .select2-container .select2-selection--single {
            height: 56px !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 0.5rem !important;
            padding: 0 12px !important;
            display: flex !important;
            align-items: center !important;
            background: #fff;
        }
        
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 46px !important;
            color: #1e293b;
            padding-left: 0 !important;
        }
        
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 46px !important;
            right: 10px !important;
        }
        
        .select2-container--default.select2-container--focus .select2-selection--single {
            border-color: #2563eb !important;
            box-shadow: 0 0 0 3px rgba(37,99,235,.15);
        }
        
        .select2-dropdown {
            border-radius: 8px !important;
            border: 1px solid #cbd5e1 !important;
            max-height: 360px !important;
            overflow-y: auto !important;
        }
        
        .select2-search__field {
            border-radius: 6px !important;
            padding: 8px !important;
            font-size: 15px !important;
        }
        .select2-results__option {
            padding: 12px !important;
            font-size: 15px !important;
            color: #1f2937 !important;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-900 antialiased">

@php
    $mainLinkClass = 'flex items-center justify-between w-full px-4 py-3 rounded-lg transition-all duration-200 group font-medium text-sm';
    $mainActiveClass = 'bg-blue-600 text-white shadow-lg shadow-blue-900/20';
    $mainInactiveClass = 'text-slate-400 hover:bg-slate-800 hover:text-white';
    $subLinkClass = 'flex items-center pl-11 pr-4 py-2.5 text-sm font-normal rounded-md transition-colors duration-200';
    $subActiveClass = 'bg-blue-500/10 text-blue-400 border-l-4 border-blue-500';
    $subInactiveClass = 'text-slate-400 hover:text-slate-200 border-l-4 border-transparent hover:bg-slate-800/50';
    $playAreaOpen = request()->routeIs('customer.*', 'package.*', 'session.*', 'loyalty.*');
    $sessionMenuActive = request()->routeIs('session.index', 'session.create', 'session.extra');
    $accountsOpen = request()->routeIs('invoice.*', 'payment.*', 'credit-note.*', 'debit-note.*', 'expense.*','billing.*');
    $pantryOpen = request()->routeIs('product.*','order.*','sales.*');
    $shipmentsOpen = request()->routeIs('shipment.*', 'container.*', 'cargo-detail.*');
    $ageReportsTypes = ['above_2','below_2','adults'];
    $ageReportsOpen = request()->routeIs('agereport') || (request()->routeIs('report.index') && in_array(request()->query('type'), $ageReportsTypes));
    $reportsOpen = request()->routeIs('report.customers', 'report.sales', 'report.accounts') || (request()->routeIs('report.index') && ! $ageReportsOpen);
    $qrScannerMenuActive = request()->routeIs('session.qr.scanner');
    $adminOpen = request()->routeIs('staff.*', 'admin.*', 'logs.*');
@endphp

<div class="flex min-h-screen bg-slate-50">
    <!-- Desktop Sidebar -->
    <aside class="hidden md:flex w-64 flex-col bg-slate-900 text-white fixed h-full z-30 shadow-2xl">
        <div class="h-32 flex items-center px-6 border-b border-slate-800 bg-slate-900/50 backdrop-blur-md sticky top-0 z-20">
            <div class="w-26 h-24 bg-amber-50 rounded-lg flex items-center justify-center mr-3 shadow-blue-500/100 shadow-lg">
                <img src="{{ asset('storage/logo/logo.png') }}" alt="logo">
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto py-6 px-3 space-y-6">
            <a href="{{ route('dashboard.index') }}"
               class="{{ $mainLinkClass }} {{ request()->routeIs('dashboard.*') ? $mainActiveClass : $mainInactiveClass }}">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-3 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    Dashboard
                </div>
            </a>

            <!-- Play Area -->
            <div class="space-y-1">
                <div class="px-4 text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Play Area</div>
                <div data-menu-group>
                    <button type="button"
                            class="{{ $mainLinkClass }} {{ $playAreaOpen ? $mainActiveClass : $mainInactiveClass }}"
                            data-menu-toggle aria-expanded="{{ $playAreaOpen ? 'true' : 'false' }}">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-3 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.48 3.499a.75.75 0 011.04 0l2.04 1.958 2.82-.398a.75.75 0 01.83.83l-.398 2.82 1.958 2.04a.75.75 0 010 1.04l-1.958 2.04.398 2.82a.75.75 0 01-.83.83l-2.82-.398-2.04 1.958a.75.75 0 01-1.04 0l-2.04-1.958-2.82.398a.75.75 0 01-.83-.83l.398-2.82-1.958-2.04a.75.75 0 010-1.04l1.958-2.04-.398-2.82a.75.75 0 01.83-.83l2.82.398 2.04-1.958z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-3-3v6" />
                            </svg>
                            Play Management
                        </div>
                        <svg class="w-4 h-4 transform transition-transform duration-200 {{ $playAreaOpen ? 'rotate-180' : '' }}" data-menu-arrow fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    

                    <div class="mt-1 space-y-0.5 {{ $playAreaOpen ? '' : 'hidden-accordion' }}" data-menu-panel>
                        <a href="{{ route('customer.index') }}" class="{{ $subLinkClass }} {{ request()->routeIs('customer.*') ? $subActiveClass : $subInactiveClass }}">
                            Add Customer & Billing
                        </a>
                        <a href="{{ route('package.index') }}" class="{{ $subLinkClass }} {{ request()->routeIs('package.*') ? $subActiveClass : $subInactiveClass }}">
                            Play Packages
                        </a>
                        <a href="{{ route('session.index') }}" class="{{ $subLinkClass }} {{ $sessionMenuActive ? $subActiveClass : $subInactiveClass }}">
                            Sessions
                        </a>
                        <a href="{{ route('session.engine') }}" class="{{ $subLinkClass }} {{ request()->routeIs('session.engine') ? $subActiveClass : $subInactiveClass }}">
                            Time Engine
                        </a>
                        <a href="{{ route('loyalty.index') }}" class="{{ $subLinkClass }} {{ request()->routeIs('loyalty.*') ? $subActiveClass : $subInactiveClass }}">
                            Loyalty Points
                        </a>
                        <a href="{{ route('session.qr.scanner') }}" class="{{ $subLinkClass }} {{ $qrScannerMenuActive ? $subActiveClass : $subInactiveClass }}">
                            QR Scanner
                        </a>
                    </div>
                </div>
            </div>

            <!-- Pantry -->
            <div class="space-y-1">
                <div class="px-4 text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">
                    Pantry
                </div>
                <div data-menu-group>
                    <button type="button" class="{{ $mainLinkClass }} {{ $pantryOpen ? $mainActiveClass : $mainInactiveClass }}" data-menu-toggle aria-expanded="{{ $pantryOpen ? 'true' : 'false' }}">
                        <div class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-3 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 3v8m0 0c-1.657 0-3-1.343-3-3V3m3 8c1.657 0 3-1.343 3-3V3m5 0v18m0-18c2 2 3 5 3 8s-1 6-3 8" />
                            </svg>
                            Pantry Management
                        </div>
                        <svg class="w-4 h-4 transform transition-transform duration-200 {{ $pantryOpen ? 'rotate-180' : '' }}" data-menu-arrow fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div class="mt-1 space-y-0.5 {{ $pantryOpen ? '' : 'hidden-accordion' }}" data-menu-panel>
                        <a href="{{ route('product.index') }}" class="{{ $subLinkClass }} {{ request()->routeIs('product.*') ? $subActiveClass : $subInactiveClass }}">
                            Pantry Products
                        </a>
                        <a href="{{ route('order.index') }}" class="{{ $subLinkClass }} {{ request()->routeIs('order.*') ? $subActiveClass : $subInactiveClass }}">
                            Food Orders
                        </a>
                        <a href="{{ route('sales.index') }}" class="{{ $subLinkClass }} {{ request()->routeIs('sales.*') ? $subActiveClass : $subInactiveClass }}">
                            Sales Report
                        </a>
                    </div>
                </div>
            </div>

            <!-- Finance -->
            <div class="space-y-1">
                <div class="px-4 text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Finance</div>
                <div data-menu-group>
                    <button type="button"
                            class="{{ $mainLinkClass }} {{ $accountsOpen ? $mainActiveClass : $mainInactiveClass }}"
                            data-menu-toggle aria-expanded="{{ $accountsOpen ? 'true' : 'false' }}">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-3 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Accounts
                        </div>
                        <svg class="w-4 h-4 transform transition-transform duration-200 {{ $accountsOpen ? 'rotate-180' : '' }}" data-menu-arrow fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div class="mt-1 space-y-0.5 {{ $accountsOpen ? '' : 'hidden-accordion' }}" data-menu-panel>
                        <a href="{{ route('billing.index') }}" class="{{ $subLinkClass }} {{ request()->routeIs('billing.*') ? $subActiveClass : $subInactiveClass }}">
                            Invoices
                        </a>
                    </div>
                </div>
            </div>

            <!-- Admin -->
            <div class="space-y-1">
                <div class="px-4 text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Admin</div>
                <div data-menu-group>
                    <button type="button"
                            class="{{ $mainLinkClass }} {{ $adminOpen ? $mainActiveClass : $mainInactiveClass }}"
                            data-menu-toggle aria-expanded="{{ $adminOpen ? 'true' : 'false' }}">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-3 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m4-4a4 4 0 100-8 4 4 0 000 8zm6 0a3 3 0 100-6 3 3 0 000 6z" />
                            </svg>
                            Admin
                        </div>
                        <svg class="w-4 h-4 transform transition-transform duration-200 {{ $adminOpen ? 'rotate-180' : '' }}" data-menu-arrow fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div class="mt-1 space-y-0.5 {{ $adminOpen ? '' : 'hidden-accordion' }}" data-menu-panel>
                        <a href="{{ route('staff.index') }}" class="{{ $subLinkClass }} {{ request()->routeIs('staff.*') ? $subActiveClass : $subInactiveClass }}">
                            Staff Management
                        </a>
                        <a href="{{ route('logs.staff') }}" class="{{ $subLinkClass }} {{ request()->routeIs('logs.*') ? $subActiveClass : $subInactiveClass }}">
                            Staff Login Logs
                        </a>
                        <a href="{{ route('admin.profile') }}" class="{{ $subLinkClass }} {{ request()->routeIs('admin.*') ? $subActiveClass : $subInactiveClass }}">
                            Admin Profile
                        </a>
                    </div>
                </div>
            </div>

            <!-- Reports -->
            <div class="space-y-1">
                <div class="px-4 text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Reports</div>
                <div data-menu-group>
                    <button type="button"
                            class="{{ $mainLinkClass }} {{ $reportsOpen ? $mainActiveClass : $mainInactiveClass }}"
                            data-menu-toggle aria-expanded="{{ $reportsOpen ? 'true' : 'false' }}">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-3 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6m4 6V7m4 10v-4M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            Reports
                        </div>
                        <svg class="w-4 h-4 transform transition-transform duration-200 {{ $reportsOpen ? 'rotate-180' : '' }}" data-menu-arrow fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div class="mt-1 space-y-0.5 {{ $reportsOpen ? '' : 'hidden-accordion' }}" data-menu-panel>
                        <a href="{{ route('report.customers') }}" class="{{ $subLinkClass }} {{ request()->routeIs('report.customers', 'report.index') ? $subActiveClass : $subInactiveClass }}">
                            Customer Reports
                        </a>
                        <a href="{{ route('report.sales') }}" class="{{ $subLinkClass }} {{ request()->routeIs('report.sales') ? $subActiveClass : $subInactiveClass }}">
                            Sales Reports
                        </a>
                        <a href="{{ route('report.accounts') }}" class="{{ $subLinkClass }} {{ request()->routeIs('report.accounts') ? $subActiveClass : $subInactiveClass }}">
                            Accounts Reports
                        </a>
                    </div>
                </div>
            </div>

            <div class="space-y-1">
                <div data-menu-group>
                    <button type="button"
                            class="{{ $mainLinkClass }} {{ $ageReportsOpen ? $mainActiveClass : $mainInactiveClass }}"
                            data-menu-toggle aria-expanded="{{ $ageReportsOpen ? 'true' : 'false' }}">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-3 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Age Reports
                        </div>
                        <svg class="w-4 h-4 transform transition-transform duration-200 {{ $ageReportsOpen ? 'rotate-180' : '' }}" data-menu-arrow fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div class="mt-1 space-y-0.5 {{ $ageReportsOpen ? '' : 'hidden-accordion' }}" data-menu-panel>
                        <a href="{{ route('agereport') }}" class="{{ $subLinkClass }} {{ request()->routeIs('agereport') ? $subActiveClass : $subInactiveClass }}">
                            Age Report
                        </a>
                    </div>
                </div>
            </div>
        </nav>
        <div class="p-4 border-t border-slate-800">
             <div class="text-xs text-slate-500 text-center">&copy; 2026 ROAR & RUMBLE PLAY AREA</div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col md:ml-64 min-w-0">
        <header class="bg-white border-b border-slate-200 sticky top-0 z-20 shadow-sm">
            <div class="flex items-center justify-between px-4 sm:px-6 lg:px-8 h-16">
                <div class="flex items-center">
                    <button class="md:hidden p-2 rounded-md text-slate-400 hover:bg-slate-100" onclick="toggleMobileMenu()">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <div class="ml-2 md:ml-0">
                        <h1 class="text-xl font-bold text-slate-800 tracking-tight">@yield('title', 'Dashboard')</h1>
                    </div>
                </div>

                <div class="flex items-center space-x-4 sm:space-x-6">
                    <div class="hidden sm:block relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>
                        <input type="text" class="block w-48 lg:w-64 pl-10 pr-3 py-1.5 border border-slate-200 rounded-full leading-5 bg-slate-50 text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition duration-150 ease-in-out" placeholder="Search (Ctrl + /)">
                    </div>

                    <button class="relative p-2 rounded-full text-slate-400 hover:bg-slate-100 hover:text-slate-500 transition-colors">
                        <span class="absolute top-2 right-2 block h-2 w-2 rounded-full bg-red-500 ring-2 ring-white"></span>
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                    </button>

                    <div class="relative" data-profile-menu>
                        <button type="button" class="flex items-center gap-3 focus:outline-none" data-profile-toggle aria-expanded="false">
                            @if (auth()->user()->profileImageUrl())
                                <img src="{{ auth()->user()->profileImageUrl() }}" alt="{{ auth()->user()->name }}" class="h-10 w-10 rounded-full object-cover ring-2 ring-white shadow-sm border border-slate-200">
                            @else
                                <div class="h-10 w-10 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold text-sm shadow-sm ring-2 ring-white">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                            @endif
                            <div class="hidden lg:block text-left">
                                <div class="text-sm font-bold text-slate-900 leading-none">{{ auth()->user()->name }}</div>
                                <div class="text-xs text-blue-600 font-medium uppercase tracking-wider mt-1">{{ auth()->user()->role }}</div>
                            </div>
                            <svg class="h-4 w-4 text-slate-400 hidden lg:block" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div class="absolute right-0 z-50 mt-3 w-80 origin-top-right transform rounded-xl border border-slate-100 bg-white py-2 shadow-2xl ring-1 ring-black ring-opacity-5 focus:outline-none hidden transition-opacity duration-200" data-profile-panel role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1">
                            <div class="px-4 py-3 border-b border-slate-100 bg-slate-50/50 rounded-t-xl">
                                <p class="text-xs text-slate-500 uppercase tracking-wide font-semibold">Signed in as</p>
                                <p class="text-sm font-bold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-slate-500 truncate">{{ auth()->user()->email }}</p>
                            </div>
                            <div class="py-1">
                                <a href="{{ route('admin.profile') }}" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-blue-50 hover:text-blue-700 transition-colors flex items-center">
                                    <svg class="mr-3 h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                    My Profile
                                </a>
                            </div>
                            <div class="border-t border-slate-100 pt-1">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left block px-4 py-2.5 text-sm font-medium text-red-600 hover:bg-red-50 transition-colors flex items-center">
                                        <svg class="mr-3 h-4 w-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                                        Sign out
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <nav id="mobile-menu" class="hidden md:hidden fixed inset-0 z-50 bg-black/50">
                <div class="w-72 h-full bg-slate-900 text-white overflow-y-auto shadow-2xl">
                    <div class="h-16 flex items-center justify-between px-4 border-b border-slate-800">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center mr-3">
                                <img src="{{ asset('storage/logo/logo.png') }}" alt="logo" class="w-8 h-8 object-contain">
                            </div>
                            <span class="font-bold text-sm">
                                ROAR & RUMBLE
                            </span>
                        </div>

                        <button type="button" class="p-2 rounded-lg hover:bg-slate-800" onclick="toggleMobileMenu()">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="py-6 px-3 space-y-6">
                        <a href="{{ route('dashboard.index') }}" class="{{ $mainLinkClass }} {{ request()->routeIs('dashboard.*') ? $mainActiveClass : $mainInactiveClass }}">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-3 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                </svg>
                                Dashboard
                            </div>
                        </a>

                        <div data-menu-group>
                            <button type="button" class="{{ $mainLinkClass }} {{ $playAreaOpen ? $mainActiveClass : $mainInactiveClass }}"
                                data-menu-toggle aria-expanded="{{ $playAreaOpen ? 'true' : 'false' }}">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-3 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.48 3.499a.75.75 0 011.04 0l2.04 1.958 2.82-.398a.75.75 0 01.83.83l-.398 2.82 1.958 2.04a.75.75 0 010 1.04l-1.958 2.04.398 2.82a.75.75 0 01-.83.83l-2.82-.398-2.04 1.958a.75.75 0 01-1.04 0l-2.04-1.958-2.82.398a.75.75 0 01-.83-.83l.398-2.82-1.958-2.04a.75.75 0 010-1.04l1.958-2.04-.398-2.82a.75.75 0 01.83-.83l2.82.398 2.04-1.958z" />
                                    </svg>
                                    Play Management
                                </div>
                                <svg class="w-4 h-4 transform transition-transform duration-200 {{ $playAreaOpen ? 'rotate-180' : '' }}" data-menu-arrow fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div class="mt-1 space-y-0.5 {{ $playAreaOpen ? '' : 'hidden-accordion' }}" data-menu-panel>
                                <a href="{{ route('customer.index') }}" class="{{ $subLinkClass }} {{ request()->routeIs('customer.*') ? $subActiveClass : $subInactiveClass }}">
                                    Add Customer & Billing
                                </a>
                                <a href="{{ route('package.index') }}" class="{{ $subLinkClass }} {{ request()->routeIs('package.*') ? $subActiveClass : $subInactiveClass }}">
                                    Play Packages
                                </a>
                                <a href="{{ route('session.index') }}" class="{{ $subLinkClass }} {{ $sessionMenuActive ? $subActiveClass : $subInactiveClass }}">
                                    Sessions
                                </a>
                                <a href="{{ route('session.engine') }}" class="{{ $subLinkClass }} {{ request()->routeIs('session.engine') ? $subActiveClass : $subInactiveClass }}">
                                    Time Engine
                                </a>
                                <a href="{{ route('loyalty.index') }}" class="{{ $subLinkClass }} {{ request()->routeIs('loyalty.*') ? $subActiveClass : $subInactiveClass }}">
                                    Loyalty Points
                                </a>
                                <a href="{{ route('session.qr.scanner') }}" class="{{ $subLinkClass }} {{ $qrScannerMenuActive ? $subActiveClass : $subInactiveClass }}">
                                    QR Scanner
                                </a>
                            </div>
                        </div>

                        <div data-menu-group>
                            <button type="button" class="{{ $mainLinkClass }} {{ $pantryOpen ? $mainActiveClass : $mainInactiveClass }}"
                                data-menu-toggle aria-expanded="{{ $pantryOpen ? 'true' : 'false' }}">
                                <div class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-3 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 3v8m0 0c-1.657 0-3-1.343-3-3V3m3 8c1.657 0 3-1.343 3-3V3m5 0v18m0-18c2 2 3 5 3 8s-1 6-3 8" />
                                    </svg>
                                    Pantry Management
                                </div>
                                <svg class="w-4 h-4 transform transition-transform duration-200 {{ $pantryOpen ? 'rotate-180' : '' }}" data-menu-arrow fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div class="mt-1 space-y-0.5 {{ $pantryOpen ? '' : 'hidden-accordion' }}" data-menu-panel>
                                <a href="{{ route('product.index') }}" class="{{ $subLinkClass }} {{ request()->routeIs('product.*') ? $subActiveClass : $subInactiveClass }}">
                                    Pantry Products
                                </a>
                                <a href="{{ route('order.index') }}" class="{{ $subLinkClass }} {{ request()->routeIs('order.*') ? $subActiveClass : $subInactiveClass }}">
                                    Food Orders
                                </a>
                                <a href="{{ route('sales.index') }}" class="{{ $subLinkClass }} {{ request()->routeIs('sales.*') ? $subActiveClass : $subInactiveClass }}">
                                    Sales Report
                                </a>
                            </div>
                        </div>

                        <div data-menu-group>
                            <button type="button" class="{{ $mainLinkClass }} {{ $accountsOpen ? $mainActiveClass : $mainInactiveClass }}"
                                data-menu-toggle aria-expanded="{{ $accountsOpen ? 'true' : 'false' }}">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-3 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Accounts
                                </div>
                                <svg class="w-4 h-4 transform transition-transform duration-200 {{ $accountsOpen ? 'rotate-180' : '' }}" data-menu-arrow fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div class="mt-1 space-y-0.5 {{ $accountsOpen ? '' : 'hidden-accordion' }}" data-menu-panel>
                                <a href="{{ route('billing.index') }}" class="{{ $subLinkClass }} {{ request()->routeIs('billing.*') ? $subActiveClass : $subInactiveClass }}">
                                    Invoices
                                </a>
                            </div>
                        </div>

                        <div data-menu-group>
                            <button type="button" class="{{ $mainLinkClass }} {{ $adminOpen ? $mainActiveClass : $mainInactiveClass }}"
                                data-menu-toggle aria-expanded="{{ $adminOpen ? 'true' : 'false' }}">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-3 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m4-4a4 4 0 100-8 4 4 0 000 8zm6 0a3 3 0 100-6 3 3 0 000 6z" />
                                    </svg>
                                    Admin
                                </div>
                                <svg class="w-4 h-4 transform transition-transform duration-200 {{ $adminOpen ? 'rotate-180' : '' }}" data-menu-arrow fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div class="mt-1 space-y-0.5 {{ $adminOpen ? '' : 'hidden-accordion' }}" data-menu-panel>
                                <a href="{{ route('staff.index') }}" class="{{ $subLinkClass }} {{ request()->routeIs('staff.*') ? $subActiveClass : $subInactiveClass }}">
                                    Staff Management
                                </a>
                                <a href="{{ route('logs.staff') }}" class="{{ $subLinkClass }} {{ request()->routeIs('logs.*') ? $subActiveClass : $subInactiveClass }}">
                                    Staff Login Logs
                                </a>
                                <a href="{{ route('admin.profile') }}" class="{{ $subLinkClass }} {{ request()->routeIs('admin.*') ? $subActiveClass : $subInactiveClass }}">
                                    Admin Profile
                                </a>
                            </div>
                        </div>

                        <!-- Reports -->
                        <div data-menu-group>
                            <button type="button" class="{{ $mainLinkClass }} {{ $reportsOpen ? $mainActiveClass : $mainInactiveClass }}"
                                data-menu-toggle aria-expanded="{{ $reportsOpen ? 'true' : 'false' }}">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-3 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6m4 6V7m4 10v-4M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                    </svg>
                                    Reports
                                </div>
                                <svg class="w-4 h-4 transform transition-transform duration-200 {{ $reportsOpen ? 'rotate-180' : '' }}" data-menu-arrow fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div class="mt-1 space-y-0.5 {{ $reportsOpen ? '' : 'hidden-accordion' }}" data-menu-panel>
                                <a href="{{ route('report.customers') }}" class="{{ $subLinkClass }} {{ request()->routeIs('report.customers', 'report.index') ? $subActiveClass : $subInactiveClass }}">
                                    Customer Reports
                                </a>
                                <a href="{{ route('report.sales') }}" class="{{ $subLinkClass }} {{ request()->routeIs('report.sales') ? $subActiveClass : $subInactiveClass }}">
                                    Sales Reports
                                </a>
                                <a href="{{ route('report.accounts') }}" class="{{ $subLinkClass }} {{ request()->routeIs('report.accounts') ? $subActiveClass : $subInactiveClass }}">
                                    Accounts Reports
                                </a>
                            </div>
                        </div>

                        <div data-menu-group>
                            <button type="button" class="{{ $mainLinkClass }} {{ $ageReportsOpen ? $mainActiveClass : $mainInactiveClass }}"
                                data-menu-toggle aria-expanded="{{ $ageReportsOpen ? 'true' : 'false' }}">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-3 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    Age Reports
                                </div>
                                <svg class="w-4 h-4 transform transition-transform duration-200 {{ $ageReportsOpen ? 'rotate-180' : '' }}" data-menu-arrow fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div class="mt-1 space-y-0.5 {{ $ageReportsOpen ? '' : 'hidden-accordion' }}" data-menu-panel>
                                <a href="{{ route('agereport') }}" class="{{ $subLinkClass }} {{ request()->routeIs('agereport') ? $subActiveClass : $subInactiveClass }}">
                                    Age Report
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
        </header>
        <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3200,
            timerProgressBar: true
        });
        window.AppToast = Toast;

        @if(session('success'))
            Toast.fire({
                icon: 'success',
                title: @json(session('success'))
            });
        @elseif(session('status'))
            Toast.fire({
                icon: 'success',
                title: @json(session('status'))
            });
        @endif

        @if(session('error'))
            Toast.fire({
                icon: 'error',
                title: @json(session('error'))
            });
        @elseif($errors->any())
            Toast.fire({
                icon: 'error',
                title: @json($errors->first())
            });
        @endif

        document.querySelectorAll('[data-menu-group]').forEach(function (group) {
            const toggle = group.querySelector('[data-menu-toggle]');
            const panel = group.querySelector('[data-menu-panel]');
            const arrow = group.querySelector('[data-menu-arrow]');

            if (!toggle || !panel || !arrow) return;

            toggle.addEventListener('click', function () {
                const isOpen = toggle.getAttribute('aria-expanded') === 'true';
                toggle.setAttribute('aria-expanded', String(!isOpen));

                if (isOpen) {
                    panel.classList.add('hidden-accordion');
                    panel.classList.remove('block');
                } else {
                    panel.classList.remove('hidden-accordion');
                    panel.classList.add('block');
                }

                arrow.classList.toggle('rotate-180', !isOpen);
            });
        });

        document.querySelectorAll('[data-profile-menu]').forEach(function (menu) {
            const toggle = menu.querySelector('[data-profile-toggle]');
            const panel = menu.querySelector('[data-profile-panel]');

            if (!toggle || !panel) return;

            toggle.addEventListener('click', function (event) {
                event.stopPropagation();
                const isHidden = panel.classList.contains('hidden');

                document.querySelectorAll('[data-profile-panel]').forEach(p => p.classList.add('hidden'));

                panel.classList.toggle('hidden', !isHidden);
                toggle.setAttribute('aria-expanded', String(isHidden));
            });

            document.addEventListener('click', function (event) {
                if (!menu.contains(event.target)) {
                    panel.classList.add('hidden');
                    toggle.setAttribute('aria-expanded', 'false');
                }
            });
        });

        document.querySelectorAll('form').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (form.dataset.swalConfirmed === 'true') {
                    form.dataset.swalConfirmed = '';
                    showSubmittingAlert(form);
                    return;
                }

                if (form.querySelector('input[name="_method"][value="DELETE"]')) {
                    event.preventDefault();
                    Swal.fire({
                        title: form.dataset.confirmTitle || 'Delete this record?',
                        text: form.dataset.confirmText || 'This action cannot be undone.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc2626',
                        cancelButtonColor: '#64748b',
                        confirmButtonText: 'Yes, delete',
                        cancelButtonText: 'Cancel'
                    }).then(result => {
                        if (result.isConfirmed) {
                            form.dataset.swalConfirmed = 'true';
                            form.requestSubmit();
                        }
                    });
                    return;
                }

                showSubmittingAlert(form);
            });
        });

        document.querySelectorAll('[data-confirm]').forEach(function (link) {
            link.addEventListener('click', function (event) {
                event.preventDefault();
                Swal.fire({
                    title: link.dataset.confirmTitle || link.dataset.confirm || 'Are you sure?',
                    text: link.dataset.confirmText || '',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: link.dataset.confirmButton || 'Yes, continue',
                    cancelButtonText: 'Cancel'
                }).then(result => {
                    if (result.isConfirmed) {
                        window.location.href = link.href;
                    }
                });
            });
        });

        function showSubmittingAlert(form) {
            const method = form.querySelector('input[name="_method"]')?.value || form.method || 'POST';
            const isDelete = method.toUpperCase() === 'DELETE';
            const isUpdate = ['PUT', 'PATCH'].includes(method.toUpperCase());

            Swal.fire({
                title: isDelete ? 'Deleting...' : (isUpdate ? 'Updating...' : 'Submitting...'),
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => Swal.showLoading()
            });
        }
    });

    function toggleMobileMenu()
    {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
        document.body.classList.toggle('overflow-hidden');
    }

    document.getElementById('mobile-menu')
        ?.addEventListener('click', function(e) {
            if (e.target.id === 'mobile-menu') {
                toggleMobileMenu();
            }
        });
</script>
</body>
</html>