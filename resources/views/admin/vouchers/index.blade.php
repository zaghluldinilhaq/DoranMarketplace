@extends('layouts.admin')

@section('title', 'Kelola Voucher')

@section('content')
<h1 class="font-headline text-2xl font-bold">Kelola Voucher Promo</h1>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
    <form action="{{ route('admin.vouchers.store') }}" method="POST" class="p-4 rounded-lg bg-surface-container-low border border-outline-variant flex flex-col gap-3">
        @csrf
        <h2 class="font-title text-base font-semibold">Buat Voucher Baru</h2>
        <input type="text" name="code" required placeholder="Kode (mis. GAME20)" class="rounded border-outline-variant bg-surface text-sm uppercase">
        <select name="type" class="rounded border-outline-variant bg-surface text-sm">
            <option value="persen">Persentase (%)</option>
            <option value="nominal">Nominal (Rp)</option>
        </select>
        <input type="number" name="value" required placeholder="Nilai (mis. 10 atau 50000)" class="rounded border-outline-variant bg-surface text-sm">
        <input type="number" name="min_purchase" value="0" required placeholder="Minimal Belanja (Rp)" class="rounded border-outline-variant bg-surface text-sm">
        <input type="number" name="quota" value="50" required placeholder="Kuota Pemakaian" class="rounded border-outline-variant bg-surface text-sm">
        <label class="text-xs text-on-surface-variant">Mulai Berlaku <input type="datetime-local" name="start_at" class="w-full rounded border-outline-variant bg-surface text-sm mt-1"></label>
        <label class="text-xs text-on-surface-variant">Berakhir <input type="datetime-local" name="end_at" class="w-full rounded border-outline-variant bg-surface text-sm mt-1"></label>
        <button type="submit" class="px-4 py-2 rounded bg-accent text-on-accent font-semibold text-sm">Simpan Voucher</button>
    </form>

    <div class="lg:col-span-2 rounded-lg bg-surface-container-low border border-outline-variant overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-on-surface-variant border-b border-outline-variant">
                <tr>
                    <th class="p-3">Kode</th>
                    <th class="p-3">Diskon</th>
                    <th class="p-3">Min. Belanja</th>
                    <th class="p-3">Kuota</th>
                    <th class="p-3">Masa Berlaku</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/50">
                @foreach($vouchers as $v)
                    <tr>
                        <td class="p-3 font-bold text-accent">{{ $v->code }}</td>
                        <td class="p-3">{{ $v->type === 'persen' ? $v->value.'%' : \App\Support\Money::rupiah($v->value) }}</td>
                        <td class="p-3 tabular-nums">{{ \App\Support\Money::rupiah($v->min_purchase) }}</td>
                        <td class="p-3 tabular-nums">{{ $v->quota }}</td>
                        <td class="p-3 text-xs text-on-surface-variant">{{ $v->end_at?->format('d/m/Y') ?? 'Tanpa batas' }}</td>
                        <td class="p-3">
                            <div class="flex flex-wrap items-center gap-3">
                                <details>
                                    <summary class="cursor-pointer text-primary hover:underline list-none">Edit</summary>
                                    <form action="{{ route('admin.vouchers.update', $v) }}" method="POST" class="mt-2 p-3 rounded bg-surface border border-outline-variant flex flex-col gap-2 min-w-[220px]">
                                        @csrf @method('PUT')
                                        <input type="text" name="code" value="{{ $v->code }}" required class="rounded border-outline-variant bg-surface-container-low text-xs uppercase">
                                        <select name="type" class="rounded border-outline-variant bg-surface-container-low text-xs">
                                            <option value="persen" @selected($v->type === 'persen')>Persentase (%)</option>
                                            <option value="nominal" @selected($v->type === 'nominal')>Nominal (Rp)</option>
                                        </select>
                                        <input type="number" name="value" value="{{ $v->value }}" required class="rounded border-outline-variant bg-surface-container-low text-xs">
                                        <input type="number" name="min_purchase" value="{{ $v->min_purchase }}" required class="rounded border-outline-variant bg-surface-container-low text-xs">
                                        <input type="number" name="quota" value="{{ $v->quota }}" required class="rounded border-outline-variant bg-surface-container-low text-xs">
                                        <input type="datetime-local" name="start_at" value="{{ $v->start_at?->format('Y-m-d\TH:i') }}" class="rounded border-outline-variant bg-surface-container-low text-xs">
                                        <input type="datetime-local" name="end_at" value="{{ $v->end_at?->format('Y-m-d\TH:i') }}" class="rounded border-outline-variant bg-surface-container-low text-xs">
                                        <button type="submit" class="px-3 py-1.5 rounded bg-primary text-on-primary text-xs font-semibold">Simpan</button>
                                    </form>
                                </details>
                                <form action="{{ route('admin.vouchers.destroy', $v) }}" method="POST" onsubmit="return confirm('Hapus voucher ini?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-error hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
