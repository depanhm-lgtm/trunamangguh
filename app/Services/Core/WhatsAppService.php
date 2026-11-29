<?php namespace App\Services\Core;

use App\Models\System\PengaturanSistemModel;

class WhatsAppService
{
    private PengaturanSistemModel $pengaturan;

    public function __construct()
    {
        $this->pengaturan = new PengaturanSistemModel();
    }

    public function send(string $phone, string $message): array
    {
        $enabled = (bool) $this->pengaturan->getVal('whatsapp_gateway_enabled', false);
        $url = (string) $this->pengaturan->getVal('whatsapp_gateway_url', '');
        $token = (string) $this->pengaturan->getVal('whatsapp_gateway_token', '');

        if (!$enabled || $url === '' || $token === '') {
            return ['success' => false, 'message' => 'Gateway WhatsApp belum dikonfigurasi'];
        }

        $target = $this->normalizePhone($phone);
        if ($target === '') {
            return ['success' => false, 'message' => 'Nomor telepon tidak valid'];
        }

        try {
            $client = \Config\Services::curlrequest([
                'timeout' => 10,
                'http_errors' => false,
            ]);

            $resp = $client->post($url, [
                'headers' => [
                    'Authorization' => $token,
                    'Accept' => 'application/json',
                ],
                'form_params' => [
                    'target' => $target,
                    'message' => $message,
                ],
            ]);

            $code = (int) $resp->getStatusCode();
            if ($code >= 200 && $code < 300) {
                return ['success' => true];
            }

            return ['success' => false, 'message' => 'Gagal mengirim WhatsApp (HTTP ' . $code . ')'];
        } catch (\Throwable $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function buildWaMeLink(string $phone, string $message): string
    {
        $target = $this->normalizePhone($phone);
        if ($target === '') return '';
        return 'https://wa.me/' . rawurlencode($target) . '?text=' . rawurlencode($message);
    }

    private function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone);
        if ($digits === null) return '';
        if ($digits === '') return '';

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }
        if (str_starts_with($digits, '62')) {
            return $digits;
        }
        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }
        return $digits;
    }
}
