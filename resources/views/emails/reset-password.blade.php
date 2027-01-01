<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - PSB Darussalam</title>
</head>
<body style="margin:0;padding:32px 16px;background-color:#ffffff;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#1f2328;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:520px;margin:0 auto;">
        <tr>
            <td align="center" style="padding-bottom:16px;">
                <img src="https://khafidzdev.my.id/storage/blogs/z2xNYbH6LwQv0WSO549FVInBfnuJTN7XrUxAMcQW.png" alt="Logo PSB Darussalam" width="56" height="56" style="display:block;width:56px;height:56px;object-fit:contain;border:0;">
            </td>
        </tr>
        <tr>
            <td align="center" style="padding-bottom:20px;">
                <h1 style="margin:0;font-size:22px;font-weight:400;line-height:1.35;color:#1f2328;">
                    Reset password Anda, <strong style="font-weight:700;">{{ $nama }}</strong>
                </h1>
            </td>
        </tr>
        <tr>
            <td>
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border:1px solid #d0d7de;border-radius:8px;background-color:#ffffff;">
                    <tr>
                        <td style="padding:24px 28px;">
                            <p style="margin:0 0 18px 0;font-size:14px;line-height:1.5;color:#1f2328;">
                                Kami menerima permintaan untuk mengatur ulang password akun PSB Darussalam Anda. Klik tombol di bawah ini untuk membuat password baru:
                            </p>

                            <div style="text-align:center;margin:22px 0 24px 0;">
                                <a href="{{ $url }}" style="display:inline-block;padding:12px 28px;background-color:#3b9a6d;color:#ffffff;font-size:14px;font-weight:600;text-decoration:none;border-radius:6px;">
                                    Reset Password
                                </a>
                            </div>

                            <p style="margin:0 0 14px 0;font-size:14px;line-height:1.5;color:#1f2328;">
                                Tautan ini berlaku selama <strong>{{ $expire }} menit</strong> dan hanya dapat digunakan satu kali.
                            </p>

                            <p style="margin:0 0 14px 0;font-size:14px;line-height:1.5;color:#1f2328;">
                                <strong>Jangan bagikan tautan ini kepada siapa pun:</strong> panitia PSB Darussalam tidak akan pernah meminta tautan atau password Anda.
                            </p>

                            <p style="margin:0;font-size:12px;line-height:1.5;color:#656d76;word-break:break-all;">
                                Jika tombol di atas tidak berfungsi, salin dan buka tautan berikut di browser Anda:<br>
                                <a href="{{ $url }}" style="color:#3b9a6d;">{{ $url }}</a>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td align="center" style="padding-top:20px;">
                <p style="margin:0;font-size:12px;line-height:1.5;color:#656d76;">
                    Jika Anda tidak merasa meminta reset password, silakan abaikan email ini.
                </p>
                <p style="margin:6px 0 0 0;font-size:12px;line-height:1.5;color:#656d76;">
                    &copy; {{ date('Y') }} Pondok Pesantren Darussalam - Kalibakung, Balapulang, Tegal
                </p>
            </td>
        </tr>
    </table>
</body>
</html>

