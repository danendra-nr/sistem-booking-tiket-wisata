@extends('layouts.app')

@section('title', 'Info Tempat Wisata – ' . $site_name)

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-900">Informasi Wisata</h2>
            <p class="text-slate-400 text-sm mt-0.5">Edit profil, kontak, dan jam operasional tempat wisata</p>
        </div>
        <div class="flex flex-wrap gap-2 w-full sm:w-auto">
            <a href="{{ route('admin.dashboard') }}" class="flex-1 sm:flex-initial text-center bg-white border border-slate-200 hover:bg-slate-50 text-slate-600 font-bold py-2 px-4 rounded-xl text-xs transition-colors">
                Kelola Booking
            </a>
            <a href="{{ route('admin.tickets') }}" class="flex-1 sm:flex-initial text-center bg-white border border-slate-200 hover:bg-slate-50 text-slate-600 font-bold py-2 px-4 rounded-xl text-xs transition-colors">
                Kelola Tiket
            </a>
            <a href="{{ route('admin.settings') }}" class="flex-1 sm:flex-initial text-center bg-blue-600 text-white font-bold py-2 px-4 rounded-xl text-xs shadow-sm">
                Info Wisata
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 p-6 md:p-8">
        <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
            @csrf
            @method('PATCH')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="tourist_spot_name" class="block text-sm font-bold text-slate-700 mb-1.5">Nama Tempat Wisata</label>
                    <input type="text" name="tourist_spot_name" id="tourist_spot_name" required
                        value="{{ old('tourist_spot_name', $settings['tourist_spot_name'] ?? '') }}"
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-400 bg-white transition-colors">
                </div>
                <div>
                    <label for="tourist_spot_hours" class="block text-sm font-bold text-slate-700 mb-1.5">Jam Operasional</label>
                    <input type="text" name="tourist_spot_hours" id="tourist_spot_hours" required
                        value="{{ old('tourist_spot_hours', $settings['tourist_spot_hours'] ?? '') }}"
                        placeholder="Contoh: Setiap Hari, 08:00 – 17:00 WIB"
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-400 bg-white placeholder-slate-300 transition-colors">
                </div>
            </div>

            <div>
                <label for="tourist_spot_description" class="block text-sm font-bold text-slate-700 mb-1.5">Deskripsi Singkat</label>
                <textarea name="tourist_spot_description" id="tourist_spot_description" rows="3" required
                    class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-400 bg-white transition-colors resize-none">{{ old('tourist_spot_description', $settings['tourist_spot_description'] ?? '') }}</textarea>
            </div>

            <div>
                <label for="tourist_spot_address" class="block text-sm font-bold text-slate-700 mb-1.5">Alamat Lengkap</label>
                <input type="text" name="tourist_spot_address" id="tourist_spot_address" required
                    value="{{ old('tourist_spot_address', $settings['tourist_spot_address'] ?? '') }}"
                    placeholder="Jl. ... No. ..., Kota, Provinsi"
                    class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-400 bg-white placeholder-slate-300 transition-colors">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label for="tourist_spot_phone" class="block text-sm font-bold text-slate-700 mb-1.5">Nomor Telepon</label>
                    <input type="text" name="tourist_spot_phone" id="tourist_spot_phone" required
                        value="{{ old('tourist_spot_phone', $settings['tourist_spot_phone'] ?? '') }}"
                        placeholder="08xxxxxxxxxx"
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-400 bg-white placeholder-slate-300 transition-colors">
                </div>
                <div>
                    <label for="tourist_spot_whatsapp" class="block text-sm font-bold text-slate-700 mb-1.5">WhatsApp <span class="font-normal text-slate-400">(Internasional)</span></label>
                    <input type="text" name="tourist_spot_whatsapp" id="tourist_spot_whatsapp"
                        value="{{ old('tourist_spot_whatsapp', $settings['tourist_spot_whatsapp'] ?? '') }}"
                        placeholder="628xxxxxxxxxx"
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-400 bg-white placeholder-slate-300 transition-colors">
                </div>
                <div>
                    <label for="tourist_spot_email" class="block text-sm font-bold text-slate-700 mb-1.5">Alamat Email</label>
                    <input type="email" name="tourist_spot_email" id="tourist_spot_email" required
                        value="{{ old('tourist_spot_email', $settings['tourist_spot_email'] ?? '') }}"
                        placeholder="info@wisata.com"
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-400 bg-white placeholder-slate-300 transition-colors">
                </div>
            </div>

            <div class="flex justify-end pt-2 border-t border-slate-100">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 active:scale-95 text-white font-extrabold py-2.5 px-6 rounded-xl text-sm transition-all duration-150 shadow-sm">
                    Perbarui Informasi Wisata
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
