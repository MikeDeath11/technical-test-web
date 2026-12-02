@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')

    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('products.index') }}" class="text-blue-600 hover:underline">
                &larr; Kembali ke daftar produk
            </a>

            <h1 class="text-3xl font-bold text-gray-800 mt-3">
                Edit Produk
            </h1>
            <p class="text-gray-500 mt-1">
                Perbarui informasi produk.
            </p>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <form action="{{ route('products.update', $product) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-5">
                    <label for="name" class="block font-semibold text-gray-700 mb-2">
                        Nama Produk
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" maxlength="100"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">

                    @error('name')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label for="description" class="block font-semibold text-gray-700 mb-2">
                        Deskripsi
                    </label>
                    <textarea id="description" name="description" rows="4"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">{{ old('description', $product->description) }}</textarea>

                    @error('description')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-6">

                    <div>
                        <label for="price" class="block font-semibold text-gray-700 mb-2">
                            Harga (Rp)
                        </label>

                        <input type="text" id="price" name="price"
                            value="{{ old('price', number_format($product->price, 0, ',', '.')) }}" inputmode="numeric"
                            placeholder="Contoh: 1.000.000" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">

                        @error('price')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div\>


                    <div>
                        <label for="stock" class="block font-semibold text-gray-700 mb-2">
                            Stok
                        </label>
                        <input type="number" id="stock" name="stock" value="{{ old('stock', $product->stock) }}" min="0"
                            step="1" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">

                        @error('stock')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('products.index') }}"
                        class="px-5 py-3 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50">
                        Batal
                    </a>

                    <button type="submit"
                        class="px-5 py-3 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700">
                        Perbarui Produk
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const priceInput = document.getElementById('price');

        // Mengubah angka menjadi format ribuan Indonesia
        function formatRupiah(value) {
            const numbers = value.replace(/\D/g, '');

            if (numbers === '') {
                return '';
            }

            return new Intl.NumberFormat('id-ID').format(numbers);
        }

        // Format angka saat halaman dibuka
        priceInput.value = formatRupiah(priceInput.value);

        // Format otomatis ketika pengguna mengetik
        priceInput.addEventListener('input', function () {
            this.value = formatRupiah(this.value);
        });

        // Hapus pemisah ribuan sebelum dikirim ke Laravel
        priceInput.form.addEventListener('submit', function () {
            priceInput.value = priceInput.value.replace(/\./g, '');
        });
    </script>

@endsection