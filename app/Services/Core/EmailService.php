<?php

declare(strict_types=1);

namespace App\Services\Core;

use Config\Email;
use Config\Services;

/**
 * Email Notification Service
 * 
 * Service untuk mengirim notifikasi email ke anggota
 * Template-based email untuk berbagai jenis notifikasi
 */
class EmailService
{
    protected $email;
    protected $fromEmail;
    protected $fromName;
    protected $enabled;

    public function __construct()
    {
        $this->email = service('email');
        $config = config(Email::class);
        
        $this->fromEmail = $config->fromEmail ?? 'noreply@orgsys.local';
        $this->fromName = $config->fromName ?? 'OrgSys';
        $this->enabled = ($config->SMTPCrypto ?? 'tls') !== 'disabled';
    }

    /**
     * Kirim email notifikasi pembayaran denda berhasil
     */
    public function notifyDendaBayar(string $email, string $nama, float $jumlah, string $kodeTransaksi): bool
    {
        $subject = 'Konfirmasi Pembayaran Denda - ' . $kodeTransaksi;
        $body = $this->buildEmailTemplate('pembayaran', [
            'nama' => $nama,
            'jumlah' => number_format($jumlah, 0, ',', '.'),
            'kode' => $kodeTransaksi,
            'tanggal' => date('d/m/Y H:i'),
            'jenis' => 'Denda',
        ]);

        return $this->send($email, $subject, $body);
    }

    /**
     * Kirim email notifikasi pembayaran cicilan pinjaman berhasil
     */
    public function notifyCicilanBayar(string $email, string $nama, float $jumlah, string $kodePinjaman, float $sisaPinjaman): bool
    {
        $subject = 'Konfirmasi Pembayaran Cicilan - ' . $kodePinjaman;
        $body = $this->buildEmailTemplate('cicilan', [
            'nama' => $nama,
            'jumlah' => number_format($jumlah, 0, ',', '.'),
            'kode' => $kodePinjaman,
            'sisa' => number_format($sisaPinjaman, 0, ',', '.'),
            'tanggal' => date('d/m/Y H:i'),
        ]);

        return $this->send($email, $subject, $body);
    }

    /**
     * Kirim email notifikasi jadwal rotasi baru
     */
    public function notifyJadwalRotasiBaru(string $email, string $nama, string $jenisRotasi, string $tanggal): bool
    {
        $subject = 'Jadwal Rotasi Baru - ' . ucwords(str_replace('-', ' ', $jenisRotasi));
        $body = $this->buildEmailTemplate('jadwal_rotasi', [
            'nama' => $nama,
            'jenis' => ucwords(str_replace('-', ' ', $jenisRotasi)),
            'tanggal' => date('d/m/Y', strtotime($tanggal)),
        ]);

        return $this->send($email, $subject, $body);
    }

    /**
     * Kirim email notifikasi tagihan denda baru
     */
    public function notifyTagihanDenda(string $email, string $nama, float $jumlah, string $keterangan): bool
    {
        $subject = 'Tagihan Denda Baru';
        $body = $this->buildEmailTemplate('tagihan_denda', [
            'nama' => $nama,
            'jumlah' => number_format($jumlah, 0, ',', '.'),
            'keterangan' => $keterangan,
            'tanggal' => date('d/m/Y'),
        ]);

        return $this->send($email, $subject, $body);
    }

    /**
     * Kirim email welcome untuk anggota baru
     */
    public function notifyAnggotaBaru(string $email, string $nama, string $kodeAnggota): bool
    {
        $subject = 'Selamat Datang di OrgSys';
        $body = $this->buildEmailTemplate('welcome', [
            'nama' => $nama,
            'kode' => $kodeAnggota,
            'tanggal' => date('d/m/Y'),
        ]);

        return $this->send($email, $subject, $body);
    }

    /**
     * Kirim email reset password
     */
    public function notifyResetPassword(string $email, string $nama, string $token): bool
    {
        $resetLink = base_url('auth/reset/' . $token);
        $subject = 'Reset Password - OrgSys';
        $body = $this->buildEmailTemplate('reset_password', [
            'nama' => $nama,
            'link' => $resetLink,
            'expired' => date('d/m/Y H:i', strtotime('+1 hour')),
        ]);

        return $this->send($email, $subject, $body);
    }

    /**
     * Kirim email generic
     */
    public function send(string $to, string $subject, string $body): bool
    {
        if (!$this->enabled) {
            log_message('info', '[EmailService] Email disabled - would send to: ' . $to . ', subject: ' . $subject);
            return true; // Return true untuk development
        }

        try {
            $this->email->setFrom($this->fromEmail, $this->fromName);
            $this->email->setTo($to);
            $this->email->setSubject($subject);
            $this->email->setMessage($body);

            $result = $this->email->send();

            if (!$result) {
                log_message('error', '[EmailService] Failed to send email to: ' . $to);
            }

            return $result;
        } catch (\Throwable $e) {
            log_message('error', '[EmailService] Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Build email template
     * SECURITY: Semua user data di-escape dengan htmlspecialchars untuk mencegah XSS
     */
    protected function buildEmailTemplate(string $type, array $data): string
    {
        // XSS FIX: Escape semua user data sebelum masuk ke HTML
        $escape = function($value) {
            return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        };
        
        $header = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #2c3e50; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; background: #f9f9f9; }
        .footer { padding: 15px; text-align: center; font-size: 12px; color: #666; }
        .btn { display: inline-block; padding: 10px 20px; background: #3498db; color: white; text-decoration: none; border-radius: 5px; }
        .alert { padding: 15px; background: #e8f4f8; border-left: 4px solid #3498db; margin: 15px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>OrgSys - Sistem Manajemen Organisasi</h2>
        </div>
        <div class="content">';

        $footer = '
        </div>
        <div class="footer">
            <p>Email ini dikirim secara otomatis oleh OrgSys.</p>
            <p>Jangan balas email ini.</p>
        </div>
    </div>
</body>
</html>';

        // XSS FIX: Escape semua data user
        $content = match($type) {
            'pembayaran' => "
                <h3>Halo, " . $escape($data['nama']) . "!</h3>
                <div class='alert'>
                    <strong>Pembayaran " . $escape($data['jenis']) . " Berhasil</strong><br>
                    Nomor Transaksi: " . $escape($data['kode']) . "<br>
                    Jumlah: Rp " . $escape($data['jumlah']) . "<br>
                    Tanggal: " . $escape($data['tanggal']) . "
                </div>
                <p>Pembayaran Anda telah kami terima dan tercatat dalam sistem.</p>
            ",
            'cicilan' => "
                <h3>Halo, " . $escape($data['nama']) . "!</h3>
                <div class='alert'>
                    <strong>Pembayaran Cicilan Berhasil</strong><br>
                    Kode Pinjaman: " . $escape($data['kode']) . "<br>
                    Jumlah Bayar: Rp " . $escape($data['jumlah']) . "<br>
                    Sisa Pinjaman: Rp " . $escape($data['sisa']) . "<br>
                    Tanggal: " . $escape($data['tanggal']) . "
                </div>
            ",
            'jadwal_rotasi' => "
                <h3>Halo, " . $escape($data['nama']) . "!</h3>
                <div class='alert'>
                    <strong>Jadwal Rotasi Baru</strong><br>
                    Jenis: " . $escape($data['jenis']) . "<br>
                    Tanggal: " . $escape($data['tanggal']) . "
                </div>
                <p>Silakan cek jadwal rotasi Anda di portal anggota.</p>
            ",
            'tagihan_denda' => "
                <h3>Halo, " . $escape($data['nama']) . "!</h3>
                <div class='alert'>
                    <strong>Tagihan Denda Baru</strong><br>
                    Jumlah: Rp " . $escape($data['jumlah']) . "<br>
                    Keterangan: " . $escape($data['keterangan']) . "<br>
                    Tanggal: " . $escape($data['tanggal']) . "
                </div>
                <p>Segera lakukan pembayaran sebelum jatuh tempo.</p>
            ",
            'welcome' => "
                <h3>Selamat Datang, " . $escape($data['nama']) . "!</h3>
                <div class='alert'>
                    <strong>Akun Anggota Baru</strong><br>
                    Kode Anggota: " . $escape($data['kode']) . "<br>
                    Tanggal Bergabung: " . $escape($data['tanggal']) . "
                </div>
                <p>Selamat bergabung di sistem kami. Silakan login untuk melihat informasi lengkap.</p>
            ",
            'reset_password' => "
                <h3>Halo, " . $escape($data['nama']) . "!</h3>
                <p>Kami menerima permintaan reset password untuk akun Anda.</p>
                <p>Klik tombol di bawah untuk reset password:</p>
                <p style='text-align: center; margin: 30px 0;'>
                    <a href='" . $escape($data['link']) . "' class='btn'>Reset Password</a>
                </p>
                <p><small>Link ini akan expire pada: " . $escape($data['expired']) . "</small></p>
                <p>Jika Anda tidak meminta reset password, abaikan email ini.</p>
            ",
            default => "<p>Data: " . $escape(json_encode($data)) . "</p>"
        };

        return $header . $content . $footer;
    }
}
