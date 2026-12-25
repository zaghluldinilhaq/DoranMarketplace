@extends('layouts.admin')

@section('title', 'Kelola Retur & Refund')

@section('content')
<h1 class="font-headline text-2xl font-bold">Kelola Pengajuan Retur &amp; Refund</h1>

<div class="flex flex-col gap-3">
    @forelse($returns as $ret)
        <div class="p-4 rounded-lg bg-surface-container-low border border-outline-variant flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <p class="font-semibold">{{ $ret->order?->order_number }} — {{ $ret->user?->name }}</p>
                <p class="text-sm text-on-surface-variant">{{ $ret->reason }}</p>
            </div>
            <form action="{{ route('admin.returns.update', $ret) }}" method="POST" class="flex flex-wrap items-center gap-2">
                @csrf @method('PATCH')
                <select name="status" class="rounded border-outline-variant bg-surface text-sm">
                    @foreach(['menunggu', 'disetujui', 'ditolak', 'selesai'] as $st)
                        <option value="{{ $st }}" @selected($ret->status === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
                <input type="text" name="admin_note" value="{{ $ret->admin_note }}" placeholder="Catatan admin..." class="rounded border-outline-variant bg-surface text-sm">
                <button type="submit" class="px-3 py-2 rounded bg-primary text-on-primary text-xs font-semibold">Simpan</button>
            </form>
        </div>
    @empty
        <p class="text-sm text-on-surface-variant">Belum ada pengajuan retur.</p>
    @endforelse
</div>
@endsection
