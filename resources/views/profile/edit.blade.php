<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Edit Profil') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-950 min-h-screen text-gray-200">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Update Profile Information -->
            <div class="p-6 bg-gray-900 shadow-lg rounded-2xl border border-gray-800">
                <h3 class="text-lg font-medium text-pink-400 mb-4">Informasi Akun</h3>
                <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
                    @csrf
                    @method('patch')

                    <div>
                        <x-input-label for="name" :value="__('Nama Lengkap')" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full bg-gray-800 border-gray-700 text-gray-100"
                            :value="old('name', $user->name)" required autofocus autocomplete="name" />
                        <x-input-error class="mt-2" :messages="$errors->get('name')" />
                    </div>

                    <div>
                        <x-input-label for="email" :value="__('Alamat Email')" />
                        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full bg-gray-800 border-gray-700 text-gray-100"
                            :value="old('email', $user->email)" required autocomplete="username" />
                        <x-input-error class="mt-2" :messages="$errors->get('email')" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>
                            {{ __('Simpan Perubahan') }}
                        </x-primary-button>

                        @if (session('status') === 'profile-updated')
                            <p x-data="{ show: true }" x-show="show" x-transition
                                x-init="setTimeout(() => show = false, 2000)"
                                class="text-sm text-green-400">
                                {{ __('Tersimpan.') }}
                            </p>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Update Password -->
            <div class="p-6 bg-gray-900 shadow-lg rounded-2xl border border-gray-800">
                <h3 class="text-lg font-medium text-pink-400 mb-4">Ubah Password</h3>
                <form method="post" action="{{ route('password.update') }}" class="space-y-4">
                    @csrf
                    @method('put')

                    <div>
                        <x-input-label for="current_password" :value="__('Password Saat Ini')" />
                        <x-text-input id="current_password" name="current_password" type="password"
                            class="mt-1 block w-full bg-gray-800 border-gray-700 text-gray-100" autocomplete="current-password" />
                        <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="password" :value="__('Password Baru')" />
                        <x-text-input id="password" name="password" type="password"
                            class="mt-1 block w-full bg-gray-800 border-gray-700 text-gray-100" autocomplete="new-password" />
                        <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" />
                        <x-text-input id="password_confirmation" name="password_confirmation" type="password"
                            class="mt-1 block w-full bg-gray-800 border-gray-700 text-gray-100" autocomplete="new-password" />
                        <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>{{ __('Simpan Password') }}</x-primary-button>

                        @if (session('status') === 'password-updated')
                            <p x-data="{ show: true }" x-show="show" x-transition
                                x-init="setTimeout(() => show = false, 2000)"
                                class="text-sm text-green-400">
                                {{ __('Berhasil diperbarui.') }}
                            </p>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Delete Account -->
            <div class="p-6 bg-gray-900 shadow-lg rounded-2xl border border-gray-800">
                <h3 class="text-lg font-medium text-red-400 mb-4">Hapus Akun</h3>
                <p class="text-sm text-gray-400 mb-4">
                    Sekali akun dihapus, semua data akan hilang secara permanen. Pastikan kamu yakin, sayang 🥺
                </p>

                <x-danger-button
                    x-data=""
                    x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">
                    {{ __('Hapus Akun') }}
                </x-danger-button>
            </div>
        </div>
    </div>
</x-app-layout>
