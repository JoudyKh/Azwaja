
<!DOCTYPE html>
<html lang="{{ \Illuminate\Support\Facades\App::getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ env('APP_NAME') }} - Notification</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        /* Fallback for email clients that don't support external fonts */
        body, table, td, a {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
        }

        table, td {
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }

        img {
            -ms-interpolation-mode: bicubic;
        }

        /* Reset styles */
        img {
            border: 0;
            height: auto;
            line-height: 100%;
            outline: none;
            text-decoration: none;
        }

        table {
            border-collapse: collapse !important;
        }

        body {
            height: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            background-color: #f4f4f4;
            font-family: 'Roboto', sans-serif;
        }

        /* Responsive styles */
        @media screen and (max-width: 600px) {
            .container {
                width: 100% !important;
                padding: 10px !important;
            }

            .header img {
                width: 100% !important;
                height: auto !important;
            }

            .button {
                width: 100% !important;
                padding: 15px !important;
            }
        }
    </style>
</head>
<body style="margin: 0 !important; padding: 0 !important; background-color: #f4f4f4;">
<table border="0" cellpadding="0" cellspacing="0" width="100%">

    <tr>
        <td bgcolor="#ffffff" align="center">
            <table border="0" cellpadding="0" cellspacing="0" width="600" class="container">
                <tr>
                    <td align="center" valign="top" style="padding: 40px 0 30px 0;" class="header">
                        <img src="{{ asset('images/logo.png') }}" alt="{{ env('APP_NAME') }}" width="200" style="display: block; font-family: 'Roboto', sans-serif; color: #ffffff; font-size: 28px;" border="0">
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    <!-- Body -->
    <tr>
        <td bgcolor="#f4f4f4" align="center" style="padding: 20px 10px;">
            <table border="0" cellpadding="0" cellspacing="0" width="600" class="container">
                <tr>
                    <td bgcolor="#ffffff" align="left" style="padding: 40px 30px 40px 30px; border-radius: 8px;">
                        <h1 style="margin: 0; font-size: 24px; font-weight: 700; line-height: 28px; color: #333333;">
                            {{ $details['title'] }}
                        </h1>
                        <p style="margin: 20px 0 30px 0; font-size: 16px; line-height: 24px; color: #555555;">
                            {{ $details['body'] }}
                        </p>

                        @if(isset($details['action']))
                        <table border="0" cellpadding="0" cellspacing="0" width="100%">
                            <tr>
                                <td align="center">
                                    <a href="{{ $details['action']['url'] }}" target="_blank" style="background-color: #1a73e8; color: #ffffff; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-size: 16px; font-weight: 600; display: inline-block;">
                                        {{ $details['action']['text'] }}
                                    </a>
                                </td>
                            </tr>
                        </table>
                        @endif

                        <p style="margin: 30px 0 0 0; font-size: 14px; line-height: 20px; color: #999999;">
                            Your code is valid only for 15 minutes from now. Thank you.
                        </p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    <!-- Footer -->
    <tr>
        <td bgcolor="#f4f4f4" align="center" style="padding: 30px 10px;">
            <table border="0" cellpadding="0" cellspacing="0" width="600" class="container">
                <tr>
                    <td bgcolor="#f4f4f4" align="center" style="padding: 0 0 20px 0; font-size: 12px; line-height: 18px; color: #888888;">
                        &copy; {{ date('Y') }} {{ env('APP_NAME') }}. All rights reserved.<br>
                        If you did not request this email, please ignore it.
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
