<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Dashboard Pelanggan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-6">
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-2xl font-bold">
                    Selamat Datang, {{ auth()->user()->name }}!
                </h3>

                <p class="mt-2 text-gray-600">
                    Selamat menggunakan layanan RM CLEAN.
                </p>
            </div>
        </div>
    </div>
</x-app-layout>