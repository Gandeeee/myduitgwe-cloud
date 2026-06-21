@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">

<div id="scroll-progress"></div>

<nav data-navbar class="fixed top-4 left-4 right-4 z-50 max-w-6xl mx-auto bg-white/85 backdrop-blur-xl border border-stone-200/80 rounded-2xl shadow-sm navbar-scroll">
    <div class="px-5 sm:px-6">
        <div class="flex items-center justify-between h-14">
            <div class="flex items-center gap-2.5">
                <a href="/" class="text-stone-400 hover:text-stone-600 transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
                    </svg>
                </a>
                <img src="{{ asset('img/logo_app.png') }}" alt="My Duit Gwe" class="w-7 h-7 rounded-lg">
                <span class="text-lg font-heading font-bold text-stone-800 tracking-tight">My Duit Gwe</span>
            </div>
            <span class="text-xs text-stone-400 font-medium bg-stone-100 px-2.5 py-1 rounded-lg">Dashboard</span>
        </div>
    </div>
</nav>

<main class="pt-24 pb-12 px-4 max-w-6xl mx-auto">
    @if(session('success'))
    <div id="flashMessage"
         class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-3.5 rounded-xl flex items-center gap-3 text-sm font-medium reveal">
        <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        {{ session('success') }}
    </div>
    @endif

    <div class="bg-gradient-to-br from-emerald-700 via-emerald-800 to-stone-900 rounded-2xl p-6 sm:p-8 text-white mb-8 relative overflow-hidden">
        <div class="absolute inset-0 pointer-events-none">
            <div class="blob w-64 h-64 bg-emerald-400/10 absolute -top-20 -right-20"></div>
            <div class="blob w-48 h-48 bg-amber-400/10 absolute -bottom-10 -left-10" style="animation-delay: -3s;"></div>
            <div class="dot-grid absolute inset-0 opacity-[0.04]"></div>
        </div>
        <div class="flex items-center justify-between flex-wrap gap-4 relative z-10">
            <div class="reveal">
                <div class="flex items-center gap-2 mb-2">
                    <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>
                    </svg>
                    <p class="text-emerald-200 text-sm font-medium">Total Pengeluaran Bulan {{ now()->format('F Y') }}</p>
                </div>
                <p class="text-3xl sm:text-4xl font-heading font-bold mt-1 tracking-tight">
                    Rp <span data-count-to="{{ $totalThisMonth }}">0</span>
                </p>
            </div>
            <button data-modal-toggle="createExpenseModal"
                    class="ripple-btn inline-flex items-center gap-2 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-500 hover:to-amber-600 text-white px-5 py-2.5 rounded-xl font-medium text-sm transition-all duration-200 btn-press cta-glow cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Tambah Pengeluaran
            </button>
        </div>
    </div>

    <div data-tab-group class="border-b border-stone-200 mb-6">
        <div class="flex gap-0 -mb-px">
            <button data-tab="expensesPanel"
                    class="px-5 py-3 text-sm font-medium border-b-2 text-emerald-600 border-emerald-600 transition-colors cursor-pointer">
                Pengeluaran
            </button>
            <button data-tab="categoriesPanel"
                    class="px-5 py-3 text-sm font-medium border-b-2 border-transparent text-stone-500 hover:text-stone-700 transition-colors cursor-pointer">
                Kategori
            </button>
        </div>
    </div>

    <div id="expensesPanel" data-tab-panel>
        @if($expenses->count() > 0)
        <div class="bg-white border border-stone-200/80 rounded-2xl overflow-hidden reveal">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-stone-50 text-stone-400 text-xs uppercase tracking-wider">
                            <th class="px-5 py-4 font-medium">Tanggal</th>
                            <th class="px-5 py-4 font-medium">Kategori</th>
                            <th class="px-5 py-4 font-medium">Keterangan</th>
                            <th class="px-5 py-4 font-medium text-right">Nominal</th>
                            <th class="px-5 py-4 font-medium text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach($expenses as $i => $expense)
                        <tr class="table-row-hover transition-colors reveal reveal-delay-{{ min($i + 1, 4) }}">
                            <td class="px-5 py-4 text-sm text-stone-600 whitespace-nowrap">
                                {{ $expense->date->format('d M Y') }}
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center gap-2 text-sm text-stone-700">
                                    <span class="w-6 h-6 rounded-md bg-emerald-100 text-emerald-700 text-[10px] font-bold flex items-center justify-center flex-shrink-0">
                                        {{ substr($expense->category->name, 0, 1) }}
                                    </span>
                                    {{ $expense->category->name }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-sm text-stone-500 max-w-[200px] truncate">
                                {{ $expense->description ?? '-' }}
                            </td>
                            <td class="px-5 py-4 text-sm font-semibold text-stone-900 text-right whitespace-nowrap font-heading">
                                Rp {{ number_format($expense->amount, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1">
                                    <button onclick="editExpense({{ $expense->id }}, '{{ $expense->category_id }}', '{{ $expense->amount }}', '{{ addslashes($expense->description ?? '') }}', '{{ $expense->date->format('Y-m-d') }}')"
                                            class="p-2 text-stone-400 hover:text-emerald-600 transition-colors duration-200 rounded-lg hover:bg-emerald-50 cursor-pointer"
                                            title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/>
                                        </svg>
                                    </button>
                                    <form action="{{ route('expenses.destroy', $expense) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Yakin hapus pengeluaran ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="p-2 text-stone-400 hover:text-red-500 transition-colors duration-200 rounded-lg hover:bg-red-50 cursor-pointer"
                                                title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($expenses->hasPages())
            <div class="px-5 py-4 border-t border-stone-100 bg-stone-50">
                {{ $expenses->onEachSide(1)->links() }}
            </div>
            @endif
        </div>
        @else
        <div class="bg-white border border-stone-200/80 rounded-2xl p-12 text-center card-hover cursor-pointer reveal">
            <div class="w-16 h-16 bg-stone-100 rounded-2xl flex items-center justify-center mx-auto mb-4 empty-state-icon">
                <svg class="w-8 h-8 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 9v.906a2.25 2.25 0 01-1.183 1.981l-6.478 3.488M2.25 9v.906a2.25 2.25 0 001.183 1.981l6.478 3.488m8.839 2.51l-4.66-2.51m0 0l-1.023-.55a2.25 2.25 0 00-2.134 0l-1.022.55m0 0l-4.661 2.51m16.5 1.615a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V8.844a2.25 2.25 0 011.183-1.981l7.5-4.039a2.25 2.25 0 012.134 0l7.5 4.039a2.25 2.25 0 011.183 1.98V19.5z"/>
                </svg>
            </div>
            <h3 class="text-lg font-heading font-semibold text-stone-700 mb-1">Belum Ada Pengeluaran</h3>
            <p class="text-stone-400 text-sm mb-6">Mulai catat pengeluaran pertamamu sekarang!</p>
            <button data-modal-toggle="createExpenseModal"
                    class="inline-flex items-center gap-2 bg-gradient-to-r from-amber-400 to-amber-500 text-white px-5 py-2.5 rounded-xl font-medium text-sm hover:from-amber-500 hover:to-amber-600 transition-all duration-200 btn-press cta-glow cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Tambah Pengeluaran
            </button>
        </div>
        @endif
    </div>

    <div id="categoriesPanel" data-tab-panel class="hidden reveal">
        <div class="bg-white border border-stone-200/80 rounded-2xl p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="font-heading font-semibold text-stone-800">Atur Kategori</h3>
                <button onclick="showAddCategory()"
                        class="inline-flex items-center gap-1.5 text-sm font-medium text-amber-600 hover:text-amber-700 transition-colors duration-200 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    Tambah Kategori
                </button>
            </div>
            <div id="categoryList" class="space-y-2">
                <p class="text-stone-400 text-sm py-8 text-center">Memuat kategori...</p>
            </div>
        </div>
    </div>
</main>

<div id="createExpenseModal" role="dialog" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" aria-modal="true">
    <div class="modal-backdrop absolute inset-0 bg-black/40 transition-opacity duration-200"></div>
    <div class="modal-content relative bg-white rounded-2xl shadow-xl w-full max-w-md p-6 transition-all duration-200">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-lg font-heading font-semibold text-stone-800">Tambah Pengeluaran</h3>
            <button data-modal-close class="text-stone-400 hover:text-stone-600 transition-colors p-1 cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <form action="{{ route('expenses.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Tanggal</label>
                <input type="date" name="date" value="{{ date('Y-m-d') }}" required
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-sm bg-stone-50 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition-all">
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Kategori</label>
                <select name="category_id" required
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-sm bg-stone-50 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition-all">
                    <option value="">Pilih kategori</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Nominal (Rp)</label>
                <input type="number" name="amount" min="0" step="500" placeholder="0" required
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-sm bg-stone-50 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition-all">
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Keterangan <span class="text-stone-400 font-normal">(opsional)</span></label>
                <input type="text" name="description" placeholder="Misal: Nasi goreng" maxlength="255"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-sm bg-stone-50 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition-all">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" data-modal-close
                        class="flex-1 px-4 py-2.5 rounded-xl border border-stone-200 text-stone-700 text-sm font-medium hover:bg-stone-50 transition-colors duration-200 cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="ripple-btn flex-1 px-4 py-2.5 rounded-xl bg-gradient-to-r from-amber-400 to-amber-500 text-white text-sm font-medium hover:from-amber-500 hover:to-amber-600 transition-all duration-200 btn-press cursor-pointer">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<div id="editExpenseModal" role="dialog" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" aria-modal="true">
    <div class="modal-backdrop absolute inset-0 bg-black/40 transition-opacity duration-200"></div>
    <div class="modal-content relative bg-white rounded-2xl shadow-xl w-full max-w-md p-6 transition-all duration-200">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-lg font-heading font-semibold text-stone-800">Edit Pengeluaran</h3>
            <button data-modal-close class="text-stone-400 hover:text-stone-600 transition-colors p-1 cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <form id="editExpenseForm" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Tanggal</label>
                <input type="date" name="date" id="edit_date" required
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-sm bg-stone-50 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition-all">
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Kategori</label>
                <select name="category_id" id="edit_category_id" required
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-sm bg-stone-50 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition-all">
                    <option value="">Pilih kategori</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Nominal (Rp)</label>
                <input type="number" name="amount" id="edit_amount" min="0" step="500" required
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-sm bg-stone-50 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition-all">
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Keterangan <span class="text-stone-400 font-normal">(opsional)</span></label>
                <input type="text" name="description" id="edit_description" maxlength="255"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-sm bg-stone-50 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition-all">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" data-modal-close
                        class="flex-1 px-4 py-2.5 rounded-xl border border-stone-200 text-stone-700 text-sm font-medium hover:bg-stone-50 transition-colors duration-200 cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="ripple-btn flex-1 px-4 py-2.5 rounded-xl bg-gradient-to-r from-amber-400 to-amber-500 text-white text-sm font-medium hover:from-amber-500 hover:to-amber-600 transition-all duration-200 btn-press cursor-pointer">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<div id="addCategoryModal" role="dialog" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" aria-modal="true">
    <div class="modal-backdrop absolute inset-0 bg-black/40 transition-opacity duration-200"></div>
    <div class="modal-content relative bg-white rounded-2xl shadow-xl w-full max-w-md p-6 transition-all duration-200">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-lg font-heading font-semibold text-stone-800">Tambah Kategori</h3>
            <button data-modal-close class="text-stone-400 hover:text-stone-600 transition-colors p-1 cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <form id="categoryForm" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Nama Kategori</label>
                <input type="text" name="name" placeholder="Misal: Jajan" required maxlength="100"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-sm bg-stone-50 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition-all">
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Warna <span class="text-stone-400 font-normal">(opsional)</span></label>
                <select name="icon"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-sm bg-stone-50 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition-all">
                    <option value="">Hijau (default)</option>
                    <option value="blue">Biru</option>
                    <option value="purple">Ungu</option>
                    <option value="amber">Emas</option>
                    <option value="rose">Merah Muda</option>
                </select>
                <p class="mt-1 text-xs text-stone-400">Warna badge kategori di tabel</p>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" data-modal-close
                        class="flex-1 px-4 py-2.5 rounded-xl border border-stone-200 text-stone-700 text-sm font-medium hover:bg-stone-50 transition-colors duration-200 cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="ripple-btn flex-1 px-4 py-2.5 rounded-xl bg-gradient-to-r from-amber-400 to-amber-500 text-white text-sm font-medium hover:from-amber-500 hover:to-amber-600 transition-all duration-200 btn-press cursor-pointer">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function editExpense(id, categoryId, amount, description, date) {
    document.getElementById('edit_date').value = date;
    document.getElementById('edit_category_id').value = categoryId;
    document.getElementById('edit_amount').value = amount;
    document.getElementById('edit_description').value = description;
    document.getElementById('editExpenseForm').action = '/dashboard/expenses/' + id;
    openModal(document.getElementById('editExpenseModal'));
}

function showAddCategory() {
    openModal(document.getElementById('addCategoryModal'));
}
</script>
@endpush
