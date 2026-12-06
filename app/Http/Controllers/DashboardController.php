<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Attendance;
use App\Models\DataAtlet;
use App\Models\ProgramLatihan;
use App\Models\BestTime;
use App\Models\Event;
use App\Models\Berita;
use App\Services\WhatsAppNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DashboardController extends Controller
{
    private function encodeImageToDataUri(\Illuminate\Http\UploadedFile $file): string
    {
        $mime = $file->getMimeType() ?: 'image/jpeg';
        $binary = file_get_contents($file->getRealPath());
        return 'data:' . $mime . ';base64,' . base64_encode($binary);
    }

    private function resolveFotoUrl(?string $foto): ?string
    {
        if (empty($foto)) {
            return null;
        }
        return str_starts_with($foto, 'data:image/') ? $foto : asset($foto);
    }

    /**
     * Ubah string waktu (mis. 00:30.30, 00.30.30, 1:02.45, 30.30) ke centisecond (1/100 detik)
     * agar bisa dibandingkan secara akurat untuk Best Time.
     */
    private function parseWaktuToCentiseconds(?string $waktu): ?int
    {
        $raw = trim((string) $waktu);
        if ($raw === '') {
            return null;
        }

        // Format MM:SS.cc atau HH:MM:SS.cc
        if (str_contains($raw, ':')) {
            $parts = explode(':', $raw);
            if (count($parts) === 2) {
                $min = (int) $parts[0];
                $sec = (float) str_replace(',', '.', $parts[1]);
                return (int) round(($min * 60 + $sec) * 100);
            }
            if (count($parts) === 3) {
                $hr  = (int) $parts[0];
                $min = (int) $parts[1];
                $sec = (float) str_replace(',', '.', $parts[2]);
                return (int) round(($hr * 3600 + $min * 60 + $sec) * 100);
            }
        }

        // Format MM.SS.cc (mis. 00.30.30)
        $dotParts = explode('.', $raw);
        if (count($dotParts) === 3) {
            $min = (int) $dotParts[0];
            $sec = (int) $dotParts[1];
            $cs  = (int) str_pad(substr(preg_replace('/[^0-9]/', '', $dotParts[2]), 0, 2), 2, '0');
            return ($min * 60 + $sec) * 100 + $cs;
        }

        // Format SS.cc (mis. 30.30)
        if (is_numeric(str_replace(',', '.', $raw))) {
            return (int) round(((float) str_replace(',', '.', $raw)) * 100);
        }

        return null;
    }

    /**
     * Ambil seluruh data_atlet dan tentukan kelompok aktifnya berdasarkan kecocokan email
     * di tabel users (fallback ke data_atlet.kelompok jika email belum terdaftar di users).
     */
    private function getDataAtletWithResolvedKelompok(?string $filterKelompok = null)
    {
        $userKelompokByEmail = User::whereNotNull('email')
            ->get(['id', 'email', 'kelompok'])
            ->mapWithKeys(fn ($u) => [strtolower(trim((string) $u->email)) => $u->kelompok ?? 'Learn To Swim']);

        $all = DataAtlet::orderByDesc('id')->get()->map(function ($d) use ($userKelompokByEmail) {
            $emailKey = strtolower(trim((string) ($d->email ?? '')));
            $resolved = ($emailKey !== '' && $userKelompokByEmail->has($emailKey))
                ? $userKelompokByEmail->get($emailKey)
                : ($d->kelompok ?? 'Learn To Swim');

            $d->resolved_kelompok = $resolved;
            return $d;
        });

        if (!empty($filterKelompok) && strtolower($filterKelompok) !== 'all') {
            $target = strtolower(trim($filterKelompok));
            $all = $all->filter(fn ($d) => strtolower((string) $d->resolved_kelompok) === $target)->values();
        }

        return $all;
    }

    public function index(Request $request)
    {
        $role = Auth::user()->role ?? 'murid';

        $selectedDate = $request->query('date', Carbon::now('Asia/Jakarta')->toDateString());

        try {
            $parsedDate   = Carbon::parse($selectedDate, 'Asia/Jakarta');
            $selectedDate = $parsedDate->toDateString();
        } catch (\Exception $e) {
            $parsedDate   = Carbon::now('Asia/Jakarta');
            $selectedDate = $parsedDate->toDateString();
        }

        $formattedDate = $parsedDate->locale('id')->translatedFormat('d F Y');
        $events        = Event::orderBy('tanggal_mulai')->orderBy('id')->get();

        if ($role === 'admin') {
            $athletes = User::where('role', 'murid')
                ->orderBy('name')
                ->get(['id', 'name', 'email', 'phone', 'role', 'kelompok', 'barcode_token']);
            $coaches  = User::where('role', 'pelatih')
                ->orderBy('name')
                ->get(['id', 'name', 'email', 'phone', 'role', 'kelompok', 'barcode_token']);

            $athleteAttendances = Attendance::with('user:id,name,role,kelompok')
                ->whereHas('user', fn ($q) => $q->where('role', 'murid'))
                ->whereDate('date', $selectedDate)
                ->orderByDesc('time')
                ->get();

            $coachAttendances = Attendance::with('user:id,name,role,kelompok')
                ->whereHas('user', fn ($q) => $q->where('role', 'pelatih'))
                ->whereDate('date', $selectedDate)
                ->orderByDesc('time')
                ->get();

            $hadirHariIni = Attendance::whereDate('date', $selectedDate)
                ->whereIn('status', ['hadir', 'telat', 'HADIR', 'TELAT'])
                ->count();

            $beritas = Berita::orderByDesc('tanggal')->orderByDesc('id')->get();

            return view('dashboard/dashboard_admin', compact(
                'athletes',
                'coaches',
                'athleteAttendances',
                'coachAttendances',
                'hadirHariIni',
                'selectedDate',
                'formattedDate',
                'events',
                'beritas'
            ));
        } elseif ($role === 'pelatih') {
            $coachKelompok = Auth::user()->kelompok ?? 'Learn To Swim';
            $isChampions   = true;

            $athletes = User::where('role', 'murid')
                ->where('kelompok', $coachKelompok)
                ->orderBy('name')
                ->get(['id', 'name', 'email', 'kelompok']);

            $athleteAttendances = Attendance::with('user:id,name,role,kelompok')
                ->whereHas('user', fn ($q) => $q->where('role', 'murid')->where('kelompok', $coachKelompok))
                ->whereDate('date', $selectedDate)
                ->orderByDesc('time')
                ->get();

            $hadirHariIni = $athleteAttendances
                ->filter(fn ($a) => in_array(strtoupper((string) $a->status), ['HADIR', 'TELAT'], true))
                ->count();

            $dataAtlet = $this->getDataAtletWithResolvedKelompok();
            $coachDataAtletNames = $dataAtlet
                ->filter(fn ($d) => strtolower((string) $d->resolved_kelompok) === strtolower($coachKelompok))
                ->pluck('name');
            $athleteNames = $athletes->pluck('name')
                ->merge($coachDataAtletNames)
                ->filter()
                ->unique()
                ->values();

            $programs  = ProgramLatihan::select(['id', 'kelompok', 'fase', 'judul_minggu', 'target_event', 'alat', 'tanggal', 'file_path', 'file_name'])
                ->where('kelompok', 'like', $coachKelompok . '%')
                ->orderByDesc('tanggal')
                ->orderByDesc('id')
                ->get();

            $bestTimes = $athleteNames->isNotEmpty()
                ? BestTime::whereIn('nama_atlet', $athleteNames)
                    ->orderByDesc('tanggal')
                    ->orderByDesc('id')
                    ->get()
                : collect();

            $beritas   = Berita::orderByDesc('tanggal')->orderByDesc('id')->get();
            $myAttendances = Attendance::where('user_id', Auth::id())
                ->orderByDesc('date')
                ->orderByDesc('time')
                ->limit(30)
                ->get();

            return view('dashboard/dashboard_pelatih', compact(
                'athletes',
                'athleteAttendances',
                'myAttendances',
                'hadirHariIni',
                'dataAtlet',
                'programs',
                'bestTimes',
                'beritas',
                'events',
                'selectedDate',
                'formattedDate',
                'coachKelompok',
                'isChampions'
            ));
        } else {
            $user          = Auth::user();
            $muridKelompok = $user->kelompok ?? 'Learn To Swim';

            $myAttendances = Attendance::where('user_id', $user->id)
                ->orderByDesc('date')
                ->orderByDesc('time')
                ->limit(30)
                ->get();

            $totalHadir = Attendance::where('user_id', $user->id)
                ->whereIn('status', ['hadir', 'telat', 'HADIR', 'TELAT'])
                ->count();

            $totalIzinSakit = Attendance::where('user_id', $user->id)
                ->whereIn('status', ['izin', 'sakit', 'IZIN', 'SAKIT'])
                ->count();

            $myBestTimes = BestTime::where('nama_atlet', $user->name)
                ->orderByDesc('tanggal')
                ->orderByDesc('id')
                ->get();

            return view('dashboard/dashboard_murid', compact(
                'muridKelompok',
                'myAttendances',
                'totalHadir',
                'totalIzinSakit',
                'myBestTimes',
                'events',
                'formattedDate'
            ));
        }
    }

    public function storeDataAtlet(Request $request)
    {
        if (!in_array(Auth::user()?->role, ['pelatih', 'admin'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Khusus Pelatih atau Admin.',
            ], 403);
        }

        $coachKelompok = Auth::user()->kelompok ?? 'Learn To Swim';

        $validated = $request->validate([
            'id'           => 'nullable|integer|exists:data_atlet,id',
            'name'         => 'required|string|max:255',
            'nik'          => 'nullable|string|max:30',
            'nisnas'       => 'nullable|string|max:30',
            'ttl'          => 'nullable|string|max:100',
            'phone'        => 'nullable|string|max:20',
            'email'        => 'required|email|max:255',
            'tinggi_badan' => 'nullable|numeric',
            'berat_badan'  => 'nullable|numeric',
            'sekolah'      => 'nullable|string|max:150',
            'kelas'        => 'nullable|string|max:50',
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $matchedUser = User::whereRaw('LOWER(email) = ?', [strtolower(trim($validated['email']))])->first();
        $resolvedKelompok = $matchedUser?->kelompok ?? $coachKelompok;

        $payload = [
            'user_id'      => $matchedUser?->id,
            'name'         => $validated['name'],
            'kelompok'     => $resolvedKelompok,
            'nik'          => $validated['nik'] ?? null,
            'nisnas'       => $validated['nisnas'] ?? null,
            'ttl'          => $validated['ttl'] ?? null,
            'phone'        => $validated['phone'] ?? null,
            'email'        => $validated['email'],
            'tinggi_badan' => $validated['tinggi_badan'] ?? null,
            'berat_badan'  => $validated['berat_badan'] ?? null,
            'sekolah'      => $validated['sekolah'] ?? null,
            'kelas'        => $validated['kelas'] ?? null,
        ];

        $record = null;

        if (!empty($validated['id'])) {
            $record = DataAtlet::find($validated['id']);
        }

        if (!$record && $matchedUser) {
            $record = DataAtlet::where('user_id', $matchedUser->id)->first();
        }

        if (!$record) {
            $record = DataAtlet::whereRaw('LOWER(email) = ?', [strtolower(trim($validated['email']))])->first();
        }

        if ($request->hasFile('foto')) {
            if ($record && !empty($record->foto) && str_starts_with($record->foto, 'uploads/data_atlet/')) {
                $oldPath = public_path($record->foto);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }

            $payload['foto'] = $this->encodeImageToDataUri($request->file('foto'));
        }

        if ($record) {
            $record->update($payload);
        } else {
            $record = DataAtlet::create($payload);
        }

        $record->resolved_kelompok = $resolvedKelompok;

        return response()->json([
            'success'    => true,
            'message'    => 'Data atlet berhasil disimpan ke tabel data_atlet.',
            'data_atlet' => $record,
            'kelompok'   => $resolvedKelompok,
            'foto_url'   => $this->resolveFotoUrl($record->foto),
        ]);
    }

    public function deleteDataAtlet($id)
    {
        if (!in_array(Auth::user()?->role, ['pelatih', 'admin'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Khusus Pelatih atau Admin.',
            ], 403);
        }

        $record = DataAtlet::find($id);

        if (!$record) {
            return response()->json([
                'success' => false,
                'message' => 'Data atlet tidak ditemukan.',
            ], 404);
        }

        if (!empty($record->foto) && str_starts_with($record->foto, 'uploads/data_atlet/')) {
            $fullPath = public_path($record->foto);
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }

        $record->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data atlet berhasil dihapus.',
        ]);
    }

    public function exportDataAtlet(Request $request)
    {
        if (!in_array(Auth::user()?->role, ['pelatih', 'admin'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Khusus Pelatih atau Admin.',
            ], 403);
        }

        $filterKelompok = $request->query('kelompok', 'all');
        $labelKelompok = (!empty($filterKelompok) && strtolower($filterKelompok) !== 'all')
            ? $filterKelompok
            : 'Semua Kelompok';

        $rows = $this->getDataAtletWithResolvedKelompok($filterKelompok)
            ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
            ->values()
            ->map(function ($d) {
                return [
                    'id'           => $d->id,
                    'name'         => $d->name,
                    'kelompok'     => $d->resolved_kelompok ?? $d->kelompok ?? 'Learn To Swim',
                    'nik'          => $d->nik,
                    'nisnas'       => $d->nisnas,
                    'ttl'          => $d->ttl,
                    'phone'        => $d->phone,
                    'email'        => $d->email,
                    'tinggi_badan' => $d->tinggi_badan,
                    'berat_badan'  => $d->berat_badan,
                    'sekolah'      => $d->sekolah,
                    'kelas'        => $d->kelas,
                    'foto_url'     => $this->resolveFotoUrl($d->foto),
                ];
            })->values();

        return response()->json([
            'success'  => true,
            'kelompok' => $labelKelompok,
            'data'     => $rows,
        ]);
    }

    public function storeProgram(Request $request)
    {
        $user = Auth::user();
        $isAllowed = in_array(($user->role ?? ''), ['admin', 'pelatih'], true);

        if (!$isAllowed) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak. Khusus Pelatih atau Admin.'], 403);
        }

        $validated = $request->validate([
            'kelompok'     => 'required|string|max:100',
            'fase'         => 'nullable|string|max:150',
            'judul_minggu' => 'required|string|max:255',
            'target_event' => 'nullable|string|max:255',
            'alat'         => 'nullable|string|max:255',
            'tanggal'      => 'required|date',
            'file_program' => 'required|file|mimes:pdf,xls,xlsx,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        $fileName = null;
        $fileMime = null;
        $fileData = null;

        if ($request->hasFile('file_program')) {
            $file     = $request->file('file_program');
            $fileName = basename($file->getClientOriginalName());
            $fileMime = $file->getMimeType() ?: 'application/octet-stream';
            $fileData = base64_encode(file_get_contents($file->getRealPath()));
        }

        $program = ProgramLatihan::create([
            'kelompok'     => $validated['kelompok'],
            'fase'         => $validated['fase'] ?? null,
            'judul_minggu' => $validated['judul_minggu'],
            'target_event' => $validated['target_event'] ?? null,
            'alat'         => $validated['alat'] ?? null,
            'tanggal'      => $validated['tanggal'],
            'file_path'    => null,
            'file_name'    => $fileName,
            'file_mime'    => $fileMime,
            'file_data'    => $fileData,
        ]);

        if ($fileData) {
            $program->file_path = '/pelatih/program/' . $program->id . '/download';
            $program->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Program latihan dan file berhasil disimpan ke database.',
            'program' => $program,
        ]);
    }

    public function downloadProgram($id)
    {
        $program = ProgramLatihan::find($id);
        if (!$program) {
            abort(404, 'Program latihan tidak ditemukan.');
        }

        $safeName = preg_replace('/[^A-Za-z0-9.\-_ ]/', '_', $program->file_name ?: ('program_' . $program->id));

        if (!empty($program->file_data)) {
            $binary = base64_decode($program->file_data, true);
            if ($binary === false) {
                abort(404, 'File program tidak valid.');
            }
            $mime = $program->file_mime ?: 'application/octet-stream';

            return response($binary, 200, [
                'Content-Type'        => $mime,
                'Content-Disposition' => 'inline; filename="' . $safeName . '"',
            ]);
        }

        if (!empty($program->file_path) && str_starts_with(ltrim($program->file_path, '/'), 'uploads/')) {
            $fullPath = public_path(ltrim($program->file_path, '/'));
            if (File::exists($fullPath)) {
                return response()->file($fullPath);
            }
        }

        abort(404, 'File program tidak tersedia.');
    }

    public function deleteProgram($id)
    {
        $user = Auth::user();
        $isAllowed = in_array(($user->role ?? ''), ['admin', 'pelatih'], true);

        if (!$isAllowed) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak. Khusus Pelatih atau Admin.'], 403);
        }

        $program = ProgramLatihan::find($id);

        if (!$program) {
            return response()->json([
                'success' => false,
                'message' => 'Program tidak ditemukan.',
            ], 404);
        }

        if (($user->role ?? '') === 'pelatih') {
            $coachKelompok = strtolower($user->kelompok ?? 'Learn To Swim');
            if (!str_starts_with(strtolower((string) $program->kelompok), $coachKelompok)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses ditolak. Program ini bukan milik kelompok Anda.',
                ], 403);
            }
        }

        if ($program->file_path && str_starts_with(ltrim($program->file_path, '/'), 'uploads/')) {
            $fullPath = public_path(ltrim($program->file_path, '/'));
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }

        $program->delete();

        return response()->json([
            'success' => true,
            'message' => 'Program latihan berhasil dihapus.',
        ]);
    }

    public function storeBestTime(Request $request)
    {
        $user = Auth::user();
        $isAllowed = in_array(($user->role ?? ''), ['admin', 'pelatih'], true);

        if (!$isAllowed) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak. Khusus Pelatih atau Admin.'], 403);
        }

        $validated = $request->validate([
            'nama_atlet' => 'required|string|max:255',
            'gaya'       => 'required|string|max:50',
            'jarak'      => 'required|string|max:30',
            'waktu'      => 'required|string|max:30',
            'tanggal'    => 'required|date',
            'keterangan' => 'nullable|string|max:255',
        ]);

        if (($user->role ?? '') === 'pelatih') {
            $coachKelompok = $user->kelompok ?? 'Learn To Swim';
            $belongsToCoach = User::where('role', 'murid')
                ->where('kelompok', $coachKelompok)
                ->where('name', $validated['nama_atlet'])
                ->exists()
                || DataAtlet::where('kelompok', $coachKelompok)
                    ->where('name', $validated['nama_atlet'])
                    ->exists();

            if (!$belongsToCoach) {
                return response()->json([
                    'success' => false,
                    'message' => 'Atlet tersebut bukan berasal dari kelompok ' . $coachKelompok . '.',
                ], 403);
            }
        }

        $existingRecords = BestTime::where('nama_atlet', $validated['nama_atlet'])
            ->where('gaya', $validated['gaya'])
            ->where('jarak', $validated['jarak'])
            ->get();

        $newCs = $this->parseWaktuToCentiseconds($validated['waktu']);

        if ($existingRecords->isNotEmpty() && $newCs !== null) {
            $fastestExisting = null;
            $fastestCs = null;

            foreach ($existingRecords as $rec) {
                $recCs = $this->parseWaktuToCentiseconds($rec->waktu);
                if ($recCs !== null && ($fastestCs === null || $recCs < $fastestCs)) {
                    $fastestCs = $recCs;
                    $fastestExisting = $rec;
                }
            }

            // Jika sudah ada catatan yang lebih cepat atau sama, pertahankan rekor yang lebih cepat
            if ($fastestExisting && $fastestCs !== null && $newCs >= $fastestCs) {
                return response()->json([
                    'success'          => true,
                    'status_best_time' => 'kept_faster',
                    'message'          => 'Waktu ' . $validated['waktu'] . ' tercatat, namun Best Time tetap ' . $fastestExisting->waktu . ' (lebih cepat).',
                    'best_time'        => $fastestExisting,
                    'recorded_waktu'   => $validated['waktu'],
                    'replaced_ids'     => [],
                ]);
            }

            // Waktu baru lebih cepat -> hapus catatan lama dan ganti dengan yang baru
            $replacedIds = $existingRecords->pluck('id')->all();
            $previousWaktu = $fastestExisting?->waktu;
            BestTime::whereIn('id', $replacedIds)->delete();

            $bestTime = BestTime::create($validated);

            return response()->json([
                'success'          => true,
                'status_best_time' => 'updated',
                'message'          => 'Rekor baru! Best Time diperbarui' . ($previousWaktu ? (' dari ' . $previousWaktu . ' menjadi ' . $bestTime->waktu) : (' menjadi ' . $bestTime->waktu)) . '.',
                'best_time'        => $bestTime,
                'previous_waktu'   => $previousWaktu,
                'replaced_ids'     => $replacedIds,
            ]);
        }

        $bestTime = BestTime::create($validated);

        return response()->json([
            'success'          => true,
            'status_best_time' => 'created',
            'message'          => 'Catatan Best Time berhasil disimpan.',
            'best_time'        => $bestTime,
            'replaced_ids'     => [],
        ]);
    }

    public function deleteBestTime($id)
    {
        $user = Auth::user();
        $isAllowed = in_array(($user->role ?? ''), ['admin', 'pelatih'], true);

        if (!$isAllowed) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak. Khusus Pelatih atau Admin.'], 403);
        }

        $bestTime = BestTime::find($id);

        if (!$bestTime) {
            return response()->json([
                'success' => false,
                'message' => 'Data Best Time tidak ditemukan.',
            ], 404);
        }

        if (($user->role ?? '') === 'pelatih') {
            $coachKelompok = $user->kelompok ?? 'Learn To Swim';
            $belongsToCoach = User::where('role', 'murid')
                ->where('kelompok', $coachKelompok)
                ->where('name', $bestTime->nama_atlet)
                ->exists()
                || DataAtlet::where('kelompok', $coachKelompok)
                    ->where('name', $bestTime->nama_atlet)
                    ->exists();

            if (!$belongsToCoach) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses ditolak. Catatan Best Time ini bukan milik atlet kelompok Anda.',
                ], 403);
            }
        }

        $bestTime->delete();

        return response()->json([
            'success' => true,
            'message' => 'Catatan Best Time berhasil dihapus.',
        ]);
    }

public function storeEvent(Request $request)
    {
        $user = Auth::user();
        $isAllowed = in_array(($user->role ?? ''), ['admin', 'pelatih'], true);

        if (!$isAllowed) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak. Hanya Admin atau Pelatih yang dapat menambah event.'], 403);
        }

        $validated =$request->validate([
            'nama_event'      => 'required|string|max:255',
            'tingkat'         => 'required|string|max:100',
            'lokasi'          => 'required|string|max:255',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $event = Event::create($validated);

        $waResult = app(WhatsAppNotifier::class)->notifyNewEvent($event);
        $message = 'Event berhasil ditambahkan.';
        if (($waResult['sent'] ?? 0) > 0) {
            $message .= ' Notifikasi WhatsApp dikirim ke ' . $waResult['sent'] . ' anggota.';
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'event'   => $event,
            'wa'      => $waResult,
        ]);
    }

    public function deleteEvent($id)
    {
        $user = Auth::user();
        $isAllowed = in_array(($user->role ?? ''), ['admin', 'pelatih'], true);

        if (!$isAllowed) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak. Hanya Admin atau Pelatih yang dapat menghapus event.'], 403);
        }

        $event = Event::find($id);

        if (!$event) {
            return response()->json([
                'success' => false,
                'message' => 'Event tidak ditemukan.',
            ], 404);
        }

        $event->delete();

        return response()->json([
            'success' => true,
            'message' => 'Event berhasil dihapus.',
        ]);
    }

    public function storeBerita(Request $request)
    {
        $user = Auth::user();
        $isAllowed = in_array(($user->role ?? ''), ['admin', 'pelatih'], true);

        if (!$isAllowed) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak. Hanya Admin atau Pelatih yang dapat menambah berita.'], 403);
        }

        $validated = $request->validate([
            'judul'    => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'isi'      => 'required|string',
            'tanggal'  => 'required|date',
            'foto'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $fotoData = null;
        if ($request->hasFile('foto')) {
            $fotoData = $this->encodeImageToDataUri($request->file('foto'));
        }

        $berita = Berita::create([
            'user_id'  => $user->id,
            'judul'    => $validated['judul'],
            'kategori' => $validated['kategori'],
            'isi'      => $validated['isi'],
            'foto'     => $fotoData,
            'penulis'  => $user->name ?? 'Pelatih Klub',
            'tanggal'  => $validated['tanggal'],
        ]);

        $waResult = app(WhatsAppNotifier::class)->notifyNewBerita($berita);
        $message = 'Berita berhasil dipublikasikan ke beranda.';
        if (($waResult['sent'] ?? 0) > 0) {
            $message .= ' Notifikasi WhatsApp dikirim ke ' . $waResult['sent'] . ' anggota.';
        }

        return response()->json([
            'success'  => true,
            'message'  => $message,
            'berita'   => $berita,
            'foto_url' => $this->resolveFotoUrl($berita->foto),
            'wa'       => $waResult,
        ]);
    }

    public function deleteBerita($id)
    {
        $user = Auth::user();
        $isAllowed = in_array(($user->role ?? ''), ['admin', 'pelatih'], true);

        if (!$isAllowed) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $berita = Berita::find($id);

        if (!$berita) {
            return response()->json([
                'success' => false,
                'message' => 'Berita tidak ditemukan.',
            ], 404);
        }

        if (!empty($berita->foto) && str_starts_with($berita->foto, 'uploads/berita/')) {
            $fullPath = public_path($berita->foto);
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }

        $berita->delete();

        return response()->json([
            'success' => true,
            'message' => 'Berita berhasil dihapus.',
        ]);
    }

    public function updateProfile(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'phone'    => 'nullable|string|max:30',
            'password' => 'nullable|string|min:8|confirmed',
            'foto'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'password.min'       => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'foto.image'         => 'File harus berupa gambar.',
            'foto.mimes'         => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max'           => 'Ukuran foto maksimal 2MB.',
        ]);

        $user->name = $validated['name'];
        if (array_key_exists('phone', $validated)) {
            $user->phone = $validated['phone'];
        }

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        if ($request->hasFile('foto')) {
            if (!empty($user->foto) && str_starts_with($user->foto, 'uploads/profile/')) {
                $oldPath = public_path($user->foto);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }

            $user->foto = $this->encodeImageToDataUri($request->file('foto'));
        }

        $user->save();

        return response()->json([
            'success'  => true,
            'message'  => 'Pengaturan akun berhasil disimpan.',
            'user'     => [
                'name'  => $user->name,
                'phone' => $user->phone,
                'foto'  => $user->foto,
            ],
            'foto_url' => $this->resolveFotoUrl($user->foto),
        ]);
    }
}