
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">
                Dashboard Stock
            </h2>

          <button
              id="btnTambah"
              class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">

              + Tambah Stock

          </button>
        </div>
    </x-slot>
@if(session('success')) 
<div class="bg-green-500 text-white p-3 rounded mb-4"> {{ session('success') }} </div> 
@endif
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg p-6">

                <table class="min-w-full border border-gray-200">

                    <thead class="bg-gray-100">

                        <tr>
                            <th class="border px-4 py-2">No</th>
                            <th class="border px-4 py-2">Nama</th>
                            <th class="border px-4 py-2">Merek</th>
                            <th class="border px-4 py-2">Tipe</th>
                            <th class="border px-4 py-2">Jumlah</th>
                            <th class="border px-4 py-2">Tanggal Masuk</th>
                            <th class="border px-4 py-2">Tombol Aksi</th>
                        </tr>

                    </thead>

                    <tbody>
                      @forelse ($items as $item)
                        <tr>
                            <td class="border px-4 py-2 text-center">{{$loop->iteration}}</td>
                            <td class="border px-4 py-2 text-center">{{$item->nama}}</td>
                            <td class="border px-4 py-2 text-center">{{$item->merek}}</td>
                            <td class="border px-4 py-2 text-center">{{$item->tipe}}</td>
                            <td class="border px-4 py-2 text-center">{{$item->jumlah}}</td>
                            <td class="border px-4 py-2 text-center">{{$item->date}}</td>
                            <td class="border px-4 py-2">
                                <div class="flex justify-center items-center gap-2">

                                    <a href="{{ route('stock.edit', $item->id) }}"
                                      class="bg-yellow-500 hover:bg-yellow-600 text-white text-sm px-2 py-1 rounded">
                                        ✏️
                                    </a>

                                    <form action="{{ route('stock.destroy', $item->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="bg-red-600 hover:bg-red-700 text-white text-sm px-2 py-1 rounded">
                                            🗑️
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                      @empty
                          
                      @endforelse


                    </tbody>

                </table>

            </div>

        </div>
    </div>
  <!-- Modal Tambah Barang -->
<div id="modalInput"
    class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">

    <div class="bg-white rounded-xl shadow-lg w-full max-w-lg">

        <div class="flex justify-between items-center p-4 border-b">

            <h2 class="text-xl font-semibold">
                Tambah Stock
            </h2>

            <button id="btnCloseModal"
                class="text-gray-500 hover:text-red-500 text-2xl">
                &times;
            </button>

        </div>

          <form action="{{route('stock.store')}}" class="form-inner" enctype="multipart/form-data" method="post">
            @csrf

            <div class="p-5 space-y-4">

                <div>
                    <label class="block mb-1 font-medium">
                        Nama
                    </label>

                    <input type="text" name="nama"
                        class="w-full border rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="block mb-1 font-medium">
                        Merek
                    </label>

                    <input type="text" name="merek"
                        class="w-full border rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="block mb-1 font-medium">
                        Tipe
                    </label>

                    <input type="text" name="tipe"
                        class="w-full border rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="block mb-1 font-medium">
                        Jumlah
                    </label>

                    <input type="text" name="jumlah"
                        class="w-full border rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="block mb-1 font-medium">
                        Tanggal Masuk
                    </label>

                    <input type="date" name="date"
                        class="w-full border rounded-lg px-3 py-2">
                </div>

            </div>

            <div class="border-t p-4 flex justify-end gap-2">

                <button
                    type="button"
                    id="btnBatal"
                    class="px-4 py-2 rounded-lg border">

                    Batal

                </button>

                <button
                    type="submit"
                    class="bg-blue-600 text-white px-5 py-2 rounded-lg">

                    Simpan

                </button>

            </div>

        </form>

    </div>

</div>
<script>

const modal = document.getElementById('modalInput');

document.getElementById('btnTambah').onclick = () => {

    modal.classList.remove('hidden');
    modal.classList.add('flex');

}

document.getElementById('btnCloseModal').onclick = () => {

    modal.classList.remove('flex');
    modal.classList.add('hidden');

}

document.getElementById('btnBatal').onclick = () => {

    modal.classList.remove('flex');
    modal.classList.add('hidden');

}

</script>
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: '{{ session('success') }}',
        timer: 2000,
        showConfirmButton: false
    });
</script>
@endif
</x-app-layout>