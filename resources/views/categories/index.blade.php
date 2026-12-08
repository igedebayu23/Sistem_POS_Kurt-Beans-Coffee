<x-app-layout title="Kategori Menu">
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-bold text-stone-900">Kategori Menu</h1>
            <p class="text-sm text-stone-500">Kelola kategori untuk mengelompokkan daftar menu di Kasir POS.</p>
        </div>
        <a
            href="{{ route('categories.create') }}"
            class="inline-flex items-center gap-2 px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold rounded-lg shadow-sm transition"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Kategori</span>
        </a>
    </x-slot>

    <div class="bg-white rounded-xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-stone-200">
                <thead class="bg-stone-50">
                    <tr>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-stone-500 uppercase tracking-wider">Nama Kategori</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-stone-500 uppercase tracking-wider">Slug</th>
                        <th class="px-5 py-3.5 text-center text-xs font-semibold text-stone-500 uppercase tracking-wider">Jumlah Menu</th>
                        <th class="px-5 py-3.5 text-right text-xs font-semibold text-stone-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 bg-white">
                    @forelse ($categories as $category)
                        <tr class="hover:bg-stone-50/70 transition">
                            <td class="px-5 py-3.5 font-medium text-stone-900 text-sm">{{ $category->name }}</td>
                            <td class="px-5 py-3.5 text-sm text-stone-500 font-mono">{{ $category->slug }}</td>
                            <td class="px-5 py-3.5 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $category->products_count > 0 ? 'bg-amber-100 text-amber-800' : 'bg-stone-100 text-stone-600' }}">
                                    {{ $category->products_count }} menu
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right text-sm space-x-2 whitespace-nowrap">
                                <a
                                    href="{{ route('categories.edit', $category) }}"
                                    class="inline-flex items-center px-3 py-1.5 rounded-lg border border-stone-300 text-stone-700 hover:bg-stone-100 font-medium text-xs transition"
                                >
                                    Edit
                                </a>
                                <form
                                    method="POST"
                                    action="{{ route('categories.destroy', $category) }}"
                                    class="inline-block"
                                    onsubmit="return confirm('Hapus kategori {{ addslashes($category->name) }}?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="inline-flex items-center px-3 py-1.5 rounded-lg border border-red-200 text-red-600 hover:bg-red-50 font-medium text-xs transition"
                                    >
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-10 text-center text-sm text-stone-500">
                                Belum ada kategori. Klik <strong>Tambah Kategori</strong> untuk memulai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
