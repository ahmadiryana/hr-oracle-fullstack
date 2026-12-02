<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Audit Gaji - Oracle Trigger</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8 font-sans text-slate-800">

    <div class="max-w-5xl mx-auto bg-white p-6 rounded-xl shadow-md">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Riwayat Audit Perubahan Gaji</h1>
                <p class="text-sm text-slate-500">Direkam otomatis oleh Oracle Trigger (trg_audit_salary)</p>
            </div>
            <a href="{{ route('employees.index') }}" class="text-sm text-blue-600 hover:underline font-medium">
                &larr; Kembali ke Daftar Karyawan
            </a>
        </div>

        <table class="w-full border-collapse text-sm">
            <thead>
                <tr class="bg-slate-200 text-left uppercase text-slate-700">
                    <th class="p-3 border">Log ID</th>
                    <th class="p-3 border">Karyawan</th>
                    <th class="p-3 border">Gaji Lama</th>
                    <th class="p-3 border">Gaji Baru</th>
                    <th class="p-3 border">Waktu Perubahan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr class="hover:bg-slate-50">
                        <td class="p-3 border font-mono">#{{ $log->log_id }}</td>
                        <td class="p-3 border font-medium">
                            {{ $log->full_name ?? 'Karyawan Dihapus (ID: ' . $log->emp_id . ')' }}
                            @if ($log->nip)
                                <span class="text-xs text-slate-400 font-mono">({{ $log->nip }})</span>
                            @endif
                        </td>
                        {{-- Cetak $log->old_salary dan $log->new_salary dengan number_format() --}}
                        <td class="p-3 border text-slate-600">Rp {{ number_format($log->old_salary, 0, ',', '.') }} </td>
                        <td class="p-3 border font-bold text-emerald-700"> Rp {{ number_format($log->new_salary, 0, ',', '.') }}</td>
                        <td class="p-3 border text-xs text-slate-500">{{ $log->changed_at }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-4 text-center text-slate-500">Belum ada riwayat perubahan gaji.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>
</html>