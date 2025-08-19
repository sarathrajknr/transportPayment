{{-- filepath: d:\Laravel Ongoing Project Copy\Jyothierp De allocation\resources\views\student\receipt.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Transport Receipt</title>
    <style>
        @page {
            size: A4;
            margin: 15mm;
        }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            color: #333;
            font-size: 12px;
            line-height: 1.3;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .college-name {
            font-size: 20px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 3px;
        }
        .college-address {
            font-size: 10px;
            color: #666;
            margin-bottom: 8px;
            line-height: 1.2;
        }
        .receipt-title {
            font-size: 16px;
            font-weight: bold;
            color: #e74c3c;
            background: #f8f9fa;
            padding: 8px;
            border: 1px solid #ddd;
            margin-top: 10px;
        }
        .receipt-info {
            display: table;
            width: 100%;
            margin-bottom: 15px;
        }
        .receipt-info-left,
        .receipt-info-right {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            padding: 0 10px;
        }
        .info-row {
            margin-bottom: 5px;
            font-size: 11px;
        }
        .info-label {
            font-weight: bold;
            display: inline-block;
            width: 100px;
        }
        .details-section {
            display: table;
            width: 100%;
            margin-bottom: 15px;
        }
        .student-details,
        .transport-details {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            padding: 0 5px;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            font-size: 11px;
        }
        .details-table th,
        .details-table td {
            border: 1px solid #ddd;
            padding: 6px 8px;
            text-align: left;
        }
        .details-table th {
            background-color: #f2f2f2;
            font-weight: bold;
            font-size: 12px;
        }
        .section-header {
            background-color: #3498db;
            color: white;
            text-align: center;
            font-weight: bold;
        }
        .transport-header {
            background-color: #e74c3c;
            color: white;
            text-align: center;
            font-weight: bold;
        }
        .amount-section {
            background: #f8f9fa;
            padding: 10px;
            border: 1px solid #ddd;
            margin: 15px 0;
        }
        .amount-table {
            width: 100%;
            border: none;
            font-size: 12px;
        }
        .amount-table td {
            border: none;
            padding: 3px 5px;
        }
        .total-amount {
            font-size: 16px;
            font-weight: bold;
            color: #27ae60;
        }
        .footer-section {
            margin-top: 20px;
            display: table;
            width: 100%;
        }
        .footer-left {
            display: table-cell;
            width: 60%;
            vertical-align: top;
        }
        .footer-right {
            display: table-cell;
            width: 40%;
            text-align: center;
            vertical-align: top;
        }
        .signature-box {
            border: 1px solid #ddd;
            height: 60px;
            padding: 10px;
            margin-top: 10px;
        }
        .footer-note {
            font-size: 10px;
            color: #666;
            text-align: center;
            margin-top: 15px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .compact-row td {
            padding: 4px 8px;
        }
    </style>
</head>
<body>
    {{-- Header Section --}}
    <div class="header">
         {{-- Logo Section --}}
    {{-- Logo Section --}}
    <div class="logo-section" style="text-align: center; margin-bottom: 10px;">
        @if(file_exists(public_path('/assets/img/logoNew.png')))
            <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('/assets/img/logoNew.png'))) }}" 
                 alt="College Logo" 
                 style="height: 60px; width: auto;">
        @endif
    </div>
        <div class="college-name">VIMAL JYOTHI</div>
        <div class="college-address">
            ENGINEERING COLLEGE (AUTONOMOUS)<br>
            Jyothi Nagar, Chemperi, Kannur - 670632 | Affiliated to APJ Abdul Kalam Technological University<br>
            Phone: +91-9846423448 | Email: office@vjec.ac.in
        </div>
        <div class="receipt-title">TRANSPORT FEE RECEIPT</div>
    </div>

    {{-- Receipt Information --}}
    <div class="receipt-info">
        <div class="receipt-info-left">
            <div class="info-row">
                <span class="info-label">Receipt No:</span>
                <strong>{{ $receiptNo }}</strong>
            </div>
            <div class="info-row">
                <span class="info-label">Payment ID:</span>
                <strong>{{ $paymentId }}</strong>
            </div>
            <div class="info-row">
                <span class="info-label">Academic Year:</span>
                {{ date('Y') }}-{{ date('Y')+1 }}
            </div>
        </div>
        <div class="receipt-info-right">
            <div class="info-row">
                <span class="info-label">Paid Date:</span>
                {{ $payment->paid_date ? \Carbon\Carbon::parse($payment->paid_date)->format('d M Y') : $generatedDate }}
            </div>
            <div class="info-row">
                <span class="info-label">Payment Mode:</span>
                {{ ucfirst($payment->type) }}
            </div>
            <div class="info-row">
                <span class="info-label">Status:</span>
                <strong style="color: #27ae60;">PAID</strong>
            </div>
        </div>
    </div>

    {{-- Student & Transport Details Side by Side --}}
    <div class="details-section">
        {{-- Student Details --}}
        <div class="student-details">
            <table class="details-table">
                <tr>
                    <th colspan="2" class="section-header" style="color: #333;">STUDENT DETAILS</th>
                </tr>
                <tr class="compact-row">
                    <td><strong>Name</strong></td>
                    <td>{{ $student->name }}</td>
                </tr>
                <tr class="compact-row">
                    <td><strong>Admission No</strong></td>
                    <td>{{ $student->admission_no }}</td>
                </tr>
                <tr class="compact-row">
                    <td><strong>Course</strong></td>
                    <td>{{ $student->course }}</td>
                </tr>
                <tr class="compact-row">
                    <td><strong>Branch</strong></td>
                    <td>{{ $student->branch ?? 'N/A' }}</td>
                </tr>
                <tr class="compact-row">
                    <td><strong>Email</strong></td>
                    <td style="font-size: 10px;">{{ $student->email }}</td>
                </tr>
                <tr class="compact-row">
                    <td><strong>Phone</strong></td>
                    <td>{{ $student->phone ?? 'N/A' }}</td>
                </tr>
            </table>
        </div>

        {{-- Transport Details --}}
        <div class="transport-details">
            <table class="details-table">
                <tr>
                    <th colspan="2" class="transport-header" style="color: #333;">TRANSPORT DETAILS</th>
                </tr>
                <tr class="compact-row">
                    <td><strong>Route</strong></td>
                    <td style="font-size: 10px;">{{ $booking->route->title ?? 'N/A' }}</td>
                </tr>
                <tr class="compact-row">
                    <td><strong>Boarding Point</strong></td>
                    <td>{{ $booking->boardingPoint->title ?? 'N/A' }}</td>
                </tr>
                @if($booking->vehicle)
                <tr class="compact-row">
                    <td><strong>Bus Number</strong></td>
                    <td>{{ $booking->vehicle->busNo }}</td>
                </tr>
                @else
                <tr class="compact-row">
                    <td><strong>Bus Number</strong></td>
                    <td><em>To be assigned</em></td>
                </tr>
                @endif
                <tr class="compact-row">
                    <td><strong>Booking Date</strong></td>
                    <td>{{ $booking->created_at->format('d M Y') }}</td>
                </tr>
                {{-- <tr class="compact-row">
                    <td><strong>Razorpay ID</strong></td>
                    <td style="font-size: 9px;">{{ $payment->razorpay_payment_id ?? 'N/A' }}</td>
                </tr> --}}
            </table>
        </div>
    </div>

    {{-- Payment Amount Section --}}
    <div class="amount-section">
        <table class="amount-table">
            <tr>
                <td style="width: 70%;"><strong>Transport Fee:</strong></td>
                <td style="text-align: right;"><strong>{{ number_format($booking->fee, 2) }}</strong></td>
            </tr>
            @if($booking->feeReduction && $booking->feeReduction->reduction_amount > 0)
            <tr>
                <td>Less: Fee Reduction</td>
                <td style="text-align: right;">₹{{ number_format($booking->feeReduction->reduction_amount, 2) }}</td>
            </tr>
            @endif
            <tr style="border-top: 2px solid #333;">
                <td style="padding-top: 8px;"><strong>Total Amount Paid:</strong></td>
                <td style="text-align: right; padding-top: 8px;" class="total-amount">{{ number_format($payment->amount, 2) }}</td>
            </tr>
        </table>
    </div>

    {{-- Footer Section --}}
    <div class="footer-section">
        <div class="footer-left">
            <div style="font-size: 11px;">
                <strong>Payment Method:</strong> {{ ucfirst($payment->type) }}<br>
                <strong>Transaction Time:</strong> {{ $payment->paid_date ? \Carbon\Carbon::parse($payment->paid_date)->format('d M Y, h:i A') : 'N/A' }}<br>
                <strong>Generated On:</strong> {{ $generatedDate }}
            </div>
        </div>
        <div class="footer-right">
            <div class="signature-box">
                <div style="text-align: center; margin-top: 30px;">
                    <div style="border-top: 1px solid #333; padding-top: 5px; font-size: 11px;">
                        <strong>Authorized Signature</strong><br>
                        Transport Office
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Footer Note --}}
    <div class="footer-note">
        <strong>Note:</strong> This is a computer generated receipt. Please keep this receipt for your records.<br>
        For any queries, contact Transport Office: +91-9846423448 | Email: office@vjec.ac.in
    </div>
</body>
</html>