<div style="background:#dc2626;padding:30px;text-align:center;color:white;">
    <h1 style="margin:0;">
        📚 Smart Integrated Library System
    </h1>
</div>

<div style="padding:35px;">

    <h2>
        Hello {{ $borrowing->user->first_name }},
    </h2>

    <p>
        We regret to inform you that your borrowing request has been
        <strong style="color:#dc2626;">REJECTED</strong>.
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
            <td style="padding:12px;">
                <strong>Author</strong>
            </td>

            <td style="padding:12px;">
                {{ $borrowing->book->author }}
            </td>
        </tr>

    </table>

    <div style="margin-top:35px;padding:20px;background:#FEE2E2;border-left:5px solid #dc2626;border-radius:8px;">

        Your borrowing request could not be approved.

        <br><br>

        If you believe this was a mistake, please contact the library administrator.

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
                font-weight:bold;">

            Open Library

        </a>

    </div>

</div>

<div style="padding:20px;background:#f8fafc;text-align:center;color:#888;font-size:13px;">

    Smart Integrated Library System

</div>