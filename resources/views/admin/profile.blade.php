@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="space-y-6">
    @if (session('status'))
    <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
        {{ session('status') }}
    </div>
    @endif

    @if ($errors->any())
    <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
        {{ $errors->first() }}
    </div>
    @endif

    <div class="grid gap-6 xl:grid-cols-[1.1fr_0.9fr]">
        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-6 flex items-center gap-4">
                @if ($user->profileImageUrl())
                <img src="{{ $user->profileImageUrl() }}" alt="{{ $user->name }}"
                    class="h-20 w-20 rounded-2xl object-cover ring-4 ring-sky-100">
                @else
                <div
                    class="flex h-20 w-20 items-center justify-center rounded-2xl bg-sky-100 text-2xl font-semibold text-sky-700">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                @endif

                <div>
                    <h2 class="text-xl font-semibold text-slate-900">{{ $user->name }}</h2>
                    <p class="text-sm text-slate-500">{{ $user->email }}</p>
                    <p
                        class="mt-2 inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-slate-600">
                        {{ $user->role }}
                    </p>
                </div>
            </div>

            <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data"
                class="grid gap-5 md:grid-cols-2">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="mb-2 block text-sm font-medium text-slate-700">Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}"
                        class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                        required>
                </div>

                <div>
                    <label for="email" class="mb-2 block text-sm font-medium text-slate-700">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}"
                        class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                        required>
                </div>

                <div>
                    <label for="mobile" class="mb-2 block text-sm font-medium text-slate-700">Mobile No</label>
                    <input id="mobile" name="mobile" type="number" value="{{ old('mobile', $user->mobile) }}"
                        class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                        required>
                </div>

                <div>
                    <label for="status" class="mb-2 block text-sm font-medium text-slate-700">Account Status</label>
                    <select id="status" name="status"
                        class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100">
                        <option value="">Select Status</option>
                        <option value="1" {{ old('status', (string) $user->status) === '1' ? 'selected' : '' }}>Active
                        </option>
                        <option value="0" {{ old('status', (string) $user->status) === '0' ? 'selected' : '' }}>Inactive
                        </option>
                    </select>
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-medium text-slate-700">New Password</label>
                    <input id="password" name="password" type="password"
                        class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                        placeholder="Leave blank to keep current password">
                </div>

                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-medium text-slate-700">Confirm
                        Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password"
                        class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                        placeholder="Re-enter new password">
                </div>

                <div class="md:col-span-2">
                    <label for="profile_image" class="mb-2 block text-sm font-medium text-slate-700">Profile Image</label>
                    <label for="profile_image" class="group flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 px-5 py-6 text-center transition hover:border-sky-400 hover:bg-sky-50">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-white text-sky-600 shadow-sm ring-1 ring-slate-200 transition group-hover:ring-sky-200">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 16V4m0 0l-4 4m4-4l4 4M4 16.5V18a2 2 0 002 2h12a2 2 0 002-2v-1.5" />
                            </svg>
                        </span>
                        <span class="mt-3 text-sm font-semibold text-slate-800">Choose profile image</span>
                        <span id="profile_image_name" class="mt-1 text-xs text-slate-500">JPG, PNG or WEBP up to 2MB</span>
                    </label>
                    <input id="profile_image" name="profile_image" type="file" accept=".jpg,.jpeg,.png,.webp" class="sr-only" data-file-name-target="profile_image_name">
                </div>

                <div class="md:col-span-2">
                    <button type="submit"
                        class="inline-flex items-center justify-center rounded-2xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-700">
                        Update Profile
                    </button>
                </div>
            </form>
        </section>

        <section class="space-y-6">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold text-slate-900">Add Extra Admin</h3>
                <p class="mt-2 text-sm text-slate-500">Create another admin account for your dashboard.</p>

                <form action="{{ route('admin.store') }}" method="POST" enctype="multipart/form-data"
                    class="mt-6 grid gap-4">
                    @csrf

                    <input name="name" type="text" value="{{ old('name') }}"
                        class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                        placeholder="Admin name" required>
                    <input name="email" type="email" value="{{ old('email') }}"
                        class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                        placeholder="admin@example.com" required>
                    <input name="mobile" type="number" value="{{ old('mobile') }}"
                        class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                        placeholder="Mobile number" required>

                    <select name="status"
                        class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100">
                        <option value="">Select Status</option>
                        <option value="1" {{ old('status', '1' )==='1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('status')==='0' ? 'selected' : '' }}>Inactive</option>
                    </select>

                    <input name="password" type="password"
                        class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                        placeholder="Password" required>
                    <input name="password_confirmation" type="password"
                        class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                        placeholder="Confirm password" required>
                    <div>
                        <label for="new_admin_profile_image" class="group flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 px-5 py-5 text-center transition hover:border-sky-400 hover:bg-sky-50">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-white text-sky-600 shadow-sm ring-1 ring-slate-200">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 16V4m0 0l-4 4m4-4l4 4M4 16.5V18a2 2 0 002 2h12a2 2 0 002-2v-1.5" />
                                </svg>
                            </span>
                            <span class="mt-2 text-sm font-semibold text-slate-800">Upload admin photo</span>
                            <span id="new_admin_profile_image_name" class="mt-1 text-xs text-slate-500">JPG, PNG or WEBP</span>
                        </label>
                        <input id="new_admin_profile_image" name="profile_image" type="file" accept=".jpg,.jpeg,.png,.webp" class="sr-only" data-file-name-target="new_admin_profile_image_name">
                    </div>

                    <button type="submit"
                        class="inline-flex items-center justify-center rounded-2xl bg-sky-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-700">
                        Add Admin
                    </button>
                </form>
            </div>
        </section>

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-slate-900">Admin Accounts</h3>
            <div class="mt-4 space-y-3">
                @foreach ($admins as $admin)
                <div class="flex items-center justify-between rounded-2xl border border-slate-200 px-4 py-3">
                    <div class="flex items-center gap-3">
                        @if ($admin->profileImageUrl())
                        <img src="{{ $admin->profileImageUrl() }}" alt="{{ $admin->name }}"
                            class="h-11 w-11 rounded-full object-cover">
                        @else
                        <div
                            class="flex h-11 w-11 items-center justify-center rounded-full bg-slate-100 text-sm font-semibold text-slate-700">
                            {{ strtoupper(substr($admin->name, 0, 1)) }}
                        </div>
                        @endif
                        <div>
                            <div class="font-medium text-slate-900">{{ $admin->name }}</div>
                            <div class="text-sm text-slate-500">{{ $admin->email }}</div>
                        </div>
                    </div>
                    <span
                        class="rounded-full px-3 py-1 text-xs font-semibold {{ (string) $admin->status === '1' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                        {{ (string) $admin->status === '1' ? 'Active' : 'Inactive' }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-file-name-target]').forEach(function (input) {
        input.addEventListener('change', function () {
            const target = document.getElementById(this.dataset.fileNameTarget);
            if (!target) return;

            target.textContent = this.files && this.files.length
                ? this.files[0].name
                : 'JPG, PNG or WEBP';
        });
    });
});
</script>
@endpush
