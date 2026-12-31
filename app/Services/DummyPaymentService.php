<?php

namespace App\Services;

use App\Models\Order;

class DummyPaymentService
{
    /**
     * Bangun data pembayaran dummy yang deterministik sesuai metode pembayaran pesanan.
     *
     * @return array<string, mixed>
     */
    public function build(Order $order): array
    {
        $method = $order->payment?->method ?? 'qris';
        $methodConfig = config("store.payment_methods.{$method}", [
            'label' => strtoupper(str_replace('_', ' ', $method)),
            'short' => strtoupper($method),
            'description' => 'Pembayaran dummy mode sandbox.',
        ]);

        $hashHex = hash('sha256', $order->order_number.'|'.$method.'|'.$order->total);
        $hashDigits = $this->hexToDigits($hashHex, 20);
        $phoneDigits = preg_replace('/\D+/', '', (string) ($order->address['phone'] ?? '')) ?: '';
        $customerName = (string) ($order->address['penerima'] ?? 'Pelanggan DoranMarketplace');

        $base = [
            'method' => $method,
            'label' => $methodConfig['label'],
            'short' => $methodConfig['short'],
            'description' => $methodConfig['description'],
            'merchant_name' => 'DoranMarketplace',
            'reference' => $order->payment?->provider_ref ?: 'INV-'.$order->order_number,
            'customer_name' => $customerName,
        ];

        return match ($method) {
            'va_bca' => array_merge($base, $this->buildBcaVa($order, $phoneDigits, $hashDigits, $customerName)),
            'va_mandiri' => array_merge($base, $this->buildMandiriVa($order, $phoneDigits, $hashDigits, $customerName)),
            'ewallet_gopay' => array_merge($base, $this->buildEwallet($order, $phoneDigits, $hashHex)),
            default => array_merge($base, $this->buildQris($order, $hashDigits, $hashHex)),
        };
    }

    /**
     * @return array<string, mixed>
     */
    private function buildQris(Order $order, string $hashDigits, string $hashHex): array
    {
        $nmid = 'ID1026'.substr($hashDigits, 0, 11);
        $crc = strtoupper(substr($hashHex, 0, 4));
        $payload = sprintf(
            '00020101021226580014ID.DORAN.WWW01189360091430000000010215%s54%02d%d5802ID5916DoranMarketplace6304%s',
            $order->order_number,
            strlen((string) $order->total),
            $order->total,
            $crc
        );

        return [
            'type' => 'qris',
            'nmid' => $nmid,
            'qr_payload' => $payload,
            'qr_svg' => $this->generateDummyQrSvg($payload),
            'qr_download_name' => 'QRIS-'.$order->order_number.'.svg',
            'supported_apps' => ['GoPay', 'OVO', 'DANA', 'ShopeePay', 'BCA Mobile', "Livin' by Mandiri", 'BRImo'],
            'instructions' => [
                [
                    'title' => 'Cara Bayar via QRIS (E-Wallet & Mobile Banking)',
                    'steps' => [
                        'Buka aplikasi e-wallet atau mobile banking yang mendukung QRIS.',
                        'Pilih menu Scan / Bayar QR lalu arahkan kamera ke kode QR di atas, atau unggah gambar QR yang sudah diunduh.',
                        'Pastikan nama merchant tampil sebagai DoranMarketplace dan nominal sesuai total tagihan.',
                        'Masukkan PIN transaksi Anda untuk menyelesaikan pembayaran.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function buildBcaVa(Order $order, string $phoneDigits, string $hashDigits, string $customerName): array
    {
        $companyCode = '3901';
        $subscriber = strlen($phoneDigits) >= 10
            ? substr($phoneDigits, -12)
            : substr($hashDigits, 0, 12);
        $subscriber = str_pad($subscriber, 12, substr($hashDigits, 0, 12), STR_PAD_LEFT);
        $vaRaw = $companyCode.$subscriber;

        return [
            'type' => 'va',
            'bank_name' => 'Bank Central Asia (BCA)',
            'bank_code' => 'BCA',
            'company_code' => $companyCode,
            'va_number_raw' => $vaRaw,
            'va_number_formatted' => trim(chunk_split($vaRaw, 4, ' ')),
            'account_name' => 'DoranMarketplace - '.$customerName,
            'instructions' => [
                [
                    'title' => 'm-BCA (BCA Mobile)',
                    'steps' => [
                        'Buka aplikasi BCA Mobile lalu pilih m-BCA dan login.',
                        'Pilih menu m-Transfer > BCA Virtual Account.',
                        'Masukkan Nomor Virtual Account BCA di atas lalu klik OK dan Send.',
                        'Periksa nama penerima DoranMarketplace dan nominal tagihan, lalu masukkan PIN m-BCA.',
                    ],
                ],
                [
                    'title' => 'KlikBCA (Internet Banking)',
                    'steps' => [
                        'Login ke KlikBCA Individual lalu pilih menu Transfer Dana.',
                        'Pilih Transfer ke BCA Virtual Account dan masukkan Nomor Virtual Account di atas.',
                        'Pastikan nominal sesuai total tagihan lalu lanjutkan konfirmasi dengan KeyBCA.',
                    ],
                ],
                [
                    'title' => 'ATM BCA',
                    'steps' => [
                        'Masukkan kartu ATM BCA dan PIN Anda.',
                        'Pilih Transaksi Lainnya > Transfer > Ke Rek BCA Virtual Account.',
                        'Masukkan Nomor Virtual Account, cek detail tagihan, lalu pilih Ya.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function buildMandiriVa(Order $order, string $phoneDigits, string $hashDigits, string $customerName): array
    {
        $companyCode = '88608';
        $subscriber = strlen($phoneDigits) >= 10
            ? substr($phoneDigits, -11)
            : substr($hashDigits, 0, 11);
        $subscriber = str_pad($subscriber, 11, substr($hashDigits, 0, 11), STR_PAD_LEFT);
        $vaRaw = $companyCode.$subscriber;
        $vaFormatted = $companyCode.' '.trim(chunk_split($subscriber, 4, ' '));

        return [
            'type' => 'va',
            'bank_name' => 'Bank Mandiri',
            'bank_code' => 'Mandiri',
            'company_code' => $companyCode,
            'va_number_raw' => $vaRaw,
            'va_number_formatted' => $vaFormatted,
            'account_name' => 'DoranMarketplace - '.$customerName,
            'instructions' => [
                [
                    'title' => "Livin' by Mandiri",
                    'steps' => [
                        "Buka aplikasi Livin' by Mandiri dan login ke akun Anda.",
                        'Pilih menu Bayar > cari penyedia jasa DoranMarketplace atau masukkan kode perusahaan 88608.',
                        'Masukkan Nomor Virtual Account Mandiri di atas lalu tekan Lanjutkan.',
                        'Periksa nominal tagihan dan konfirmasi dengan PIN Livin\' Anda.',
                    ],
                ],
                [
                    'title' => 'ATM Mandiri',
                    'steps' => [
                        'Masukkan kartu ATM Mandiri dan PIN Anda.',
                        'Pilih menu Bayar/Beli > Lainnya > Multi Payment.',
                        'Masukkan kode perusahaan 88608, lalu masukkan Nomor Virtual Account.',
                        'Konfirmasi detail tagihan DoranMarketplace dan tekan Ya.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function buildEwallet(Order $order, string $phoneDigits, string $hashHex): array
    {
        $paymentCode = 'EW-'.strtoupper(substr($hashHex, 0, 8));

        return [
            'type' => 'ewallet',
            'payment_code' => $paymentCode,
            'default_phone' => $phoneDigits ?: '081234567890',
            'providers' => [
                'gopay' => [
                    'name' => 'GoPay',
                    'tagline' => 'Verifikasi cepat via aplikasi Gojek / GoPay',
                    'prefix' => 'GP',
                ],
                'ovo' => [
                    'name' => 'OVO',
                    'tagline' => 'Notifikasi push langsung ke aplikasi OVO',
                    'prefix' => 'OV',
                ],
                'dana' => [
                    'name' => 'DANA',
                    'tagline' => 'Konfirmasi instan melalui aplikasi DANA',
                    'prefix' => 'DN',
                ],
            ],
            'instructions' => [
                [
                    'title' => 'Cara Bayar via GoPay / OVO / DANA',
                    'steps' => [
                        'Pilih dompet digital yang ingin digunakan (GoPay, OVO, atau DANA).',
                        'Pastikan nomor HP yang terdaftar di aplikasi e-wallet sudah benar.',
                        'Klik tombol Kirim Permintaan ke Aplikasi untuk memicu notifikasi pembayaran dummy.',
                        'Lakukan konfirmasi pembayaran di panel simulasi atau klik Konfirmasi Pembayaran Berhasil.',
                    ],
                ],
            ],
        ];
    }

    /**
     * Konversi string hex menjadi deretan digit numerik deterministik.
     */
    private function hexToDigits(string $hex, int $length): string
    {
        $digits = '';
        $hexLen = strlen($hex);

        for ($i = 0; $i < $hexLen && strlen($digits) < $length; $i += 2) {
            $pair = substr($hex, $i, 2);
            $digits .= str_pad((string) (hexdec($pair) % 100), 2, '0', STR_PAD_LEFT);
        }

        return substr($digits, 0, $length);
    }

    /**
     * Bangkitkan SVG QR Code dummy (25x25 modul dengan finder & alignment pattern standar).
     */
    private function generateDummyQrSvg(string $seed): string
    {
        $size = 25;
        $quiet = 2;
        $total = $size + ($quiet * 2);
        $matrix = array_fill(0, $size, array_fill(0, $size, false));
        $reserved = array_fill(0, $size, array_fill(0, $size, false));

        $placeFinder = static function (int $row, int $col) use (&$matrix, &$reserved, $size): void {
            for ($r = -1; $r <= 7; $r++) {
                for ($c = -1; $c <= 7; $c++) {
                    $nr = $row + $r;
                    $nc = $col + $c;
                    if ($nr < 0 || $nr >= $size || $nc < 0 || $nc >= $size) {
                        continue;
                    }
                    $reserved[$nr][$nc] = true;
                    if ($r === -1 || $r === 7 || $c === -1 || $c === 7) {
                        $matrix[$nr][$nc] = false;
                    } elseif ($r === 0 || $r === 6 || $c === 0 || $c === 6 || ($r >= 2 && $r <= 4 && $c >= 2 && $c <= 4)) {
                        $matrix[$nr][$nc] = true;
                    } else {
                        $matrix[$nr][$nc] = false;
                    }
                }
            }
        };

        $placeFinder(0, 0);
        $placeFinder(0, $size - 7);
        $placeFinder($size - 7, 0);

        // Alignment pattern (5x5) pada posisi (18, 18) untuk versi 2 (25x25)
        for ($r = -2; $r <= 2; $r++) {
            for ($c = -2; $c <= 2; $c++) {
                $nr = 18 + $r;
                $nc = 18 + $c;
                $reserved[$nr][$nc] = true;
                $matrix[$nr][$nc] = (max(abs($r), abs($c)) === 2) || ($r === 0 && $c === 0);
            }
        }

        // Timing patterns
        for ($i = 8; $i < $size - 8; $i++) {
            $reserved[6][$i] = true;
            $matrix[6][$i] = ($i % 2 === 0);
            $reserved[$i][6] = true;
            $matrix[$i][6] = ($i % 2 === 0);
        }

        // Isi modul data deterministik dari seed
        $bitStream = '';
        for ($block = 0; $block < 6; $block++) {
            $hash = hash('sha256', $seed.'#'.$block, true);
            for ($b = 0; $b < strlen($hash); $b++) {
                $bitStream .= str_pad(decbin(ord($hash[$b])), 8, '0', STR_PAD_LEFT);
            }
        }

        $bitIndex = 0;
        $bitCount = strlen($bitStream);
        for ($r = 0; $r < $size; $r++) {
            for ($c = 0; $c < $size; $c++) {
                if ($reserved[$r][$c]) {
                    continue;
                }
                $matrix[$r][$c] = $bitStream[$bitIndex % $bitCount] === '1';
                $bitIndex++;
            }
        }

        $rects = [];
        for ($r = 0; $r < $size; $r++) {
            for ($c = 0; $c < $size; $c++) {
                if ($matrix[$r][$c]) {
                    $x = $c + $quiet;
                    $y = $r + $quiet;
                    $rects[] = "<rect x=\"{$x}\" y=\"{$y}\" width=\"1\" height=\"1\"/>";
                }
            }
        }

        $rectsMarkup = implode('', $rects);

        return "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 {$total} {$total}\" shape-rendering=\"crispEdges\" role=\"img\" aria-label=\"Kode QRIS Dummy DoranMarketplace\" class=\"w-full h-full\"><rect width=\"{$total}\" height=\"{$total}\" fill=\"#FFFFFF\"/><g fill=\"#0F172A\">{$rectsMarkup}</g></svg>";
    }
}
