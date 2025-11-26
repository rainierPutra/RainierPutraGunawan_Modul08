<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

        <div class="bg-white p-6 rounded-lg shadow-md mt-6">
            <h3 class="text-lg font-semibold mb-4">Upload Berkas</h3>
            <form action="{{ route('upload.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label for="file" class="block font-medium text-sm text-gray-700">Pilih Berkas</label>
                    <input type="file" name="file" id="file" 
                        class="mt-2 border-gray-300 rounded-md shadow-sm w-full">
                </div>

                <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    Upload
                </button>
            </form>
        </div>

    </div>
</x-app-layout>
<div class="bg-white p-6 rounded-lg shadow-md mt-6">
    <h3 class="text-lg font-semibold mb-4">Daftar File</h3>

    <table class="w-full table-auto border-collapse border border-gray-300">
        <thead>
            <tr class="bg-gray-100">
                <th class="border border-gray-300 py-2 px-4 text-left">Nama File</th>
                <th class="border border-gray-300 py-2 px-4 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($uploads as $file)
                <tr>
                    <td class="border border-gray-300 py-2 px-4">{{ $file->filename }}</td>
                    <td class="border border-gray-300 py-2 px-4">
                        <a href="{{ asset('storage/uploads/' . $file->filename) }}" 
                           target="_blank"
                           class="text-blue-600">Lihat</a>

                        @if (Auth::user()->role === 'admin')
                            <form action="{{ route('upload.destroy', $file->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Apakah ingin menghapus file ini?')"
                                  class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                    Hapus
                                </button>
                            </form>
                        @else
                            <span class="text-gray-500 italic">Tidak ada aksi</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Daftar User (Hanya untuk Admin) -->
@if (Auth::user()->role === 'admin')
<div class="bg-white p-6 rounded-lg shadow-md mt-6">
    <h3 class="text-lg font-semibold mb-4">Daftar User</h3>

    <table class="w-full table-auto border-collapse border border-gray-300">
        <thead>
            <tr class="bg-gray-100">
                <th class="border border-gray-300 py-2 px-4 text-left">Nama</th>
                <th class="border border-gray-300 py-2 px-4 text-left">Email</th>
                <th class="border border-gray-300 py-2 px-4 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td class="border border-gray-300 py-2 px-4">{{ $user->name }}</td>
                    <td class="border border-gray-300 py-2 px-4">{{ $user->email }}</td>
                    <td class="border border-gray-300 py-2 px-4">
                        @if ($user->role !== 'admin')
                            <form action="{{ route('users.destroy', $user->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Apakah ingin menghapus user ini?')"
                                  class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                    Hapus
                                </button>
                            </form>
                        @else
                            <span class="text-gray-500 italic">Admin</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

<!-- Flash Success -->
@if (session('success'))
    <div class="mt-4 p-3 bg-green-100 text-green-800 rounded">
        {{ session('success') }}
    </div>
@endif
