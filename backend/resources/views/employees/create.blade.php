<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Karyawan - Laravel + Oracle</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8 font-sans text-slate-800">

    <div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow-md">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-slate-900">Tambah Karyawan Baru</h1>
            <a href="{{ route('employees.index') }}" class="text-sm text-slate-500 hover:underline">
                &larr; Kembali
            </a>
        </div>

        <form action="{{ route('employees.store') }}" method="POST" class="space-y-4">
            {{-- TUGAS 3A: Wajib tambahkan directive @csrf tepat di bawah baris ini agar tidak terkena error 419 Page Expired --}}
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">NIP</label>
                <input type="text" name="nip" value="{{ old('nip') }}" placeholder="Contoh: EMP004"
                    class="w-full border rounded-lg p-2">
                @error('nip')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
                <input type="text" name="full_name" value="{{ old('full_name') }}" placeholder="Nama karyawan..."
                    class="w-full border rounded-lg p-2">
                @error('full_name')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Departemen</label>
                <select name="dept_id" class="w-full border rounded-lg p-2">
                    <option value="">-- Pilih Departemen --</option>
                    {{-- TUGAS 3B: Buat perulangan @foreach ($departments as $dept) untuk mencetak <--option> --}}
                    @foreach ($departments as $dept) 
                        <option value="{{ $dept->dept_id }}" {{ old('dept_id') == $dept->dept_id ? 'selected' : '' }}>{{ $dept->dept_name }}</option>     
                    @endforeach

                </select>
                @error('dept_id')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Gaji Pokok (Rp)</label>
                <input type="number" name="salary" value="{{ old('salary') }}" placeholder="6500000"
                    class="w-full border rounded-lg p-2">
                @error('salary')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg">
                Simpan ke Oracle Database
            </button>
        </form>
    </div>

</body>
</html>