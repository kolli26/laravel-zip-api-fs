<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Irányítószám export elkészült</title>
</head>
<body style="margin:0; padding:0; background-color:#f3f4f6; font-family:Arial, sans-serif; color:#111827;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f3f4f6; padding:24px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:620px; background:#ffffff; border:1px solid #e5e7eb; border-radius:12px; overflow:hidden;">
                    <tr>
                        <td style="padding:20px 24px; background:linear-gradient(135deg, #4f46e5, #4338ca); color:#ffffff;">
                            <h1 style="margin:0; font-size:20px; line-height:1.3;">Irányítószám export elkészült</h1>
                            <p style="margin:8px 0 0 0; font-size:13px; line-height:1.4; opacity:0.95;">A PDF csatolmányként érkezett ehhez az e-mailhez.</p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:24px;">
                            <p style="margin:0 0 16px 0; font-size:14px; line-height:1.6; color:#374151;">
                                Az exportálás sikeres volt. Az elkészült állományt megnyitva ellenőrizheted a szűrt eredményeket.
                            </p>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:separate; border-spacing:0; border:1px solid #e5e7eb; border-radius:10px; overflow:hidden;">
                                <tr>
                                    <td style="padding:12px 14px; background:#f9fafb; border-bottom:1px solid #e5e7eb; font-size:12px; color:#6b7280; width:40%;">Találatok száma</td>
                                    <td style="padding:12px 14px; border-bottom:1px solid #e5e7eb; font-size:14px; font-weight:600; color:#111827;">{{ $resultCount }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:12px 14px; background:#f9fafb; font-size:12px; color:#6b7280; width:40%;">Keresési feltétel</td>
                                    <td style="padding:12px 14px; font-size:14px; color:#111827;">
                                        @if ($search !== '')
                                            {{ $search }}
                                        @else
                                            Nincs megadva (teljes lista)
                                        @endif
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:16px 0 0 0; font-size:12px; line-height:1.5; color:#6b7280;">
                                Ha nem te kezdeményezted ezt az exportot, kérjük jelezd az alkalmazás adminisztrátorának.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
