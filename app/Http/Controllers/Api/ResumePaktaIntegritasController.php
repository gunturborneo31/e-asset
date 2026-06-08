<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\PeminjamanAsset;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Pdf\Mpdf as PdfWriter;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use ZipArchive;

class ResumePaktaIntegritasController extends Controller
{
    private const ALLOWED_ROLES = ['superadmin', 'kepala_bidang'];

    /**
     * Mengambil resume pakta integritas:
     * daftar pegawai beserta aset aktif yang masih mereka pegang.
     */
    public function index(Request $request)
    {
        if (!$this->hasAccess()) {
            return response()->json(['message' => 'Tidak memiliki akses.'], 403);
        }

        $this->ensureAllBarangHaveQrCode();

        $q = trim((string) $request->input('q', ''));

        $query = PeminjamanAsset::with([
            'pegawai:id,nama,username,bidang,pangkat_golongan,jabatan_id',
            'pegawai.jabatan:id,nama',
            'barang:id,nama,kode_barang,merek,tipe,kondisi,spesifikasi,asal_usul,ket,qr_image_path',
        ])
            ->where('is_pinjam', 1)
            ->whereIn('status', ['pending', 'disetujui']);

        if ($q !== '') {
            $query->where(function ($outer) use ($q) {
                $outer->whereHas('pegawai', function ($pegawaiQ) use ($q) {
                    $pegawaiQ->where('nama', 'like', "%{$q}%")
                        ->orWhere('username', 'like', "%{$q}%");
                })->orWhereHas('barang', function ($barangQ) use ($q) {
                    $barangQ->where('nama', 'like', "%{$q}%")
                        ->orWhere('kode_barang', 'like', "%{$q}%");
                });
            });
        }

        $records = $query->orderByDesc('created_at')->get();

        $grouped = $records
            ->groupBy('pegawai_id')
            ->map(function ($rows) {
                $pegawai = $rows->first()->pegawai;

                return [
                    'pegawai' => [
                        'id' => $pegawai?->id,
                        'nama' => $pegawai?->nama,
                        'username' => $pegawai?->username,
                        'bidang' => $pegawai?->bidang,
                        'jabatan' => $pegawai?->jabatan?->nama,
                    ],
                    'jumlah_aset' => $rows->count(),
                    'aset' => $rows->map(function ($item) {
                        return [
                            'peminjaman_id' => $item->id,
                            'kode_pinjam' => $item->kode_pinjam,
                            'status' => $item->status,
                            'tgl_pinjam' => $item->tgl_pinjam,
                            'tgl_kembali' => $item->tgl_kembali,
                            'pakta_uploaded' => (bool) $item->foto,
                            'pakta_url' => $item->foto ? asset('storage/' . $item->foto) : null,
                            'barang_id' => $item->barang?->id,
                            'qr_url' => $item->barang?->qr_image_path ? asset('storage/' . $item->barang->qr_image_path) : null,
                            'nama' => $item->barang?->nama,
                            'kode_barang' => $item->barang?->kode_barang,
                            'merek' => $item->barang?->merek,
                            'tipe' => $item->barang?->tipe,
                            'kondisi' => $item->barang?->kondisi,
                            'spesifikasi' => $item->barang?->spesifikasi,
                            'keterangan' => $item->barang?->asal_usul ?: $item->barang?->ket,
                        ];
                    })->values(),
                ];
            })
            ->sortBy(fn ($item) => strtolower((string) ($item['pegawai']['nama'] ?? '')))
            ->values();

        return response()->json([
            'data' => $grouped,
            'total_pegawai' => $grouped->count(),
            'total_aset_aktif' => $records->count(),
        ]);
    }

    private function ensureAllBarangHaveQrCode(): void
    {
        $barangs = Barang::query()
            ->select(['id', 'qr', 'qr_image_path'])
            ->get();

        foreach ($barangs as $barang) {
            $this->ensureQrCodeForBarang($barang);
        }
    }

    private function ensureQrCodeForBarang(Barang $barang): void
    {
        $scanUrl = url("/scan/{$barang->id}");
        $qrFilename = "qr-{$barang->id}.svg";
        $qrRelativePath = 'qr/' . $qrFilename;
        $qrPublicDir = public_path('storage/qr');
        $qrFullPath = $qrPublicDir . DIRECTORY_SEPARATOR . $qrFilename;

        $hasValidDbPath = !empty($barang->qr_image_path) && is_file(public_path('storage/' . $barang->qr_image_path));
        if ($hasValidDbPath && !empty($barang->qr)) {
            return;
        }

        try {
            if (!is_dir($qrPublicDir)) {
                mkdir($qrPublicDir, 0777, true);
            }

            if (!is_file($qrFullPath)) {
                QrCode::format('svg')
                    ->size(300)
                    ->margin(1)
                    ->generate($scanUrl, $qrFullPath);
            }

            if (is_file($qrFullPath)) {
                $barang->update([
                    'qr' => $scanUrl,
                    'qr_image_path' => $qrRelativePath,
                ]);
            }
        } catch (\Throwable $e) {
            Log::error("Gagal memastikan QR barang {$barang->id}: {$e->getMessage()}");
        }
    }

    /**
     * Download format pakta integritas versi Excel (template asli) untuk satu pegawai.
     */
    public function downloadExcel(Request $request, string $pegawaiId)
    {
        if (!$this->hasAccess()) {
            return response()->json(['message' => 'Tidak memiliki akses.'], 403);
        }

        $records = PeminjamanAsset::with([
            'pegawai:id,nama,username,bidang,pangkat_golongan,jabatan_id',
            'pegawai.jabatan:id,nama',
            'barang:id,nama,merek,tipe,kondisi,spesifikasi,asal_usul,ket',
        ])
            ->where('pegawai_id', $pegawaiId)
            ->where('is_pinjam', 1)
            ->whereIn('status', ['pending', 'disetujui'])
            ->orderBy('created_at')
            ->get();

        if ($records->isEmpty()) {
            return response()->json(['message' => 'Data pakta integritas tidak ditemukan untuk pegawai ini.'], 404);
        }

        $pegawai = $records->first()->pegawai;
        $tanggal = $this->resolvePrintDate($request);
        $rightMarginInch = $this->resolveRightMarginInch($request);
        $safeName = Str::slug((string) ($pegawai?->nama ?? 'pegawai'));
        if ($safeName === '') {
            $safeName = 'pegawai';
        }

        $ttdTemplate = base_path('docs/pakta integritas - ttd.xlsx');
        $lampiranTemplate = base_path('docs/pakta integritas - lampiran.xlsx');

        if (!is_file($ttdTemplate) || !is_file($lampiranTemplate)) {
            return response()->json(['message' => 'Template Excel pakta integritas tidak ditemukan.'], 500);
        }

        $tempDir = storage_path('app/temp');
        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $token = (string) Str::uuid();
        $xlsxPath = $tempDir . DIRECTORY_SEPARATOR . "pakta-integritas-{$safeName}-{$token}.xlsx";

        try {
            $ttdSpreadsheet = $this->buildTtdSpreadsheet($ttdTemplate, [
                'nama' => (string) ($pegawai?->nama ?? '-'),
                'nip' => 'NIP. ' . (string) ($pegawai?->username ?? '-'),
                'pangkat_golongan' => (string) ($pegawai?->pangkat_golongan ?? '-'),
                'jabatan' => (string) ($pegawai?->jabatan?->nama ?? '-'),
                'unit_kerja' => (string) ($pegawai?->bidang ?? '-'),
                'tanggal' => $tanggal,
            ], $rightMarginInch);

            $lampiranSpreadsheet = $this->buildLampiranSpreadsheet($lampiranTemplate, $records->map(function ($item) {
                $kondisi = (string) ($item->barang?->kondisi ?? '');
                $kondisiLabel = '-';
                if ($kondisi === 'baik') {
                    $kondisiLabel = 'B';
                } elseif ($kondisi === 'kurang_baik') {
                    $kondisiLabel = 'KB';
                } elseif ($kondisi === 'rusak_berat') {
                    $kondisiLabel = 'RB';
                }

                return [
                    'nama' => (string) ($item->barang?->nama ?? '-'),
                    'merek' => (string) ($item->barang?->merek ?? '-'),
                    'tipe' => (string) ($item->barang?->tipe ?? '-'),
                    'kondisi' => $kondisiLabel,
                    'spesifikasi' => (string) ($item->barang?->spesifikasi ?? '-'),
                    'keterangan' => (string) ($item->barang?->asal_usul ?: $item->barang?->ket ?: '-'),
                ];
            })->all(), $tanggal, [
                'nama' => (string) ($pegawai?->nama ?? '-'),
                'nip' => 'NIP. ' . (string) ($pegawai?->username ?? '-'),
            ], $rightMarginInch);

            $ttdSpreadsheet->addExternalSheet($lampiranSpreadsheet->getActiveSheet());
            $ttdSpreadsheet->setActiveSheetIndex(0);

            $writer = new Xlsx($ttdSpreadsheet);
            $writer->save($xlsxPath);

            $ttdSpreadsheet->disconnectWorksheets();
            $lampiranSpreadsheet->disconnectWorksheets();

            return response()->download($xlsxPath, "pakta-integritas-{$safeName}.xlsx")->deleteFileAfterSend(true);
        } catch (\Throwable $e) {
            @unlink($xlsxPath);

            return response()->json([
                'message' => 'Gagal membuat file Excel pakta integritas.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Download format pakta integritas versi PDF dari template Excel.
     */
    public function downloadPdf(Request $request, string $pegawaiId)
    {
        if (!$this->hasAccess()) {
            return response()->json(['message' => 'Tidak memiliki akses.'], 403);
        }

        $records = PeminjamanAsset::with([
            'pegawai:id,nama,username,bidang,pangkat_golongan,jabatan_id',
            'pegawai.jabatan:id,nama',
            'barang:id,nama,merek,tipe,kondisi,spesifikasi,asal_usul,ket',
        ])
            ->where('pegawai_id', $pegawaiId)
            ->where('is_pinjam', 1)
            ->whereIn('status', ['pending', 'disetujui'])
            ->orderBy('created_at')
            ->get();

        if ($records->isEmpty()) {
            return response()->json(['message' => 'Data pakta integritas tidak ditemukan untuk pegawai ini.'], 404);
        }

        $pegawai = $records->first()->pegawai;
        $tanggal = $this->resolvePrintDate($request);
        $rightMarginInch = $this->resolveRightMarginInch($request);
        $safeName = Str::slug((string) ($pegawai?->nama ?? 'pegawai'));
        if ($safeName === '') {
            $safeName = 'pegawai';
        }

        $ttdTemplate = base_path('docs/pakta integritas - ttd.xlsx');
        $lampiranTemplate = base_path('docs/pakta integritas - lampiran.xlsx');

        if (!is_file($ttdTemplate) || !is_file($lampiranTemplate)) {
            return response()->json(['message' => 'Template Excel pakta integritas tidak ditemukan.'], 500);
        }

        $tempDir = storage_path('app/temp');
        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $token = (string) Str::uuid();
        $pdfPath = $tempDir . DIRECTORY_SEPARATOR . "pakta-integritas-{$safeName}-{$token}.pdf";

        $pegawaiPayload = [
            'nama' => (string) ($pegawai?->nama ?? '-'),
            'nip' => 'NIP. ' . (string) ($pegawai?->username ?? '-'),
            'pangkat_golongan' => (string) ($pegawai?->pangkat_golongan ?? '-'),
            'jabatan' => (string) ($pegawai?->jabatan?->nama ?? '-'),
            'unit_kerja' => (string) ($pegawai?->bidang ?? '-'),
            'tanggal' => $tanggal,
        ];

        $asetPayload = $records->map(function ($item) {
            $kondisi = (string) ($item->barang?->kondisi ?? '');
            $kondisiLabel = '-';
            if ($kondisi === 'baik') {
                $kondisiLabel = 'B';
            } elseif ($kondisi === 'kurang_baik') {
                $kondisiLabel = 'KB';
            } elseif ($kondisi === 'rusak_berat') {
                $kondisiLabel = 'RB';
            }

            return [
                'nama' => (string) ($item->barang?->nama ?? '-'),
                'merek' => (string) ($item->barang?->merek ?? '-'),
                'tipe' => (string) ($item->barang?->tipe ?? '-'),
                'kondisi' => $kondisiLabel,
                'spesifikasi' => (string) ($item->barang?->spesifikasi ?? '-'),
                'keterangan' => (string) ($item->barang?->asal_usul ?: $item->barang?->ket ?: '-'),
            ];
        })->all();

        $ttdSpreadsheet = null;
        $lampiranSpreadsheet = null;

        try {
            $ttdSpreadsheet = $this->buildTtdSpreadsheet($ttdTemplate, $pegawaiPayload, $rightMarginInch);
            $lampiranSpreadsheet = $this->buildLampiranSpreadsheet($lampiranTemplate, $asetPayload, $tanggal, [
                'nama' => $pegawaiPayload['nama'],
                'nip' => $pegawaiPayload['nip'],
            ], $rightMarginInch);

            $ttdSpreadsheet->addExternalSheet($lampiranSpreadsheet->getActiveSheet());
            $ttdSpreadsheet->setActiveSheetIndex(0);

            $writer = new PdfWriter($ttdSpreadsheet);
            $writer->writeAllSheets();
            $writer->save($pdfPath);

            $ttdSpreadsheet->disconnectWorksheets();
            $lampiranSpreadsheet->disconnectWorksheets();

            return response()->download($pdfPath, "pakta-integritas-{$safeName}.pdf")->deleteFileAfterSend(true);
        } catch (\Throwable $e) {
            if ($ttdSpreadsheet instanceof Spreadsheet) {
                $ttdSpreadsheet->disconnectWorksheets();
            }
            if ($lampiranSpreadsheet instanceof Spreadsheet) {
                $lampiranSpreadsheet->disconnectWorksheets();
            }
            @unlink($pdfPath);

            return response()->json([
                'message' => 'Gagal membuat file PDF pakta integritas.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    private function hasAccess(): bool
    {
        $user = Auth::user();

        return (bool) ($user && in_array($user->role, self::ALLOWED_ROLES, true));
    }

    private function resolvePrintDate(Request $request): string
    {
        $rawDate = trim((string) $request->query('tanggal_cetak', ''));
        if ($rawDate === '') {
            return now()->locale('id')->translatedFormat('d F Y');
        }

        try {
            $date = Carbon::createFromFormat('Y-m-d', $rawDate)->startOfDay();

            return $date->locale('id')->translatedFormat('d F Y');
        } catch (\Throwable $e) {
            return now()->locale('id')->translatedFormat('d F Y');
        }
    }

    private function resolveRightMarginInch(Request $request): float
    {
        $rawMargin = trim((string) $request->query('margin_kanan_cm', ''));
        $defaultMarginCm = 0.1;

        if ($rawMargin === '') {
            return $defaultMarginCm / 2.54;
        }

        $normalized = str_replace(',', '.', $rawMargin);
        if (!is_numeric($normalized)) {
            return $defaultMarginCm / 2.54;
        }

        $marginCm = max(0.0, (float) $normalized);

        return $marginCm / 2.54;
    }

    private function buildTtdWorkbook(string $templatePath, string $outputPath, array $payload): void
    {
        $spreadsheet = $this->buildTtdSpreadsheet($templatePath, $payload, 0.1 / 2.54);

        $writer = new Xlsx($spreadsheet);
        $writer->save($outputPath);
        $spreadsheet->disconnectWorksheets();
    }

    private function buildTtdSpreadsheet(string $templatePath, array $payload, float $rightMarginInch): Spreadsheet
    {
        $spreadsheet = IOFactory::load($templatePath);
        $sheet = $spreadsheet->getActiveSheet();

        $this->applyTtdHeaderLayout($sheet);

        // Paksa kalimat pembuka jadi satu baris agar tidak terpecah saat export PDF.
        $sheet->mergeCells('A4:AF4');
        
        $sheet->setCellValue('A4', 'Yang bertanda tangan di bawah ini, saya :');
        $sheet->getStyle('A4:AF4')->getAlignment()
            ->setWrapText(false)
            ->setHorizontal(Alignment::HORIZONTAL_LEFT)
            ->setVertical(Alignment::VERTICAL_CENTER);

        $this->replaceSheetPlaceholders($sheet, [
            '$nama' => (string) ($payload['nama'] ?? '-'),
            '$nip' => (string) ($payload['nip'] ?? '-'),
            '$pangkat_golongan' => (string) ($payload['pangkat_golongan'] ?? '-'),
            '$jabatan' => (string) ($payload['jabatan'] ?? '-'),
            '$unit_kerja' => (string) ($payload['unit_kerja'] ?? '-'),
            '$organisasi_unit_kerja' => (string) ($payload['unit_kerja'] ?? '-'),
            '$tanggal' => (string) ($payload['tanggal'] ?? ''),
        ]);

        // Rapikan label biodata: tanpa karakter tambahan dan titik dua sejajar di kanan label.
        $sheet->setCellValue('A6', 'Nama');
        $sheet->setCellValue('A7', 'NIP');
        $sheet->setCellValue('A8', 'Pangkat/Golongan');
        $sheet->setCellValue('A9', 'Jabatan');
        $sheet->setCellValue('A10', '');

        if (!($sheet->getMergeCells()['K9:AF9'] ?? false)) {
            $sheet->mergeCells('K9:AF9');
        }

        $namaRaw = (string) ($payload['nama'] ?? '-');
        $nama = $this->toCamelCaseText($namaRaw);

        $pangkatGolonganRaw = (string) ($payload['pangkat_golongan'] ?? '-');
        $pangkatGolongan = preg_replace('/\s+/u', ' ', trim($pangkatGolonganRaw));
        if ($pangkatGolongan === null || $pangkatGolongan === '') {
            $pangkatGolongan = '-';
        }

        $unitKerjaRaw = (string) ($payload['unit_kerja'] ?? '-');
        $unitKerja = $this->toCamelCaseText($unitKerjaRaw);
        if ($unitKerja === null || $unitKerja === '') {
            $unitKerja = '-';
        }

        $jabatanRaw = (string) ($payload['jabatan'] ?? '-');
        $jabatanSingleLine = $this->toCamelCaseText($jabatanRaw);
        if ($jabatanSingleLine === null || $jabatanSingleLine === '') {
            $jabatanSingleLine = '-';
        }

        $jabatanBidang = trim($jabatanSingleLine . ' ' . $unitKerja);
        if ($jabatanBidang === '') {
            $jabatanBidang = '-';
        }

        $jabatanFitsSingleLine = mb_strlen($jabatanBidang) <= 42;

        $sheet->setCellValue('K6', $nama);
        $sheet->setCellValue('K7',  ((string) ($payload['nip'] ?? '-')));
        $sheet->setCellValue('K8', $pangkatGolongan);
        $sheet->setCellValue('K9', $jabatanBidang);
        $sheet->setCellValue('K10', '');
        $sheet->getStyle('K6:K8')->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_LEFT)
            ->setVertical(Alignment::VERTICAL_CENTER)
            ->setWrapText(false)
            ->setIndent(0);

        $sheet->getStyle('K9:AF9')->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_LEFT)
            ->setVertical(Alignment::VERTICAL_TOP)
            ->setWrapText(!$jabatanFitsSingleLine)
            ->setShrinkToFit($jabatanFitsSingleLine)
            ->setTextRotation(0)
            ->setIndent(0);

        $sheet->getStyle('K10:AF10')->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_LEFT)
            ->setVertical(Alignment::VERTICAL_CENTER)
            ->setWrapText(false)
            ->setShrinkToFit(false)
            ->setTextRotation(0)
            ->setIndent(0);

        // Buat isi naskah rata kiri-kanan.
        $sheet->getStyle('A12:AF20')->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_JUSTIFY)
            ->setVertical(Alignment::VERTICAL_TOP)
            ->setWrapText(true);

        // Margin halaman 1.5 cm di semua sisi.
        $marginInch = 1.5 / 2.54;
        $sheet->getPageMargins()->setTop($marginInch);
        $sheet->getPageMargins()->setBottom($marginInch);
        $sheet->getPageMargins()->setLeft(2 / 2.54);
        $sheet->getPageMargins()->setRight($rightMarginInch);

        // Batasi area cetak dan skala agar halaman TTD tidak memunculkan lembar kosong tambahan.
        $ttdLastRow = max($sheet->getHighestDataRow(), 26);
        $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_PORTRAIT);
        $sheet->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_A4);
        $sheet->getPageSetup()->setFitToPage(true);
        $sheet->getPageSetup()->setFitToWidth(1);
        $sheet->getPageSetup()->setFitToHeight(1);
        $sheet->getPageSetup()->setPrintArea("A1:AD{$ttdLastRow}");

        $sheet->getPageSetup()->setHorizontalCentered(false);
        $sheet->getPageSetup()->setVerticalCentered(false);

        return $spreadsheet;
    }

    private function applyTtdHeaderLayout(Worksheet $sheet): void
    {
        $drawings = $sheet->getDrawingCollection();
        for ($i = $drawings->count() - 1; $i >= 0; $i--) {
            $drawing = $drawings[$i];
            if (!method_exists($drawing, 'getCoordinates')) {
                continue;
            }

            $coordinates = str_replace('$', '', (string) $drawing->getCoordinates());
            if (!preg_match('/^[A-Z]+(\d+)$/', $coordinates, $matches)) {
                continue;
            }

            $row = (int) $matches[1];
            if ($row <= 2) {
                $drawings->offsetUnset($i);
            }
        }

        $judulUtama = (string) $sheet->getCell('A1')->getValue();
        $judulSub = (string) $sheet->getCell('A2')->getValue();

        if ($sheet->getMergeCells()['A1:AF1'] ?? false) {
            $sheet->unmergeCells('A1:AF1');
        }
        if ($sheet->getMergeCells()['A2:AF2'] ?? false) {
            $sheet->unmergeCells('A2:AF2');
        }

        // Bersihkan teks lama di area logo agar tidak menumpuk dengan gambar.
        $sheet->setCellValue('A1', '');
        $sheet->setCellValue('A2', '');

        $sheet->mergeCells('A1:F2');
        $sheet->mergeCells('G1:AF1');
        $sheet->mergeCells('G2:AF2');

        // Pastikan background area logo putih.
        $sheet->getStyle('A1:F2')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFFFFFFF');

        $sheet->setCellValue('G1', $judulUtama);
        $sheet->setCellValue('G2', $judulSub);
        $sheet->getStyle('G1:AF2')->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER)
            ->setVertical(Alignment::VERTICAL_CENTER)
            ->setWrapText(true);

        $logoPath = base_path('docs/logo-pemkab-mahulu-putih.png');
        if (!is_file($logoPath)) {
            $logoPath = base_path('docs/_extracted_ttd_img_1_1.png');
        }
        if (is_file($logoPath)) {
            $drawing = new Drawing();
            $drawing->setName('Logo Pakta Integritas');
            $drawing->setDescription('Logo resmi pada kop surat pakta integritas');
            $drawing->setPath($logoPath);
            $drawing->setCoordinates('A1');
            $drawing->setOffsetX(18);
            $drawing->setOffsetY(3);
            $drawing->setHeight(56);
            $drawing->setWorksheet($sheet);
        }
    }

    private function buildLampiranWorkbook(
        string $templatePath,
        string $outputPath,
        array $asetList,
        string $tanggal,
        array $pegawaiPayload
    ): void {
        $spreadsheet = $this->buildLampiranSpreadsheet($templatePath, $asetList, $tanggal, $pegawaiPayload, 0.1 / 2.54);

        $writer = new Xlsx($spreadsheet);
        $writer->save($outputPath);
        $spreadsheet->disconnectWorksheets();
    }

    private function buildLampiranSpreadsheet(
        string $templatePath,
        array $asetList,
        string $tanggal,
        array $pegawaiPayload,
        float $rightMarginInch
    ): Spreadsheet {
        $spreadsheet = IOFactory::load($templatePath);
        $sheet = $spreadsheet->getActiveSheet();

        $startRow = 4;
        $templateRows = 10;
        $count = max(count($asetList), 1);
        $extraRows = max($count - $templateRows, 0);

        if ($extraRows > 0) {
            $sheet->insertNewRowBefore(14, $extraRows);
        }

        $styleSource = 'A4:G4';
        for ($i = 0; $i < $count; $i++) {
            $rowIndex = $startRow + $i;
            $sheet->duplicateStyle($sheet->getStyle($styleSource), "A{$rowIndex}:G{$rowIndex}");

            $aset = $asetList[$i] ?? [
                'nama' => '-',
                'merek' => '-',
                'tipe' => '-',
                'kondisi' => '-',
                'spesifikasi' => '-',
                'keterangan' => '-',
            ];

            $sheet->setCellValue("A{$rowIndex}", $i + 1);
            $sheet->setCellValue("B{$rowIndex}", $aset['nama'] ?: '-');
            $sheet->setCellValue("C{$rowIndex}", $aset['merek'] ?: '-');
            $sheet->setCellValue("D{$rowIndex}", $aset['tipe'] ?: '-');
            $sheet->setCellValue("E{$rowIndex}", $aset['kondisi'] ?: '-');
            $sheet->setCellValue("F{$rowIndex}", $aset['spesifikasi'] ?: '-');
            $sheet->setCellValue("G{$rowIndex}", $aset['keterangan'] ?: '-');
        }

        // Pastikan semua garis tabel lampiran berwarna hitam.
        $tableLastRow = $startRow + $count - 1;
        $sheet->getStyle("A3:G{$tableLastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'],
                ],
            ],
        ]);

        $tanggalRow = 14 + $extraRows;
        $ttdLabelRow = 15 + $extraRows;
        $namaRow = 22 + $extraRows;
        $nipRow = 23 + $extraRows;

        $sheet->setCellValue("F{$tanggalRow}", "Ujoh Bilang, {$tanggal}");
        $sheet->setCellValue("F{$ttdLabelRow}", 'Yang Membuat Pernyataan,');
        $sheet->setCellValue("F{$namaRow}", (string) ($pegawaiPayload['nama'] ?? '-'));
        $sheet->setCellValue("F{$nipRow}", (string) ($pegawaiPayload['nip'] ?? '-'));

        // Lampiran wajib landscape sesuai format dokumen.
        $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);
        $sheet->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_A4);
        $sheet->getPageSetup()->setFitToPage(true);
        $sheet->getPageSetup()->setFitToWidth(1);
        $sheet->getPageSetup()->setFitToHeight(0);
        $sheet->getPageSetup()->setPrintArea("A1:G{$nipRow}");

        // Margin halaman 1.5 cm di semua sisi.
        $marginInch = 1.5 / 2.54;
        $sheet->getPageMargins()->setTop($marginInch);
        $sheet->getPageMargins()->setBottom($marginInch);
            $sheet->getPageMargins()->setLeft($marginInch);
        $sheet->getPageMargins()->setRight($rightMarginInch);
        $sheet->getPageSetup()->setHorizontalCentered(false);

        return $spreadsheet;
    }

    private function replaceSheetPlaceholders(Worksheet $sheet, array $replacements): void
    {
        $highestRow = $sheet->getHighestRow();
        $highestColumn = $sheet->getHighestColumn();
        $highestColumnIndex = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($highestColumn);

        for ($row = 1; $row <= $highestRow; $row++) {
            for ($column = 1; $column <= $highestColumnIndex; $column++) {
                $coordinate = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($column) . $row;
                $cell = $sheet->getCell($coordinate);
                $value = $cell->getValue();
                if (!is_string($value) || str_starts_with($value, '=')) {
                    continue;
                }

                $updated = str_replace(array_keys($replacements), array_values($replacements), $value);
                if ($updated !== $value) {
                    $cell->setValue($updated);
                }
            }
        }
    }

    private function toCamelCaseText(string $value): string
    {
        $normalized = preg_replace('/\s+/u', ' ', trim($value));
        if ($normalized === null || $normalized === '') {
            return '-';
        }

        return mb_convert_case($normalized, MB_CASE_TITLE, 'UTF-8');
    }
}
