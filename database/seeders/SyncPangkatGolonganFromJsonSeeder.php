<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class SyncPangkatGolonganFromJsonSeeder extends Seeder
{
    /**
     * Sinkronisasi Pangkat/Golongan dari docs/data_pegawai.json ke tabel users.
     */
    public function run(): void
    {
        $jsonPath = base_path('docs/data_pegawai.json');
        if (!is_file($jsonPath)) {
            $this->command?->warn('File docs/data_pegawai.json tidak ditemukan.');
            return;
        }

        $rows = json_decode((string) file_get_contents($jsonPath), true);
        if (!is_array($rows)) {
            $this->command?->error('Format JSON docs/data_pegawai.json tidak valid.');
            return;
        }

        $users = User::query()->get(['id', 'nama', 'username', 'pangkat_golongan']);

        $usersByNama = [];
        $usersByUsername = [];

        foreach ($users as $user) {
            $normalizedNama = $this->normalizeText($user->nama);
            if ($normalizedNama !== '') {
                $usersByNama[$normalizedNama] = $user;
            }

            $normalizedUsername = $this->normalizeDigits((string) $user->username);
            if ($normalizedUsername !== '') {
                $usersByUsername[$normalizedUsername] = $user;
            }
        }

        $updated = 0;
        $notMatched = 0;

        foreach ($rows as $row) {
            $nama = $this->normalizeText((string) ($row['Nama'] ?? ''));
            $nik = $this->normalizeDigits((string) ($row['NIK'] ?? ''));
            $pangkatGolongan = trim((string) ($row['Pangkat / Golongan'] ?? ''));

            if ($pangkatGolongan === '') {
                continue;
            }

            $targetUser = null;

            if ($nik !== '' && isset($usersByUsername[$nik])) {
                $targetUser = $usersByUsername[$nik];
            } elseif ($nama !== '' && isset($usersByNama[$nama])) {
                $targetUser = $usersByNama[$nama];
            }

            if (!$targetUser) {
                $notMatched++;
                continue;
            }

            if ((string) $targetUser->pangkat_golongan !== $pangkatGolongan) {
                $targetUser->update(['pangkat_golongan' => $pangkatGolongan]);
                $updated++;
            }
        }

        $this->command?->info("Sinkronisasi selesai. Updated: {$updated}, tidak match: {$notMatched}");
    }

    private function normalizeText(string $value): string
    {
        $value = preg_replace('/\s+/u', ' ', trim($value));
        return mb_strtolower((string) $value);
    }

    private function normalizeDigits(string $value): string
    {
        $digits = preg_replace('/\D+/', '', $value);
        return (string) $digits;
    }
}
