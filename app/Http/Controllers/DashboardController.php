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
            $athletes = User::where('role', 'murid')->orderBy('name')->get();
            $coaches  = User::where('role', 'pelatih')->orderBy('name')->get();

            $athleteAttendances = Attendance::with('user')
                ->whereHas('user', fn ($q) => $q->where('role', 'murid'))
                ->whereDate('date', $selectedDate)
                ->orderByDesc('time')
                ->get();

            $coachAttendances = Attendance::with('user')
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
                ->get();

            $athleteAttendances = Attendance::with('user')
                ->whereHas('user', fn ($q) => $q->where('role', 'murid')->where('kelompok', $coachKelompok))
                ->whereDate('date', $selectedDate)
                ->orderByDesc('time')
                ->get();

            $hadirHariIni = Attendance::whereHas('user', fn ($q) => $q->where('role', 'murid')->where('kelompok', $coachKelompok))
                ->whereDate('date', $selectedDate)
                ->whereIn('status', ['hadir', 'telat', 'HADIR', 'TELAT'])
                ->count();

            $dataAtlet = DataAtlet::where('kelompok', $coachKelompok)->orderByDesc('id')->get();
            $athleteNames = $athletes->pluck('name')
                ->merge($dataAtlet->pluck('name'))
                ->filter()
                ->unique()
                ->values();

            $programs  = ProgramLatihan::where('kelompok', 'like', $coachKelompok . '%')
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

        $matchedUser = User::where('email', $validated['email'])->first();

        $payload = [
            'user_id'      => $matchedUser?->id,
            'name'         => $validated['name'],
            'kelompok'     => $coachKelompok,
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
            $record = DataAtlet::where('id', $validated['id'])
                ->where('kelompok', $coachKelompok)
                ->first();
        }

        if (!$record && $matchedUser) {
            $record = DataAtlet::where('user_id', $matchedUser->id)->first();
        }

        if (!$record) {
            $record = DataAtlet::where('email', $validated['email'])->first();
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

        return response()->json([
            'success'    => true,
            'message'    => 'Data atlet berhasil disimpan ke tabel data_atlet.',
            'data_atlet' => $record,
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

        $coachKelompok = Auth::user()->kelompok ?? 'Learn To Swim';
        $record = DataAtlet::where('id', $id)->where('kelompok', $coachKelompok)->first();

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

    public function exportDataAtlet()
    {
        if (!in_array(Auth::user()?->role, ['pelatih', 'admin'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Khusus Pelatih atau Admin.',
            ], 403);
        }

        $coachKelompok = Auth::user()->kelompok ?? 'Learn To Swim';
        $query = DataAtlet::orderBy('name');
        if (Auth::user()->role === 'pelatih') {
            $query->where('kelompok', $coachKelompok);
        }

        $rows = $query->get()->map(function ($d) {
            return [
                'id'           => $d->id,
                'name'         => $d->name,
                'kelompok'     => $d->kelompok,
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
            'kelompok' => $coachKelompok,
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

        $bestTime = BestTime::create($validated);

        return response()->json([
            'success'   => true,
            'message'   => 'Catatan Best Time berhasil disimpan.',
            'best_time' => $bestTime,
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