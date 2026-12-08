<x-layouts.app title="Karyawan">
    <x-page-header eyebrow="Karyawan" title="Data karyawan" :subtitle="$employees->count().' orang'" />
    <form class="mb-4"><input name="q" value="{{ $q }}" class="input max-w-sm" placeholder="Cari nama atau NIK" aria-label="Cari"></form>
    <div class="panel overflow-x-auto">
        <table class="table">
            <thead><tr><th>Karyawan</th><th>Departemen</th><th>Jabatan</th><th>Bergabung</th><th class="text-right">Sisa cuti</th><th></th></tr></thead>
            <tbody>@foreach ($employees as $e)
                <tr>
                    <td><p class="font-semibold">{{ $e->name }}</p><p class="text-xs text-muted">{{ $e->employee_no ?? 'NIK belum diisi' }} · {{ $e->email }}</p></td>
                    <td class="text-sm">{{ $e->department ?? '—' }}</td>
                    <td class="text-sm">{{ $e->position ?? '—' }}</td>
                    <td class="whitespace-nowrap text-sm">{{ $e->joined_at?->translatedFormat('M Y') ?? '—' }}</td>
                    <td class="text-right tabular-nums">{{ $e->left }} / {{ $e->leave_quota }}</td>
                    <td class="text-right"><a href="{{ route('admin.employees.edit', $e) }}" class="btn btn-ghost btn-sm">Edit</a></td>
                </tr>
            @endforeach</tbody>
        </table>
    </div>
</x-layouts.app>
