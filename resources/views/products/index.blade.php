
@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Daftar Produk</h1>
        <p class="text-gray-500 mt-1">Kelola data produk kamu.</p>
    </div>

    <a href="{{ route('products.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg font-semibold">
        + Tambah Produk
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-x-auto">
    <table class="w-full text-left">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-4">No.</th>
                <th class="px-6 py-4">Nama Produk</th>
                <th class="px-6 py-4">Harga</th>
                <th class="px-6 py-4">Stok</th>
                <th class="px-6 py-4">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y">
            @forelse ($products as $product)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        {{ $products->firstItem() + $loop->index }}
                    </td>

                    <td class="px-6 py-4">
                        <div class="font-semibold text-gray-800">
                            {{ $product->name }}
                        </div>
                        <div class="text-sm text-gray-500">
                            {{ $product->description }}
                        </div>
                    </td>

                    <td class="px-6 py-4">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </td>

                    <td class="px-6 py-4">
                        {{ $product->stock }}
                    </td>

                    <td class="px-6 py-4">
                        <div class="flex gap-3">
                            <a href="{{ route('products.edit', $product) }}"
                               class="text-blue-600 hover:underline">
                                Edit
                            </a>

                            <form action="{{ route('products.destroy', $product) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="text-red-600 hover:underline">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                        Belum ada produk. Silakan tambahkan produk pertama.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $products->links() }}
</div>

@endsection
