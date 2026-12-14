<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
</head>

<body style="margin:0;padding:0;background:#f4f6f9;font-family:Arial,sans-serif;">

<div style="max-width:700px;margin:30px auto;background:#ffffff;border-radius:10px;overflow:hidden;box-shadow:0 2px 10px rgba(0,0,0,.08);">

    <div style="background:#DC2626;padding:30px;text-align:center;color:white;">

        <h1 style="margin:0;">
            📚 Smart Integrated Library System
        </h1>

    </div>

    <div style="padding:35px;">

        <h2>
            Hello {{ $borrowing->user->first_name }},
        </h2>

        <p>
            Unfortunately your borrowing request has been
            <strong style="color:#DC2626;">
                CANCELLED
            </strong>.
        </p>

        <table style="width:100%;border-collapse:collapse;margin-top:25px;">

            <tr>
                <td style="padding:12px;border-bottom:1px solid #eee;">
                    <strong>Book</strong>
                </td>

                <td style="padding:12px;border-bottom:1px solid #eee;">
                    {{ $borrowing->book->title }}
                </td>
            </tr>

            <tr>
                <td style="padding:12px;border-bottom:1px solid #eee;">
                    <strong>Author</strong>
                </td>

                <td style="padding:12px;border-bottom:1px solid #eee;">
                    {{ $borrowing->book->author }}
                </td>
            </tr>

            <tr>
                <td style="padding:12px;">
                    <strong>Reason</strong>
                </td>

                <td style="padding:12px;color:#DC2626;">
                    Book was not collected within 12 hours after approval.
                </td>
            </tr>

        </table>

        <div style="margin-top:35px;padding:20px;background:#FEE2E2;border-left:5px solid #DC2626;border-radius:8px;">

            <strong>Pickup Time Expired</strong>

            <br><br>

            Your borrowing request has been automatically cancelled.

            <br><br>

            If you still need this book, please submit a new borrowing request.

        </div>

        <div style="margin-top:35px;text-align:center;">

            <a href="{{ url('/') }}"
                style="
                    background:#DC2626;
                    color:white;
                    text-decoration:none;
                    padding:14px 28px;
                    border-radius:8px;
                    display:inline-block;
                    font-weight:bold;
                ">

                Open Library

            </a>

        </div>

    </div>

    <div style="padding:20px;background:#f8fafc;text-align:center;color:#888;font-size:13px;">

        Smart Integrated Library System

    </div>

</div>

</body>

</html>