<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>New Contact Message</title>
    <style>
        body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
        img { -ms-interpolation-mode: bicubic; }
        img { border: 0; height: auto; line-height: 100%; outline: none; text-decoration: none; }
        table { border-collapse: collapse !important; }
        body { height: 100% !important; margin: 0 !important; padding: 0 !important; width: 100% !important; }
        a[x-apple-data-detectors] {
            color: inherit !important;
            text-decoration: none !important;
            font-size: inherit !important;
            font-family: inherit !important;
            font-weight: inherit !important;
            line-height: inherit !important;
        }
        @media screen and (max-width: 525px) {
            .wrapper { width: 100% !important; padding: 0 15px !important; }
            .mobile-hide { display: none !important; }
            .padding { padding: 10px 5% !important; }
            .section-padding { padding: 10px 15px 10px 15px !important; }
            .mobile-padding { padding-left: 10px !important; padding-right: 10px !important; }
            .mobile-align-center { text-align: center !important; }
        }
    </style>
</head>
<body style="margin: 0 !important; padding: 0 !important; background-color: #f4f4f4;">

<div style="display: none; font-size: 1px; color: #fefefe; line-height: 1px; max-height: 0px; max-width: 0px; opacity: 0; overflow: hidden; mso-hide: all;">
    You have a new message from a customer.
</div>

<table border="0" cellpadding="0" cellspacing="0" width="100%">
    <tr>
        <td bgcolor="#f4f4f4" align="center" style="padding: 10px 15px 30px 15px;">
            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px;">
                <tr>
                    <td bgcolor="#ffffff" align="center" style="padding: 20px 30px 10px 30px; border-radius: 4px 4px 0px 0px;">
                        <img src="{{ config('app.url') }}/logo.png" alt="App Logo" width="150" style="display: block; border: 0;">
                    </td>
                </tr>
                <tr>
                    <td bgcolor="#ffffff" align="center" style="padding: 0px 30px 20px 30px; color: #111111; font-family: 'Arial', sans-serif; font-size: 24px; font-weight: bold; line-height: 24px;">
                        New Message for {{ config('app.name') }}
                    </td>
                </tr>
                <tr>
                    <td bgcolor="#ffffff" align="left" style="padding: 30px 30px 45px 30px; color: #666666; font-family: 'Arial', sans-serif; font-size: 16px; font-weight: 400; line-height: 25px;">
                        <p style="margin: 0; padding-bottom: 15px;">A user has submitted a new inquiry. Here are the details:</p>
                        <ul style="margin: 0; padding: 0; list-style-type: none;">
                            <li style="padding-bottom: 8px;"><strong>ID:</strong> {{ $data['id'] }}</li>
                            <li style="padding-bottom: 8px;"><strong>Full Name:</strong> {{ $data['full_name'] }}</li>
                            <li style="padding-bottom: 8px;"><strong>Email:</strong> {{ $data['email'] }}</li>
                            <li style="padding-bottom: 8px;"><strong>Subject:</strong> {{ $data['subject'] }}</li>
                            <li style="padding-bottom: 8px;"><strong>Status:</strong> {{ $data['status'] }}</li>
                        </ul>
                        <p style="margin-top: 20px;"><strong>Message:</strong></p>
                        <p style="margin: 0; padding-top: 5px; border-top: 1px solid #eeeeee;">{{ $data['message'] }}</p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td bgcolor="#f4f4f4" align="center" style="padding: 0px 15px 20px 15px;">
            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px;">
                <tr>
                    <td align="center" style="padding: 15px; color: #999999; font-family: 'Arial', sans-serif; font-size: 12px; line-height: 18px;">
                        This email was sent to you because a new message was submitted via your website's contact form.
                        <br>
                        <a href="{{ config('app.url') }}" style="color: #999999; text-decoration: underline;">{{ config('app.url') }}</a>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>