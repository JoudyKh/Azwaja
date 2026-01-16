<!-- resources/views/emails/notification.blade.php -->

<!DOCTYPE html>
<html lang="{{ \Illuminate\Support\Facades\App::getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $details['title'] }}</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        /* Reset Styles */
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

        /* General Styles */
        body {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            background-color: #f4f4f4;
            font-family: 'Roboto', sans-serif;
            color: #1f2937;
        }

        /* Container */
        .container {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        /* Header */
        .header {
            background-color: #9565995e;
            padding: 20px;
            text-align: center;
        }

        .header img {
            width: 150px;
            height: auto;
            border-radius: 8px;
        }

        /* Body */
        .body {
            padding: 40px 30px;
            text-align: center;
        }

        .body h1 {
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #333333;
        }

        .body p {
            font-size: 16px;
            line-height: 24px;
            margin-bottom: 30px;
            color: #555555;
        }

        /* Button */
        .button {
            background-color: #9565995e;
            color: #ffffff !important;
            padding: 15px 25px;
            text-decoration: none;
            border-radius: 30px;
            font-size: 16px;
            font-weight: 600;
            display: inline-block;
            transition: background-color 0.3s ease;
        }

        .button:hover {
            background-color: rgba(149, 101, 153, 0.67);
        }

        /* Footer */
        .footer {
            background-color: #f4f4f4;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #888888;
        }

        .footer a {
            color: #1a73e8;
            text-decoration: none;
        }

        .social-icons a {
            margin: 0 5px;
            display: inline-block;
        }

        .social-icons img {
            width: 24px;
            height: 24px;
        }

        /* Responsive Styles */
        @media screen and (max-width: 600px) {
            .container {
                width: 100% !important;
                border-radius: 0 !important;
                box-shadow: none !important;
            }

            .body {
                padding: 30px 20px !important;
            }

            .header img {
                width: 120px !important;
            }

            .button {
                width: 100% !important;
                padding: 15px !important;
                font-size: 18px !important;
            }
        }
    </style>
</head>
<body>
<table border="0" cellpadding="0" cellspacing="0" width="100%">
    <!-- Main Container -->
    <tr>
        <td align="center" bgcolor="#f4f4f4">
            <table border="0" cellpadding="0" cellspacing="0" width="600" class="container">
                <!-- Header -->
                <tr>
                    <td class="header">
                        <img src="{{ asset('images/logo.png') }}" alt="{{ env('APP_NAME') }} Logo">
                    </td>
                </tr>

                <!-- Body -->
                <tr>
                    <td class="body">
                        <h1>{{ $details['title'] }}</h1>
                        <p>{{ $details['body'] }}</p>

                        @if(isset($details['action']))
                        <a href="{{ $details['action']['url'] }}" class="button" target="_blank">
                            {{ $details['action']['text'] }}
                        </a>
                        @endif

                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td class="footer">
                        <p>&copy; {{ date('Y') }} {{ env('APP_NAME') }}. All rights reserved.</p>
                        <p>If you did not request this email, please ignore it.</p>
<!--                        <div class="social-icons">-->
<!--                            <a href="https://facebook.com/yourpage" target="_blank">-->
<!--                                <img src="{{ asset('images/facebook.png') }}" alt="Facebook">-->
<!--                            </a>-->
<!--                            <a href="https://twitter.com/yourprofile" target="_blank">-->
<!--                                <img src="{{ asset('images/twitter.png') }}" alt="Twitter">-->
<!--                            </a>-->
<!--                            <a href="https://instagram.com/yourprofile" target="_blank">-->
<!--                                <img src="{{ asset('images/instagram.png') }}" alt="Instagram">-->
<!--                            </a>-->
<!--                        </div>-->
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
