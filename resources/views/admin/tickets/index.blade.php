@extends('layouts.app')

@section('title', 'Kelola Tiket – ' . $site_name)

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-900">Kelola Tiket</h2>
            <p class="text-slate-400 text-sm mt-0.5">Tambah, ubah, dan hapus jenis tiket yang tersedia</p>
        </div>
        <div class="flex flex-wrap gap-2 w-full sm:w-auto">
            <a href="{{ route('admin.dashboard') }}" class="flex-1 sm:flex-initial text-center bg-white border border-slate-200 hover:bg-slate-50 text-slate-600 font-bold py-2 px-4 rounded-xl text-xs transition-colors">
                Kelola Booking
            </a>
            <a href="{{ route('admin.tickets') }}" class="flex-1 sm:flex-initial text-center bg-blue-600 text-white font-bold py-2 px-4 rounded-xl text-xs shadow-sm">
                Kelola Tiket
            </a>
            <a href="{{ route('admin.settings') }}" class="flex-1 sm:flex-initial text-center bg-white border border-slate-200 hover:bg-slate-50 text-slate-600 font-bold py-2 px-4 rounded-xl text-xs transition-colors">
                Info Wisata
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

        <!-- Form Tambah Tiket -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-100 p-6 h-fit">
            <h3 class="font-extrabold text-slate-900 text-base mb-5">Tambah Tiket Baru</h3>
            <form action="{{ route('admin.tickets.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-bold text-slate-700 mb-1.5">Nama Tiket</label>
                    <input type="text" name="name" id="name" required
                        placeholder="Contoh: Tiket Reguler Akhir Pekan"
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-400 bg-white placeholder-slate-300 transition-colors">
                </div>
                <div>
                    <label for="price" class="block text-sm font-bold text-slate-700 mb-1.5">Harga (Rp)</label>
                    <input type="number" name="price" id="price" required min="0"
                        placeholder="Contoh: 35000"
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-400 bg-white placeholder-slate-300 transition-colors">
                </div>
                <div>
                    <label for="description" class="block text-sm font-bold text-slate-700 mb-1.5">Deskripsi</label>
                    <textarea name="description" id="description" rows="3"
                        placeholder="Informasi fasilitas dan ketentuan tiket..."
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-400 bg-white placeholder-slate-300 transition-colors resize-none"></textarea>
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" id="is_active" value="1" checked class="h-4 w-4 text-blue-600 border-slate-300 rounded focus:ring-blue-500">
                    <label for="is_active" class="text-sm font-bold text-slate-700">Aktif & Tampilkan di Website</label>
                </div>
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 active:scale-95 text-white font-bold py-2.5 px-4 rounded-xl text-sm transition-all duration-150 shadow-sm">
                    Simpan Tiket
                </button>
            </form>
        </div>

        <!-- Daftar Tiket -->
        <div class="lg:col-span-3 bg-white rounded-2xl border border-slate-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100">
                <h3 class="font-extrabold text-slate-900 text-base">Daftar Tiket Wisata</h3>
                <p class="text-xs text-slate-400 mt-0.5">{{ count($tickets) }} tiket terdaftar</p>
            </div>
            <div class="divide-y divide-slate-50">
                @forelse($tickets as $ticket)
                    <div class="px-6 py-5 hover:bg-slate-50/40 transition-colors">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex-grow">
                                <div class="flex items-center gap-2 mb-1">
                                    <h4 class="font-extrabold text-slate-900 text-sm">{{ $ticket->name }}</h4>
                                    @if($ticket->is_active)
                                        <span class="bg-emerald-50 text-emerald-700 text-[9px] font-extrabold px-2 py-0.5 rounded-full border border-emerald-100">Aktif</span>
                                    @else
                                        <span class="bg-slate-100 text-slate-400 text-[9px] font-extrabold px-2 py-0.5 rounded-full">Nonaktif</span>
                                    @endif
                                </div>
                                <p class="text-xs text-slate-400 leading-relaxed mb-2 max-w-xs">{{ $ticket->description }}</p>
                                <p class="text-base font-black text-blue-600">Rp {{ number_format($ticket->price, 0, ',', '.') }}</p>
                            </div>
                            <div class="flex flex-col gap-2 shrink-0">
                                <button onclick="toggleEditModal({{ json_encode($ticket) }})"
                                    class="text-center bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold py-1.5 px-3 rounded-lg text-xs transition-colors">
                                    Edit
                                </button>
                                <form action="{{ route('admin.tickets.delete', $ticket->id) }}" method="POST"
                                    onsubmit="return confirm('Hapus tiket ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full text-center bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold py-1.5 px-3 rounded-lg text-xs transition-colors border border-rose-100">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-12 text-center text-slate-400 font-medium text-sm">
                        Belum ada tiket yang dibuat.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Tiket -->
<div id="editModal" class="fixed inset-0 z-50 bg-slate-900/30 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6 relative border border-slate-100">
        <div class="flex items-center justify-between mb-5">
            <h3 class="font-extrabold text-slate-900 text-lg">Edit Tiket</h3>
            <button onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <form id="editForm" method="POST" class="space-y-4">
            @csrf
            @method('PATCH')
            <div>
                <label for="edit_name" class="block text-sm font-bold text-slate-700 mb-1.5">Nama Tiket</label>
                <input type="text" name="name" id="edit_name" required
                    class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-400 bg-white transition-colors">
            </div>
            <div>
                <label for="edit_price" class="block text-sm font-bold text-slate-700 mb-1.5">Harga (Rp)</label>
                <input type="number" name="price" id="edit_price" required min="0"
                    class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-400 bg-white transition-colors">
            </div>
            <div>
                <label for="edit_description" class="block text-sm font-bold text-slate-700 mb-1.5">Deskripsi</label>
                <textarea name="description" id="edit_description" rows="3"
                    class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-400 bg-white transition-colors resize-none"></textarea>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" id="edit_is_active" value="1" class="h-4 w-4 text-blue-600 border-slate-300 rounded focus:ring-blue-500">
                <label for="edit_is_active" class="text-sm font-bold text-slate-700">Aktif & Tampilkan di Website</label>
            </div>
            <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="closeEditModal()" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold py-2.5 px-4 rounded-xl text-xs transition-colors">
                    Batal
                </button>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-4 rounded-xl text-xs transition-colors shadow-sm">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleEditModal(ticket) {
        const modal = document.getElementById('editModal');
        const form = document.getElementById('editForm');
        form.action = `/admin/tickets/${ticket.id}`;
        document.getElementById('edit_name').value = ticket.name;
        document.getElementById('edit_price').value = Math.round(ticket.price);
        document.getElementById('edit_description').value = ticket.description || '';
        document.getElementById('edit_is_active').checked = !!ticket.is_active;
        modal.classList.remove('hidden');
    }
    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }
</script>
@endsection
