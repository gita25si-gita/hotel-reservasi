<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judul }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f6f1e7; font-family: 'Segoe UI', Arial, Helvetica, sans-serif; color: #3b4a45;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #f6f1e7; padding: 32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width: 620px; background-color: #ffffff; border: 1px solid #e5dcc8; border-radius: 6px; overflow: hidden; box-shadow: 0 2px 12px rgba(20, 50, 43, 0.06);">
                    {{-- Header Hotel Archata --}}
                    <tr>
                        <td style="background-color: #14322b; padding: 28px 32px; text-align: center; border-bottom: 4px solid #c9a45c;">
                            <div style="font-family: Georgia, 'Times New Roman', serif; font-size: 28px; font-weight: 700; letter-spacing: 5px; color: #c9a45c; text-transform: uppercase;">
                                ARCHATA
                            </div>
                            <div style="font-size: 11px; letter-spacing: 2.5px; color: #f6f1e7; text-transform: uppercase; margin-top: 6px; opacity: 0.9;">
                                Hotel &amp; Resort &middot; Pekanbaru
                            </div>
                        </td>
                    </tr>

                    {{-- Isi Utama --}}
                    <tr>
                        <td style="padding: 32px;">
                            @if(! empty($badgeLabel))
                                <div style="margin-bottom: 16px;">
                                    <span style="display: inline-block; padding: 5px 14px; border-radius: 999px; font-size: 12px; font-weight: 600; letter-spacing: 0.4px; background-color: {{ $badgeBg ?? '#e9ecef' }}; color: {{ $badgeColor ?? '#14322b' }};">
                                        {{ $badgeLabel }}
                                    </span>
                                </div>
                            @endif

                            <h1 style="font-family: Georgia, 'Times New Roman', serif; font-size: 24px; font-weight: 600; color: #14322b; margin: 0 0 16px 0; line-height: 1.3;">
                                {{ $judul }}
                            </h1>

                            <p style="font-size: 15px; line-height: 1.6; margin: 0 0 14px 0; color: #3b4a45;">
                                Halo <strong>{{ $namaTamu }}</strong>,
                            </p>

                            @foreach($paragraf as $teks)
                                <p style="font-size: 14.5px; line-height: 1.65; margin: 0 0 14px 0; color: #3b4a45;">
                                    {{ $teks }}
                                </p>
                            @endforeach

                            {{-- Ringkasan Reservasi --}}
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #f6f1e7; border: 1px solid #e5dcc8; border-radius: 4px; margin: 20px 0;">
                                <tr>
                                    <td style="padding: 16px 20px;">
                                        <div style="font-size: 11px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: #9c7b38; margin-bottom: 10px;">
                                            Detail Reservasi
                                        </div>
                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="font-size: 14px; color: #14322b;">
                                            @foreach($detailRows as $label => $nilai)
                                                <tr>
                                                    <td style="padding: 5px 0; color: #5c6b66; width: 42%; vertical-align: top;">{{ $label }}</td>
                                                    <td style="padding: 5px 0; font-weight: 600; text-align: right; color: #14322b;">{{ $nilai }}</td>
                                                </tr>
                                            @endforeach
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            {{-- Rincian Harga (Opsional - tampil pada bukti pemesanan) --}}
                            @if(! empty($priceRows))
                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border: 1px solid #e5dcc8; border-radius: 4px; margin: 20px 0;">
                                    <tr>
                                        <td style="padding: 16px 20px;">
                                            <div style="font-size: 11px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: #9c7b38; margin-bottom: 10px;">
                                                Rincian Harga
                                            </div>
                                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="font-size: 14px; color: #3b4a45;">
                                                @foreach($priceRows as $item)
                                                    <tr>
                                                        <td style="padding: 6px 0; border-bottom: 1px dashed #e5dcc8;">{{ $item['label'] }}</td>
                                                        <td style="padding: 6px 0; border-bottom: 1px dashed #e5dcc8; text-align: right; white-space: nowrap; font-weight: 500; color: {{ $item['color'] ?? '#14322b' }};">
                                                            {{ $item['nilai'] }}
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                <tr>
                                                    <td style="padding: 12px 0 2px 0; font-size: 15px; font-weight: 700; color: #14322b;">Total Pembayaran</td>
                                                    <td style="padding: 12px 0 2px 0; font-size: 17px; font-weight: 700; text-align: right; color: #14322b; white-space: nowrap;">
                                                        {{ $totalPembayaran }}
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                            @endif

                            {{-- Kotak Informasi Tambahan (Batas Bayar / Rekening / Catatan) --}}
                            @if(! empty($infoBox))
                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: {{ $infoBox['bg'] ?? '#fdf9f0' }}; border-left: 4px solid {{ $infoBox['border'] ?? '#c9a45c' }}; border-radius: 3px; margin: 20px 0;">
                                    <tr>
                                        <td style="padding: 14px 18px; font-size: 13.5px; line-height: 1.6; color: #14322b;">
                                            <div style="font-weight: 700; margin-bottom: 4px; color: {{ $infoBox['titleColor'] ?? '#14322b' }};">
                                                {{ $infoBox['title'] }}
                                            </div>
                                            @foreach($infoBox['lines'] as $baris)
                                                <div>{{ $baris }}</div>
                                            @endforeach
                                        </td>
                                    </tr>
                                </table>
                            @endif

                            {{-- Tombol Aksi --}}
                            @if(! empty($ctaText) && ! empty($ctaUrl))
                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin: 26px 0 12px 0;">
                                    <tr>
                                        <td align="center">
                                            <a href="{{ $ctaUrl }}" style="display: inline-block; background-color: #14322b; color: #ffffff; text-decoration: none; font-size: 13px; font-weight: 600; letter-spacing: 1.2px; text-transform: uppercase; padding: 14px 28px; border-radius: 4px; border: 1px solid #c9a45c;">
                                                {{ $ctaText }}
                                            </a>
                                        </td>
                                    </tr>
                                </table>
                                <p style="font-size: 12px; color: #7b8a85; text-align: center; margin: 8px 0 0 0; word-break: break-all;">
                                    Jika tombol di atas tidak berfungsi, salin tautan berikut ke browser Anda:<br>
                                    <a href="{{ $ctaUrl }}" style="color: #9c7b38;">{{ $ctaUrl }}</a>
                                </p>
                            @endif

                            <p style="font-size: 14px; line-height: 1.6; margin: 24px 0 0 0; color: #3b4a45;">
                                Salam hangat,<br>
                                <strong style="color: #14322b;">Tim Hotel Archata Pekanbaru</strong>
                            </p>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="background-color: #0e2520; padding: 20px 32px; text-align: center; font-size: 12px; line-height: 1.6; color: #d8d1c2;">
                            <div style="color: #c9a45c; font-weight: 600; letter-spacing: 1px; margin-bottom: 4px;">
                                Hotel Archata Pekanbaru
                            </div>
                            <div>info@archata.com &middot; +62 812 3456 7890</div>
                            <div style="margin-top: 8px; opacity: 0.75; font-size: 11px;">
                                Email ini dikirim secara otomatis oleh sistem reservasi Hotel Archata. Mohon tidak membalas langsung ke email ini.
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>