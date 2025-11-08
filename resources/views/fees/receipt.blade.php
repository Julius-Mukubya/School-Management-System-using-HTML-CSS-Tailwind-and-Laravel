<!DOCTYPE html>
<html>
<head>
    <title>Payment Receipt</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .header { text-align: center; margin-bottom: 30px; }
        .receipt-info { margin: 20px 0; }
        .receipt-info table { width: 100%; border-collapse: collapse; }
        .receipt-info td { padding: 8px; }
        .amount { font-size: 24px; font-weight: bold; color: #059669; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ get_setting('school_name', 'School Name') }}</h1>
        <p>{{ get_setting('school_address', 'School Address') }}</p>
        <h2>PAYMENT RECEIPT</h2>
    </div>
    
    <div class="receipt-info">
        <table>
            <tr>
                <td><strong>Receipt No:</strong></td>
                <td>{{ $payment->transaction_id }}</td>
                <td><strong>Date:</strong></td>
                <td>{{ $payment->payment_date->format('M d, Y') }}</td>
            </tr>
            <tr>
                <td><strong>Student:</strong></td>
                <td>{{ $payment->student->first_name }} {{ $payment->student->last_name }}</td>
                <td><strong>Admission No:</strong></td>
                <td>{{ $payment->student->admission_number }}</td>
            </tr>
            <tr>
                <td><strong>Class:</strong></td>
                <td>{{ $payment->student->class->class_name }}</td>
                <td><strong>Section:</strong></td>
                <td>{{ $payment->student->section->section_name }}</td>
            </tr>
            <tr>
                <td><strong>Fee Type:</strong></td>
                <td colspan="3">{{ $payment->studentFee->feeStructure->fee_type }}</td>
            </tr>
            <tr>
                <td><strong>Payment Method:</strong></td>
                <td>{{ ucfirst($payment->payment_method) }}</td>
                <td><strong>Reference:</strong></td>
                <td>{{ $payment->reference_number ?? 'N/A' }}</td>
            </tr>
        </table>
    </div>
    
    <div style="margin: 30px 0; padding: 20px; background: #f0f9ff; border-radius: 8px;">
        <p style="margin: 0;">Amount Paid:</p>
        <p class="amount">UGX {{ number_format($payment->amount_paid) }}</p>
    </div>
    
    <div style="margin-top: 50px;">
        <p><strong>Received By:</strong> {{ $payment->receivedBy->username }}</p>
        <p><strong>Signature:</strong> _____________________</p>
    </div>
    
    <div class="no-print" style="margin-top: 30px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #3b82f6; color: white; border: none; border-radius: 5px; cursor: pointer;">
            Print Receipt
        </button>
        <button onclick="window.close()" style="padding: 10px 20px; background: #6b7280; color: white; border: none; border-radius: 5px; cursor: pointer; margin-left: 10px;">
            Close
        </button>
    </div>
</body>
</html>