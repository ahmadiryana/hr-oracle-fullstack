<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Karyawan - Laravel + Oracle</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8 font-sans text-slate-800">

    <div class="max-w-5xl mx-auto bg-white p-6 rounded-xl shadow-md">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Data Karyawan Perusahaan</h1>
                <p class="text-sm text-slate-500">Laravel MVC + Eloquent ORM + Oracle Database</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('employees.salary-logs') }}"
                    class="bg-slate-700 hover:bg-slate-800 text-white font-semibold px-4 py-2 rounded-lg text-sm">
                    Riwayat Audit Gaji
                </a>
                <a href="{{ route('employees.create') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg text-sm">
                    + Tambah Karyawan
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 border border-green-300 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif

        <table class="w-full border-collapse text-sm">
            <thead>
                <tr class="bg-slate-200 text-left uppercase text-slate-700">
                    <th class="p-3 border">NIP</th>
                    <th class="p-3 border">Nama Lengkap</th>
                    <th class="p-3 border">Departemen</th>
                    <th class="p-3 border">Lokasi</th>
                    <th class="p-3 border">Gaji Pokok</th>
                    <th class="p-3 border text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($employees as $emp)
                    <tr class="hover:bg-slate-50">
                        <td class="p-3 border font-mono">{{ $emp->nip }}</td>
                        <td class="p-3 border font-medium">{{ $emp->full_name }}</td>
                        <td class="p-3 border">{{ $emp->department?->dept_name ?? '-' }}</td>
                        <td class="p-3 border text-slate-500">{{ $emp->department->location }}</td>
                        <td class="p-3 border font-semibold">
                            Rp {{ number_format($emp->salary, 0, ',', '.') }}
                        </td>
                        <td class="p-3 border text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('employees.edit', $emp->emp_id) }}"
                                    class="bg-amber-100 hover:bg-amber-200 text-amber-800 px-2 py-1 rounded text-xs font-semibold">
                                    Edit
                                </a>
                                <form action="{{ route('employees.destroy', $emp->emp_id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus {{ $emp->full_name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="bg-red-100 hover:bg-red-200 text-red-700 px-2 py-1 rounded text-xs font-semibold">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-4 text-center text-slate-500">Belum ada data karyawan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4 text-right font-bold text-slate-700">
            Total Pengeluaran Gaji:
            <span class="text-green-700">
                Rp {{ number_format($employees->sum('salary'), 0, ',', '.') }}
            </span>
            <!-- Panel Kenaikan Gaji Massal (Oracle Stored Procedure) -->
            <div class="mt-8 pt-6 border-t border-slate-200">
                <h2 class="text-lg font-bold text-slate-800 mb-2">Kenaikan Gaji Massal (Oracle PL/SQL)</h2>
                <form action="{{ route('employees.raise-salary') }}" method="POST"
                    class="flex flex-wrap items-end gap-3 bg-slate-50 p-4 rounded-lg border">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Pilih Departemen</label>
                        <select name="dept_id" class="border rounded-lg p-2 text-sm bg-white">
                            @foreach ($departments as $dept)
                                <option value="{{ $dept->dept_id }}">{{ $dept->dept_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Persentase Kenaikan (%)</label>
                        <input type="number" name="percentage" min="1" max="50" value="5"
                            class="border rounded-lg p-2 text-sm w-32 bg-white">
                    </div>
                    <button type="submit"
                        onclick="return confirm('Naikkan gaji seluruh karyawan di departemen terpilih?')"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2 rounded-lg text-sm">
                        Jalankan Stored Procedure
                    </button>
                </form>
            </div>
        </div>
    </div>

</body>
</html>