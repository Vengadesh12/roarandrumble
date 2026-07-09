<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Staff - @yield('title', 'Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        
        #sidebar {
            transition: transform 0.3s ease-in-out;
        }
    </style>
</head>
<body class="bg-slate-50 font-sans text-slate-900 antialiased overflow-hidden">

@php($staff = auth('staff')->user())
<div class="flex h-screen">
    <div id="mobileBackdrop" class="fixed inset-0 bg-slate-900/50 z-20 hidden lg:hidden transition-opacity opacity-0" onclick="toggleSidebar()"></div>
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-30 w-64 bg-white border-r border-slate-200 transform -translate-x-full lg:translate-x-0 lg:static lg:inset-auto flex flex-col h-full shadow-lg lg:shadow-none">
        
        <div class="flex items-center h-16 px-6 border-b border-slate-100 shrink-0">
            <div class="w-8 h-8 bg-blue-700 rounded-lg flex items-center justify-center text-white mr-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
            <span class="text-lg font-bold text-slate-950 tracking-tight">Roar & Rumble</span>
        </div>

        <nav class="flex-1 overflow-y-auto py-6 px-3 space-y-1">
            <a href="{{ route('staff.dashboard') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg group {{ request()->routeIs('staff.dashboard') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <svg class="mr-3 h-5 w-5 {{ request()->routeIs('staff.dashboard') ? 'text-blue-700' : 'text-slate-400 group-hover:text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard
            </a>

            <a href="{{ route('staff.customer.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg group {{ request()->routeIs('staff.customer.index') || request()->routeIs('staff.customer.create') || request()->routeIs('staff.customer.store') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <svg class="mr-3 h-5 w-5 {{ request()->routeIs('staff.customer.*') ? 'text-blue-700' : 'text-slate-400 group-hover:text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                Customer Create
            </a>

            <a href="{{ route('staff.session.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg group {{ request()->routeIs('staff.session.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <svg class="mr-3 h-5 w-5 {{ request()->routeIs('staff.session.*') ? 'text-blue-700' : 'text-slate-400 group-hover:text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Sessions
            </a>

            <a href="{{ route('staff.customer.scanner') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg group {{ request()->routeIs('staff.customer.scanner') || request()->routeIs('staff.scan.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <svg class="mr-3 h-5 w-5 {{ request()->routeIs('staff.customer.scanner') || request()->routeIs('staff.scan.*') ? 'text-blue-700' : 'text-slate-400 group-hover:text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7V5a1 1 0 011-1h2M20 7V5a1 1 0 00-1-1h-2M4 17v2a1 1 0 001 1h2M20 17v2a1 1 0 01-1 1h-2M7 12h10"></path>
                </svg>
                QR Scanner
            </a>
        </nav>

        <div class="p-4 border-t border-slate-200 bg-slate-50/50">
            <form method="POST" action="{{ route('staff.logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center px-4 py-2 border border-slate-300 shadow-sm text-sm font-medium rounded-lg text-slate-700 bg-white hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition-colors">
                    <svg class="mr-2 -ml-1 h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Sign Out
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        <header class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-4 sm:px-6 lg:px-8 shrink-0 z-10">
            <div class="flex items-center">
                <button type="button" onclick="toggleSidebar()" class="mr-4 text-slate-400 hover:text-slate-600 focus:outline-none lg:hidden">
                    <span class="sr-only">Open sidebar</span>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                
                <h1 class="text-xl font-bold text-slate-800 hidden sm:block truncate">@yield('title', 'Dashboard')</h1>
            </div>

            <div class="flex items-center gap-4">
                <div class="flex flex-col items-end mr-2">
                    <span class="text-sm font-bold text-slate-900">{{ $staff->name ?? 'Staff Member' }}</span>
                    <span class="text-xs text-slate-500 uppercase tracking-wide font-semibold">Staff Access</span>
                </div>
                
                <div class="h-9 w-9 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold text-sm border border-blue-200">
                    {{ substr($staff->name ?? 'S', 0, 1) }}
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-auto p-4 sm:p-6 lg:p-8">
            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('mobileBackdrop');
        
        if (sidebar.classList.contains('-translate-x-full')) {
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
            setTimeout(() => {
                backdrop.classList.remove('opacity-0');
            }, 10);
        } else {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('opacity-0');
            setTimeout(() => {
                backdrop.classList.add('hidden');
            }, 300);
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3200,
            timerProgressBar: true
        });

        @if(session('success'))
            Toast.fire({ icon: 'success', title: @json(session('success')) });
        @endif

        @if(session('error'))
            Toast.fire({ icon: 'error', title: @json(session('error')) });
        @elseif($errors->any())
            Toast.fire({ icon: 'error', title: @json($errors->first()) });
        @endif

        document.querySelectorAll('form').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (form.dataset.swalConfirmed === 'true') {
                    form.dataset.swalConfirmed = '';
                    Swal.fire({ title: 'Submitting...', allowOutsideClick: false, allowEscapeKey: false, didOpen: () => Swal.showLoading() });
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
                Swal.fire({ title: 'Submitting...', allowOutsideClick: false, allowEscapeKey: false, didOpen: () => Swal.showLoading() });
            });
        });
    });
</script>
</body>
</html>