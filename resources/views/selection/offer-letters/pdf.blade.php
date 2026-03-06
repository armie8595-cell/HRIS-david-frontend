<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Offer Letter</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; margin: 0; color: #1a1a1a; font-size: 12pt; line-height: 1.6; }
        .header { background: #0D1B2A; color: white; padding: 24px 40px; margin-bottom: 36px; }
        .header h1 { margin: 0; font-size: 22px; letter-spacing: 1px; }
        .header p { margin: 4px 0 0; font-size: 11px; opacity: 0.75; }
        .content { padding: 0 40px; }
        .date { text-align: right; color: #555; margin-bottom: 24px; }
        .salutation { margin-bottom: 16px; }
        .body-text { margin-bottom: 16px; }
        .offer-box { background: #f8f9fa; border-left: 4px solid #F4A900; padding: 16px 20px; margin: 24px 0; border-radius: 0 6px 6px 0; }
        .offer-box table { width: 100%; border-collapse: collapse; }
        .offer-box td { padding: 6px 0; vertical-align: top; }
        .offer-box td:first-child { font-weight: bold; width: 40%; color: #333; }
        .benefits-title { font-weight: bold; margin-top: 16px; margin-bottom: 8px; }
        .benefits-list { padding-left: 20px; }
        .benefits-list li { margin-bottom: 4px; }
        .signature-block { margin-top: 48px; }
        .signature-block table { width: 100%; }
        .signature-block td { width: 50%; vertical-align: top; }
        .sig-line { border-top: 1px solid #333; margin-top: 40px; padding-top: 6px; font-size: 11pt; }
        .footer { margin-top: 40px; border-top: 1px solid #e0e0e0; padding-top: 12px; padding: 12px 40px 20px; font-size: 9pt; color: #888; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h1>i360 HCM</h1>
        <p>Human Capital Management System &nbsp;·&nbsp; Official Offer Letter</p>
    </div>

    <div class="content">
        <div class="date">{{ now()->format('F d, Y') }}</div>

        <div class="salutation">
            Dear <strong>{{ $offerLetter->applicant->full_name }}</strong>,
        </div>

        <div class="body-text">
            We are pleased to extend to you an offer of employment with <strong>i360 HCM</strong>.
            After careful consideration, we are confident that your skills and experience will be
            a valuable addition to our team.
        </div>

        <div class="offer-box">
            <table>
                <tr>
                    <td>Position:</td>
                    <td>{{ $offerLetter->jobPosting->title ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td>Monthly Salary:</td>
                    <td>₱{{ number_format($offerLetter->salary_offered, 2) }}</td>
                </tr>
                <tr>
                    <td>Start Date:</td>
                    <td>{{ $offerLetter->start_date?->format('F d, Y') }}</td>
                </tr>
                <tr>
                    <td>Response Deadline:</td>
                    <td>{{ $offerLetter->response_deadline?->format('F d, Y') }}</td>
                </tr>
            </table>
        </div>

        @if($offerLetter->benefits && count($offerLetter->benefits))
        <div class="benefits-title">Benefits Package:</div>
        <ul class="benefits-list">
            @foreach($offerLetter->benefits as $benefit)
            <li>{{ $benefit }}</li>
            @endforeach
        </ul>
        @endif

        @if($offerLetter->notes)
        <div class="body-text" style="margin-top:16px;">
            <strong>Additional Notes:</strong><br>
            {{ $offerLetter->notes }}
        </div>
        @endif

        <div class="body-text" style="margin-top:20px;">
            This offer is contingent upon the completion of standard pre-employment requirements.
            Please sign and return this letter on or before the response deadline above to confirm
            your acceptance of this offer.
        </div>

        <div class="body-text">
            We look forward to welcoming you to our team. If you have any questions, please reach
            out to the Human Resources department.
        </div>

        <div class="signature-block">
            <table>
                <tr>
                    <td>
                        <div class="sig-line">
                            {{ $offerLetter->issuedBy->full_name ?? 'HR Manager' }}<br>
                            <span style="color:#555;font-size:10pt;">Human Resources Department</span>
                        </div>
                    </td>
                    <td>
                        <div class="sig-line">
                            {{ $offerLetter->applicant->full_name }}<br>
                            <span style="color:#555;font-size:10pt;">Applicant's Signature &amp; Date</span>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <div class="footer">
        i360 HCM · Confidential Employment Offer · Generated on {{ now()->format('F d, Y') }}
    </div>
</body>
</html>
