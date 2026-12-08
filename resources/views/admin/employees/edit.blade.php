<x-layouts.app title="Edit karyawan">
    <x-page-header eyebrow="Karyawan" :title="$employee->name" :subtitle="$employee->email" />
    <form method="POST" action="{{ route('admin.employees.update', $employee) }}" class="panel grid max-w-2xl gap-4 p-6 sm:grid-cols-2">@csrf @method('PUT')
        <x-field label="NIK" name="employee_no" :value="$employee->employee_no" />
        <x-field label="Departemen" name="department" type="select" :options="array_combine($departments, $departments)" :value="$employee->department" />
        <x-field label="Jabatan" name="position" :value="$employee->position" />
        <x-field label="Tanggal bergabung" name="joined_at" type="date" :value="$employee->joined_at?->toDateString()" />
        <x-field label="Kuota cuti tahunan (hari)" name="leave_quota" type="number" :value="$employee->leave_quota" hint="Terpakai tahun ini: {{ $employee->annualLeaveUsed() }} hari" />
        <div class="flex items-end gap-3 sm:col-span-2"><button class="btn btn-primary">Simpan</button><a href="{{ route('admin.employees.index') }}" class="btn btn-ghost">Batal</a></div>
    </form>
</x-layouts.app>
