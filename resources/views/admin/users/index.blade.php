@extends('layouts.admin')
@section('title', 'Kelola User CS')

@section('content')
<div class="grid grid-cols-1 gap-8">
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
        <h3 class="text-lg font-bold mb-4">Tambah Akun CS Baru</h3>
        
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.users.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase">Nama Lengkap</label>
                <input type="text" name="name" required class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase">Email </label>
                <input type="email" name="email" required class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase">Penempatan</label>
                <input type="text" name="penempatan" placeholder="Contoh: Gate 1 / Dermaga" required class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <button type="submit" class="bg-blue-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-blue-700 transition">
                Simpan Akun
            </button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="p-4 font-semibold text-gray-600">Nama</th>
                    <th class="p-4 font-semibold text-gray-600">Email</th>
                    <th class="p-4 font-semibold text-gray-600">Penempatan</th>
                    <th class="p-4 font-semibold text-gray-600">Status Akun</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($users as $user)
                <tr class="hover:bg-gray-50">
                    <td class="p-4 font-medium">{{ $user->name }}</td>
                    <td class="p-4 text-gray-500">{{ $user->email }}</td>
                    <td class="p-4"><span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs font-bold">{{ $user->penempatan }}</span></td>
                    <td class="p-4 text-xs text-green-600 font-semibold italic italic">Aktif (Pass: 123456)</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection