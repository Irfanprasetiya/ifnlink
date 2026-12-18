<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;

class BackupController extends Controller
{
    private function backupDirectory(): string
    {
        $dir = storage_path('app/backups');
        File::ensureDirectoryExists($dir, 0755, true);

        return $dir;
    }

    public function index()
    {
        $backupDir = $this->backupDirectory();

        $backups = collect(File::files($backupDir))
            ->filter(fn($file) => strtolower($file->getExtension()) === 'sql')
            ->sortByDesc(fn($file) => $file->getMTime())
            ->values()
            ->map(function ($file) {
                return [
                    'filename' => $file->getFilename(),
                    'size' => $this->formatSize($file->getSize()),
                    'bytes' => $file->getSize(),
                    'date' => \Carbon\Carbon::createFromTimestamp($file->getMTime())
                        ->locale('id')
                        ->translatedFormat('d M Y, H:i'),
                ];
            });

        $totalSize = $this->formatSize($backups->sum('bytes'));

        return view('developer.backup.index', compact('backups', 'totalSize'));
    }

    public function download()
    {
        ini_set('max_execution_time', '300');

        $backupDir = $this->backupDirectory();
        $filename = 'backup-omzetly-' . date('Y-m-d_H-i-s') . '.sql';
        $path = $backupDir . DIRECTORY_SEPARATOR . $filename;

        $dbName = DB::getDatabaseName();
        $tables = DB::select('SHOW TABLES');
        $pdo = DB::getPdo();

        $output = "-- Omzetly.id Database Backup\n";
        $output .= '-- Tanggal  : ' . now()->format('Y-m-d H:i:s') . " WIB\n";
        $output .= "-- Database : {$dbName}\n\n";
        $output .= "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n";
        $output .= "SET FOREIGN_KEY_CHECKS = 0;\n\n";

        foreach ($tables as $table) {
            $tableArray = (array) $table;
            $tableName = reset($tableArray);

            // Skip tabel log aktivitas agar ukuran file backup tetap ringkas
            if ($tableName === 'activity_logs') {
                continue;
            }

            $output .= "-- --------------------------------------------------------\n";
            $output .= "-- Struktur & data untuk tabel `{$tableName}`\n";
            $output .= "-- --------------------------------------------------------\n";
            $output .= "DROP TABLE IF EXISTS `{$tableName}`;\n";

            $createTable = DB::select("SHOW CREATE TABLE `{$tableName}`");
            $createArray = (array) $createTable[0];
            $createSql = $createArray['Create Table'] ?? end($createArray);
            $output .= $createSql . ";\n\n";

            $rows = DB::table($tableName)->get();

            if ($rows->isNotEmpty()) {
                $output .= "LOCK TABLES `{$tableName}` WRITE;\n";

                // Pecah per 250 baris agar aman dari limit max_allowed_packet MySQL
                foreach ($rows->chunk(250) as $chunk) {
                    $values = [];
                    foreach ($chunk as $row) {
                        $vals = array_map(function ($val) use ($pdo) {
                            if (is_null($val)) {
                                return 'NULL';
                            }
                            if (is_bool($val)) {
                                return $val ? '1' : '0';
                            }
                            if (is_int($val) || is_float($val)) {
                                return (string) $val;
                            }

                            return $pdo->quote((string) $val);
                        }, (array) $row);

                        $values[] = '(' . implode(', ', $vals) . ')';
                    }

                    $output .= "INSERT INTO `{$tableName}` VALUES\n" . implode(",\n", $values) . ";\n";
                }

                $output .= "UNLOCK TABLES;\n\n";
            }
        }

        $output .= "SET FOREIGN_KEY_CHECKS = 1;\n";

        File::put($path, $output);

        ActivityLog::log('backup', 'system', "Backup database dibuat: {$filename}");

        return Response::download($path, $filename, [
            'Content-Type' => 'application/sql',
        ])->deleteFileAfterSend(false);
    }

    /**
     * Unduh ulang file backup tersimpan secara aman (hanya developer terautentikasi)
     */
    public function downloadFile(string $filename)
    {
        $safeName = basename($filename);

        if (!str_ends_with(strtolower($safeName), '.sql')) {
            return back()->with('error', 'Format file backup tidak valid.');
        }

        $path = $this->backupDirectory() . DIRECTORY_SEPARATOR . $safeName;

        if (!File::exists($path)) {
            return back()->with('error', 'File backup tidak ditemukan.');
        }

        return Response::download($path, $safeName, [
            'Content-Type' => 'application/sql',
        ]);
    }

    public function restore(Request $request)
    {
        $request->validate([
            'backup_file' => ['required', 'file', 'max:51200'], // maks 50MB
        ]);

        $file = $request->file('backup_file');
        $ext = strtolower($file->getClientOriginalExtension());

        if (!in_array($ext, ['sql', 'txt'], true)) {
            return back()->with('error', 'File harus berformat .sql atau .txt.');
        }

        ini_set('max_execution_time', '300');

        try {
            $sql = File::get($file->getRealPath());
            $statements = $this->splitSqlStatements($sql);

            if (empty($statements)) {
                return back()->with('error', 'File backup kosong atau tidak berisi perintah SQL yang valid.');
            }

            DB::unprepared('SET FOREIGN_KEY_CHECKS = 0;');

            foreach ($statements as $statement) {
                DB::unprepared($statement . ';');
            }

            DB::unprepared('SET FOREIGN_KEY_CHECKS = 1;');

            ActivityLog::log('restore', 'system', 'Restore database dari file: ' . $file->getClientOriginalName());

            return back()->with('success', 'Database berhasil direstore dari file ' . $file->getClientOriginalName() . '!');
        } catch (\Throwable $e) {
            DB::unprepared('SET FOREIGN_KEY_CHECKS = 1;');

            ActivityLog::log('restore_failed', 'system', 'Gagal restore database: ' . $e->getMessage());

            return back()->with('error', 'Gagal restore database: ' . $e->getMessage());
        }
    }

    public function delete(string $filename)
    {
        $safeName = basename($filename);

        if (!str_ends_with(strtolower($safeName), '.sql')) {
            return back()->with('error', 'Nama file tidak valid.');
        }

        $path = $this->backupDirectory() . DIRECTORY_SEPARATOR . $safeName;

        if (File::exists($path)) {
            File::delete($path);
            ActivityLog::log('delete', 'backup', "Hapus file backup: {$safeName}");

            return back()->with('success', "File backup {$safeName} berhasil dihapus.");
        }

        return back()->with('error', 'File backup tidak ditemukan.');
    }

    /**
     * Memecah isi file SQL menjadi array statement yang aman terhadap titik koma di dalam string
     */
    private function splitSqlStatements(string $sql): array
    {
        $statements = [];
        $current = '';
        $inString = false;
        $stringChar = '';
        $length = strlen($sql);

        for ($i = 0; $i < $length; $i++) {
            $char = $sql[$i];
            $nextChar = $i + 1 < $length ? $sql[$i + 1] : '';

            // Lewati komentar baris (-- atau #) saat di luar string
            if (!$inString && (($char === '-' && $nextChar === '-') || $char === '#')) {
                while ($i < $length && $sql[$i] !== "\n") {
                    $i++;
                }
                continue;
            }

            // Lewati komentar blok (/* ... */) saat di luar string
            if (!$inString && $char === '/' && $nextChar === '*') {
                $i += 2;
                while ($i + 1 < $length && !($sql[$i] === '*' && $sql[$i + 1] === '/')) {
                    $i++;
                }
                $i++;
                continue;
            }

            // Deteksi masuk / keluar string literal
            if ($char === "'" || $char === '"') {
                if (!$inString) {
                    $inString = true;
                    $stringChar = $char;
                } elseif ($char === $stringChar) {
                    // Cek escape backslash (\" atau \')
                    $backslashCount = 0;
                    $j = $i - 1;
                    while ($j >= 0 && $sql[$j] === '\\') {
                        $backslashCount++;
                        $j--;
                    }

                    if ($backslashCount % 2 === 0) {
                        // Cek double quote escape ('')
                        if ($nextChar === $stringChar) {
                            $current .= $char . $nextChar;
                            $i++;
                            continue;
                        }
                        $inString = false;
                    }
                }
            }

            // Pisahkan perintah hanya pada titik koma di luar string
            if (!$inString && $char === ';') {
                $trimmed = trim($current);
                if ($trimmed !== '') {
                    $statements[] = $trimmed;
                }
                $current = '';
                continue;
            }

            $current .= $char;
        }

        $trimmed = trim($current);
        if ($trimmed !== '') {
            $statements[] = $trimmed;
        }

        return $statements;
    }

    private function formatSize(int $bytes): string
    {
        if ($bytes <= 0) {
            return '0 B';
        }

        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }
}