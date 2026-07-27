<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit Data 
        </h2>
    </x-slot>

    <div class="py-8">

        <div class="max-w-3xl mx-auto">

            <div class="bg-white shadow rounded-lg p-6">

                <form action="{{ route('stock.update', $item->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="space-y-4">

                        <div>
                            <label class="block mb-1 font-medium">
                                Nama
                            </label>

                            <input
                                type="text"
                                name="nama"
                                value="{{ old('nama', $item->nama) }}"
                                class="w-full border rounded-lg px-3 py-2">
                        </div>

                        <div>
                            <label class="block mb-1 font-medium">
                                Merek
                            </label>

                            <input
                                type="text"
                                name="merek"
                                value="{{ old('merek', $item->merek) }}"
                                class="w-full border rounded-lg px-3 py-2">
                        </div>

                        <div>
                            <label class="block mb-1 font-medium">
                                Tipe
                            </label>

                            <input
                                type="text"
                                name="tipe"
                                value="{{ old('tipe', $item->tipe) }}"
                                class="w-full border rounded-lg px-3 py-2">
                        </div>

                        <div>
                            <label class="block mb-1 font-medium">
                                Jumlah
                            </label>

                            <input
                                type="text"
                                name="jumlah"
                                value="{{ old('jumlah', $item->jumlah) }}"
                                class="w-full border rounded-lg px-3 py-2">
                        </div>

                        <div>
                            <label class="block mb-1 font-medium">
                                Tanggal Masuk
                            </label>

                            <input
                                type="date"
                                name="date"
                                value="{{ old('date', $item->date) }}"
                                class="w-full border rounded-lg px-3 py-2">
                        </div>

                    </div>

                    <div class="mt-6 flex justify-end gap-3">

                        <a href="{{ route('dashboard') }}"
                           class="px-4 py-2 border rounded-lg">

                            Kembali

                        </a>

                        <button
                            type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">

                            Update

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>