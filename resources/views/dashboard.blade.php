<x-app-layout>
    <h3 style="font-weight: semi-bold; color: #1f2937;">Dashboard Statistik UKS</h3>

    <div style="display: flex; gap: 15px; margin-top: 15px;">
        <div
            style="flex: 1; padding: 16px; background: #f9fafb; border: 1px solid #e5e7eb; border-top: 4px solid #dc2626; border-radius: 6px;">
            <p style="color: #4b5563; font-size: 0.9rem;">Total Siswa</p>
            <strong style="font-size: 1.6rem; color: #1f2937;">{{ $totalSiswa }}</strong>
        </div>

        <div
            style="flex: 1; padding: 16px; background: #f9fafb; border: 1px solid #e5e7eb; border-top: 4px solid #dc2626; border-radius: 6px;">
            <p style="color: #4b5563; font-size: 0.9rem;">Total Jenis Obat</p>
            <strong style="font-size: 1.6rem; color: #1f2937;">{{ $totalObat }}</strong>
        </div>

        <div
            style="flex: 1; padding: 16px; background: #f9fafb; border: 1px solid #e5e7eb; border-top: 4px solid #dc2626; border-radius: 6px;">
            <p style="color: #4b5563; font-size: 0.9rem;">Total Kunjungan</p>
            <strong style="font-size: 1.6rem; color: #1f2937;">{{ $totalKunjungan }}</strong>
        </div>
    </div>
</x-app-layout>