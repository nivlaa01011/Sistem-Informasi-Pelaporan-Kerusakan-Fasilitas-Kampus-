{{-- Gaya khusus PDF (dompdf hanya mendukung CSS sederhana, jadi tidak memakai Bootstrap) --}}
<style>
    @page { margin: 36px; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #111827; }
    .kop { border-bottom: 2px solid #1d4ed8; padding-bottom: 6px; margin-bottom: 12px; }
    .kop .nama { font-size: 16px; font-weight: bold; color: #1d4ed8; }
    .kop .sub { font-size: 10px; color: #4b5563; margin-top: 2px; }
    .kaki { margin-top: 18px; border-top: 1px solid #d1d5db; padding-top: 5px; font-size: 8px; color: #6b7280; }
    h1 { font-size: 14px; margin: 0 0 6px 0; }
    h2 { font-size: 11px; margin: 14px 0 5px 0; color: #1d4ed8; }
    table { width: 100%; border-collapse: collapse; }
    table.data th { background: #1d4ed8; color: #ffffff; text-align: left; padding: 5px; font-size: 9px; }
    table.data td { border-bottom: 1px solid #e5e7eb; padding: 4px 5px; vertical-align: top; }
    table.data tr:nth-child(even) td { background: #f9fafb; }
    table.info td { padding: 3px 4px; vertical-align: top; }
    table.info td.label { width: 28%; color: #4b5563; }
    table.ringkas { width: auto; margin-top: 4px; }
    table.ringkas td, table.ringkas th { border: 1px solid #d1d5db; padding: 4px 10px; text-align: center; }
    table.ringkas th { background: #f3f4f6; }
    .badge { padding: 1px 6px; font-size: 8px; font-weight: bold; color: #fff; background: #6b7280; }
    .Menunggu { background: #f59e0b; } .Diverifikasi { background: #0ea5e9; } .Diproses { background: #1d4ed8; }
    .Selesai { background: #15803d; } .Ditolak { background: #b91c1c; }
    .Ditugaskan { background: #6b7280; } .Dikerjakan { background: #1d4ed8; } .Dialihkan { background: #374151; }
    .kecil { font-size: 9px; color: #4b5563; }
    .foto { max-width: 300px; max-height: 220px; border: 1px solid #d1d5db; }
    .tengah { text-align: center; }
    .kosong { text-align: center; color: #6b7280; padding: 18px; }
</style>
