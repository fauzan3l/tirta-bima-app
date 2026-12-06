<?php

namespace App\Services;

use App\Models\Berita;
use App\Models\Event;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class WhatsAppNotifier
{
    public function normalizePhone(?string $raw): ?string
    {
        if (empty($raw)) {
            return null;
        }

        $digits = preg_replace('/[^0-9]/', '', $raw);
        if (strlen($digits) < 9) {
            return null;
        }

        $countryCode = (string) config('services.fonnte.country_code', '62');

        if (str_starts_with($digits, '0')) {
            return $countryCode . substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return $countryCode . $digits;
        }

        return $digits;
    }

    /**
     * Kirim pesan broadcast ke seluruh anggota (atlet & pelatih) yang memiliki No. HP
     * menggunakan Fonnte API dengan jeda aman (delay 2-5 detik antar nomor).
     */
    public function broadcast(string $message): array
    {
        $token = config('services.fonnte.token');
        $endpoint = config('services.fonnte.endpoint', 'https://api.fonnte.com/send');

        if (empty($token)) {
            return [
                'sent'    => 0,
                'skipped' => true,
                'reason'  => 'FONNTE_TOKEN belum diatur di environment.',
            ];
        }

        $targets = User::whereNotNull('phone')
            ->where('phone', '!=', '')
            ->pluck('phone')
            ->map(fn ($p) => $this->normalizePhone($p))
            ->filter()
            ->unique()
            ->values();

        if ($targets->isEmpty()) {
            return [
                'sent'    => 0,
                'skipped' => true,
                'reason'  => 'Belum ada nomor WhatsApp anggota yang terdaftar.',
            ];
        }

        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'Authorization' => $token,
                ])
                ->asForm()
                ->post($endpoint, [
                    'target'      => $targets->implode(','),
                    'message'     => $message,
                    'delay'       => '2-5',
                    'countryCode' => (string) config('services.fonnte.country_code', '62'),
                ]);

            if (!$response->successful()) {
                Log::warning('Fonnte WhatsApp API gagal merespons sukses', [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);

                return [
                    'sent'    => 0,
                    'skipped' => false,
                    'reason'  => 'Gagal menghubungi gateway WhatsApp (HTTP ' . $response->status() . ').',
                ];
            }

            $json = $response->json();
            if (is_array($json) && array_key_exists('status', $json) && !$json['status']) {
                Log::warning('Fonnte mengembalikan status false', ['response' => $json]);
                return [
                    'sent'    => 0,
                    'skipped' => false,
                    'reason'  => $json['reason'] ?? 'Fonnte menolak pengiriman pesan.',
                ];
            }

            return [
                'sent'    => $targets->count(),
                'skipped' => false,
                'reason'  => null,
            ];
        } catch (\Throwable $e) {
            Log::error('Error pengiriman notifikasi WhatsApp Fonnte: ' . $e->getMessage());

            return [
                'sent'    => 0,
                'skipped' => false,
                'reason'  => 'Koneksi ke gateway WhatsApp gagal.',
            ];
        }
    }

    public function notifyNewEvent(Event $event): array
    {
        $mulai = Carbon::parse($event->tanggal_mulai, 'Asia/Jakarta')
            ->locale('id')
            ->translatedFormat('d F Y');

        $tanggalText = $mulai;
        if (!empty($event->tanggal_selesai) && $event->tanggal_selesai !== $event->tanggal_mulai) {
            $selesai = Carbon::parse($event->tanggal_selesai, 'Asia/Jakarta')
                ->locale('id')
                ->translatedFormat('d F Y');
            $tanggalText .= ' s/d ' . $selesai;
        }

        $url = rtrim((string) config('app.url', ''), '/') . '/event';

        $message = "*INFO EVENT BARU — TIRTA BIMA SWIMMING CLUB*\n\n"
            . "Halo Anggota Tirta Bima,\n"
            . "Ada jadwal event/kejuaraan baru yang telah ditambahkan:\n\n"
            . "• *Event:* {$event->nama_event}\n"
            . "• *Tingkat:* {$event->tingkat}\n"
            . "• *Tanggal:* {$tanggalText}\n"
            . "• *Lokasi:* {$event->lokasi}\n\n"
            . "Detail lengkap dapat dilihat di website:\n{$url}\n\n"
            . "_Pesan otomatis dari sistem Tirta Bima Swimming Club._";

        return $this->broadcast($message);
    }

    public function notifyNewBerita(Berita $berita): array
    {
        $tanggal = Carbon::parse($berita->tanggal, 'Asia/Jakarta')
            ->locale('id')
            ->translatedFormat('d F Y');

        $ringkasan = Str::limit(trim(preg_replace('/\s+/', ' ', (string) $berita->isi)), 220);
        $url = rtrim((string) config('app.url', ''), '/') . '/berita';

        $message = "*PENGUMUMAN / BERITA — TIRTA BIMA SWIMMING CLUB*\n\n"
            . "*[{$berita->kategori}] {$berita->judul}*\n"
            . "Tanggal: {$tanggal} · Oleh: " . ($berita->penulis ?? 'Pengurus Klub') . "\n\n"
            . "{$ringkasan}\n\n"
            . "Baca selengkapnya di website:\n{$url}\n\n"
            . "_Pesan otomatis dari sistem Tirta Bima Swimming Club._";

        return $this->broadcast($message);
    }
}
