<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
</head>

<body style="background:#f3f4f6;padding:40px;font-family:Arial,sans-serif;">

<div style="max-width:700px;margin:auto;background:white;border-radius:12px;overflow:hidden;box-shadow:0 0 15px rgba(0,0,0,.08);">

    <div style="background:#4F46E5;padding:30px;text-align:center;color:white;">

        <h1 style="margin:0;">
            📚 Smart Integrated Library System
        </h1>

    </div>

    <div style="padding:35px;">

        <h2>
            Hello {{ $borrowing->user->first_name }},
        </h2>

        <p>
            Your borrowing request has been
            <strong style="color:#16a34a;">APPROVED</strong>.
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
                <td style="padding:12px;border-bottom:1px solid #eee;">
                    <strong>Due Date</strong>
                </td>

                <td style="padding:12px;border-bottom:1px solid #eee;">
                    {{ \Carbon\Carbon::parse($borrowing->due_date)->format('d F Y') }}
                </td>
            </tr>

            <tr>
                <td style="padding:12px;">
                    <strong>Pickup Before</strong>
                </td>

                <td style="padding:12px;color:#dc2626;">
                    {{ \Carbon\Carbon::parse($borrowing->pickup_expired_at)->format('d F Y H:i') }}
                </td>
            </tr>

        </table>

        <div style="margin-top:35px;padding:20px;background:#FEF3C7;border-left:5px solid orange;border-radius:8px;">

            <strong>Important</strong>

            <br><br>

            Please collect your book before the pickup deadline.

            <br><br>

            If the book is not collected within <strong>12 hours</strong>,
            your borrowing request will be cancelled automatically.

        </div>

        <div style="margin-top:35px;text-align:center;">

            <a href="{{ url('/') }}"
                style="
                    background:#4F46E5;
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