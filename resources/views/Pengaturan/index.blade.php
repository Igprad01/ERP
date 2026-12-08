<x-layouts::tailadmin title="Pengaturan Akun">
    <div class="mb-6">
        <h1 class="text-xl font-bold text-gray-800 dark:text-white">Pengaturan Akun</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Kelola informasi dan keamanan akun Anda.</p>
    </div>

    @if (session('status'))
        <div
            class="mb-6 rounded-lg border border-success-500/30 bg-success-50 px-4 py-3 text-sm text-success-600 dark:bg-success-500/15 dark:text-success-500">
            {{ session('status') }}
        </div>
    @endif

    <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-3">
        <x-card-table>
            <h2
                class="border-b border-gray-200 pb-2 text-sm font-semibold uppercase text-gray-500 dark:border-gray-700 dark:text-gray-400">
                Informasi Akun
            </h2>

            <div class="mt-4 flex items-center gap-3">
                <span
                    class="flex size-12 shrink-0 items-center justify-center rounded-full bg-brand-50 text-lg font-semibold text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                    {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                </span>
                <div class="min-w-0">
                    <p class="truncate font-medium text-gray-800 dark:text-white/90">{{ $user->name }}</p>
                    <p class="truncate text-sm text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
                </div>
            </div>

            <dl class="mt-4 divide-y divide-gray-100 text-sm dark:divide-gray-800">
                <div class="flex items-center justify-between gap-3 py-2.5">
                    <dt class="text-gray-500 dark:text-gray-400">Role</dt>
                    <dd class="font-medium text-gray-700 dark:text-gray-300">{{ $user->role?->name ?? '-' }}</dd>
                </div>
                <div class="flex items-center justify-between gap-3 py-2.5">
                    <dt class="text-gray-500 dark:text-gray-400">Status Email</dt>
                    <dd>
                        <span @class([
                            'inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium',
                            'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-500' => $user->email_verified_at !== null,
                            'bg-warning-50 text-warning-500 dark:bg-warning-500/15 dark:text-warning-500' => $user->email_verified_at === null,
                        ])>{{ $user->email_verified_at !== null ? 'Terverifikasi' : 'Belum diverifikasi' }}</span>
                    </dd>
                </div>
                <div class="flex items-center justify-between gap-3 py-2.5">
                    <dt class="text-gray-500 dark:text-gray-400">Bergabung</dt>
                    <dd class="font-medium text-gray-700 dark:text-gray-300">
                        {{ $user->created_at?->locale('id')->isoFormat('D MMMM Y') ?? '-' }}
                    </dd>
                </div>
            </dl>
        </x-card-table>

        <div class="space-y-6 xl:col-span-2">
            <x-card-table>
                <h2
                    class="border-b border-gray-200 pb-2 text-sm font-semibold uppercase text-gray-500 dark:border-gray-700 dark:text-gray-400">
                    Edit Informasi
                </h2>

                <form action="{{ route('profile.update') }}" method="POST" class="mt-4 space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name"
                            class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Nama</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                            maxlength="255" autocomplete="name" required
                            class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                        @error('name')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email"
                            class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                            maxlength="255" autocomplete="email" required
                            class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                        @error('email')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div
                        class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-4 sm:flex-row sm:justify-end dark:border-gray-800">
                        <button type="submit"
                            class="w-full cursor-pointer rounded-lg bg-brand-500 px-5 py-2.5 text-center text-sm font-medium text-white shadow-sm transition hover:bg-brand-600 sm:w-auto">
                            Simpan
                        </button>
                    </div>
                </form>
            </x-card-table>

            <x-card-table>
                <h2
                    class="border-b border-gray-200 pb-2 text-sm font-semibold uppercase text-gray-500 dark:border-gray-700 dark:text-gray-400">
                    Ganti Password
                </h2>

                <form action="{{ route('profile.password') }}" method="POST" class="mt-4 space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password"
                            class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Password
                            Saat Ini</label>
                        <input type="password" name="current_password" id="current_password"
                            autocomplete="current-password" required
                            class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                        @error('current_password')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password"
                            class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Password
                            Baru</label>
                        <input type="password" name="password" id="password" autocomplete="new-password" required
                            class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                        @error('password')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation"
                            class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Konfirmasi
                            Password Baru</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                            autocomplete="new-password" required
                            class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    </div>

                    <div
                        class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-4 sm:flex-row sm:justify-end dark:border-gray-800">
                        <button type="submit"
                            class="w-full cursor-pointer rounded-lg bg-brand-500 px-5 py-2.5 text-center text-sm font-medium text-white shadow-sm transition hover:bg-brand-600 sm:w-auto">
                            Simpan
                        </button>
                    </div>
                </form>
            </x-card-table>
        </div>
    </div>
</x-layouts::tailadmin>
