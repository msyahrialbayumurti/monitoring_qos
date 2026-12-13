<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kode OTP Reset Password</title>
</head>
<body style="margin:0;padding:0;background:#f3f6fc;color:#172b4d;font-family:Arial,Helvetica,sans-serif;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f3f6fc;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:520px;background:#ffffff;border:1px solid #e1e9f5;border-radius:18px;overflow:hidden;">
                    <tr>
                        <td style="padding:28px 30px;background:#0d2148;color:#ffffff;">
                            <div style="font-size:18px;font-weight:800;letter-spacing:.5px;">NETMONITOR</div>
                            <div style="margin-top:4px;color:#a9c5ec;font-size:11px;">Sistem Monitoring QoS Jaringan</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:30px;">
                            <p style="margin:0 0 14px;font-size:14px;">Halo <strong>{{ $recipientName }}</strong>,</p>
                            <p style="margin:0 0 22px;color:#5f7698;font-size:13px;line-height:1.7;">
                                Kami menerima permintaan reset password untuk akun NETMONITOR Anda.
                                Masukkan kode OTP berikut pada halaman verifikasi.
                            </p>

                            <div style="margin:0 0 22px;padding:18px;border:1px dashed #9dc3f7;border-radius:14px;background:#f3f8ff;text-align:center;">
                                <div style="margin-bottom:8px;color:#4e72a5;font-size:10px;font-weight:800;letter-spacing:.16em;text-transform:uppercase;">
                                    Kode OTP
                                </div>
                                <div style="color:#102f60;font-size:34px;font-weight:800;letter-spacing:10px;">
                                    {{ $otp }}
                                </div>
                            </div>

                            <p style="margin:0 0 10px;color:#5f7698;font-size:13px;line-height:1.7;">
                                Kode ini berlaku selama <strong>{{ $expiresInMinutes }} menit</strong>.
                                Jangan berikan kode ini kepada siapa pun.
                            </p>
                            <p style="margin:0;color:#8ba0be;font-size:12px;line-height:1.7;">
                                Jika Anda tidak meminta reset password, abaikan email ini.
                                Password akun tidak akan berubah tanpa kode OTP.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:18px 30px;border-top:1px solid #edf2fa;color:#8ba0be;font-size:10px;text-align:center;">
                            &copy; {{ now()->year }} NETMONITOR
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
