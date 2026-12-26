@extends('layouts.dashboard')
@section('title', 'Manajemen User — ENAI')
@section('header', 'Manajemen User')

@section('content')
@php
    $userList = $users
        ?? $customers
        ?? \App\Models\User::where(function ($q) {
            if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'role')) {
                $q->where('role', '!=', 'admin')->orWhereNull('role');
            }
        })->withCount('invitations')->latest()->get();
@endphp

<div class="bg-white border border-stone-200 p-6 rounded-xl space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-stone-100 pb-4">
        <div>
            <p class="text-xs uppercase tracking-wider text-stone-400">Panel Admin</p>
            <h2 class="font-serif text-2xl text-stone-900">Manajemen User</h2>
        </div>
        <div class="text-xs text-stone-500">
            Total Customer Terdaftar: <strong>{{ $userList->count() }}</strong>
        </div>
    </div>

    @if(session('success'))
        <div class="p-3 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-3 bg-red-50 border border-red-200 text-red-800 text-xs rounded-lg space-y-1">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b text-xs uppercase text-stone-500">
                <tr>
                    <th class="py-3 pr-4">Customer</th>
                    <th class="py-3 px-4">Terdaftar</th>
                    <th class="py-3 px-4">Jumlah Undangan</th>
                    <th class="py-3 pl-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($userList as $user)
                    <tr>
                        <td class="py-3 pr-4">
                            <div class="font-semibold text-stone-900">{{ $user->name }}</div>
                            <div class="text-xs text-stone-400">{{ $user->email }}</div>
                        </td>
                        <td class="py-3 px-4 text-stone-600 whitespace-nowrap">
                            {{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}
                        </td>
                        <td class="py-3 px-4 text-stone-600">
                            {{ $user->invitations_count ?? (method_exists($user, 'invitations') ? $user->invitations()->count() : 0) }} Undangan
                        </td>
                        <td class="py-3 pl-4 text-right whitespace-nowrap">
                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Hapus user {{ $user->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-3 py-1.5 bg-red-600 text-white text-xs uppercase tracking-wider rounded-lg hover:bg-red-700">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-6 text-center text-xs text-stone-400">
                            Belum ada customer terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection