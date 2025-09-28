<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>کد تأیید حساب کاربری</title>
</head>
<body style="margin:0; padding:0; font-family:Tahoma, Arial, sans-serif; background-color:#f9fafb;">

<table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f9fafb; padding:40px 0;">
    <tr>
        <td align="center">

            <!-- Card -->
            <table width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.05); overflow:hidden;">
                <!-- Header -->
                <tr>
                    <td align="center" style="background-color:#4F46E5; padding:20px;">
                        <h1 style="margin:0; font-size:22px; color:#ffffff;">کد تأیید حساب کاربری</h1>
                    </td>
                </tr>

                <!-- Body -->
                <tr>
                    <td style="padding:30px; color:#374151; font-size:15px; line-height:1.8; text-align:right;">
                        <p style="margin:0 0 20px 0;">سلام 👋</p>
                        <p style="margin:0 0 20px 0;">
                            برای ورود به حساب کاربری خود، از کد زیر استفاده کنید:
                        </p>

                        <div style="text-align:center; margin:30px 0;">
                                <span style="display:inline-block; background-color:#EEF2FF; color:#4F46E5;
                                 font-size:26px; font-weight:bold; letter-spacing:6px; padding:12px 24px; border-radius:8px;">
                                    {{ $code }}
                                </span>
                        </div>

                        <p style="margin:0 0 10px 0;">
                            ⏳ این کد فقط <strong>۲ دقیقه</strong> اعتبار دارد.
                        </p>

                        <p style="margin:30px 0 0 0; font-size:13px; color:#6B7280;">
                            اگر این درخواست توسط شما انجام نشده است، لطفاً این ایمیل را نادیده بگیرید.
                        </p>
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td align="center" style="background-color:#F3F4F6; padding:15px; font-size:12px; color:#9CA3AF;">
                        © {{ date('Y') }} شرکت شما. تمامی حقوق محفوظ است.
                    </td>
                </tr>
            </table>
            <!-- End Card -->

        </td>
    </tr>
</table>

</body>
</html>
