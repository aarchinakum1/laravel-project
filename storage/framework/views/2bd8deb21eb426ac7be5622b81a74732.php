<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <title>Travel Reports</title>

    <style>
        @page {
            margin: 35px 35px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #333;
            font-size: 12px;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #0d6efd;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .header h1 {
            color: #0d6efd;
            font-size: 23px;
            margin-bottom: 5px;
        }

        .header h3 {
            margin-top: 5px;
        }

        .date {
            color: #777;
            font-size: 11px;
        }

        .section-title {
            background: #eef2ff;
            color: #084298;
            padding: 10px;
            margin-top: 22px;
            font-size: 15px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #f1f5f9;
            color: #333;
        }

        .total {
            color: #198754;
            font-weight: bold;
        }

        .confirmed {
            color: #198754;
            font-weight: bold;
        }

        .pending {
            color: #d39e00;
            font-weight: bold;
        }

        .cancelled {
            color: #dc3545;
            font-weight: bold;
        }

        .summary {
            background: #f8fafc;
            padding: 12px;
            margin-top: 15px;
            border: 1px solid #e2e8f0;
        }

        .footer {
            margin-top: 35px;
            text-align: center;
            color: #777;
            font-size: 10px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }

        .text-center {
            text-align: center;
        }
    </style>
</head>

<body>

    <!-- Header -->
    <div class="header">

        <h1>Travel Package Management System</h1>

        <h3>Reports & Analytics</h3>

        <p class="date">
            Generated On: <?php echo e(now()->format('d M Y, h:i A')); ?>

        </p>

    </div>

    <!-- Reports Overview -->
    <h3 class="section-title">Reports Overview</h3>

    <table>

        <tr>
            <th>Total Customers</th>
            <td><?php echo e($totalCustomers); ?></td>
        </tr>

        <tr>
            <th>Total Bookings</th>
            <td><?php echo e($totalBookings); ?></td>
        </tr>

        <tr>
            <th>Total Revenue</th>
            <td class="total">
                Rs. <?php echo e(number_format((float) $totalRevenue, 2)); ?>

            </td>
        </tr>

    </table>

    <!-- Booking Status -->
    <h3 class="section-title">Booking Status Report</h3>

    <table>

        <tr>
            <th>Booking Status</th>
            <th>Total Bookings</th>
        </tr>

        <tr>
            <td class="confirmed">Confirmed Bookings</td>
            <td><?php echo e($confirmedBookings); ?></td>
        </tr>

        <tr>
            <td class="pending">Pending Bookings</td>
            <td><?php echo e($pendingBookings); ?></td>
        </tr>

        <tr>
            <td class="cancelled">Cancelled Bookings</td>
            <td><?php echo e($cancelledBookings); ?></td>
        </tr>

    </table>

    <!-- Completion Rate -->
    <?php
        $completionRate = $totalBookings > 0
            ? round(($confirmedBookings / $totalBookings) * 100, 1)
            : 0;
    ?>

    <div class="summary">

        <strong>Booking Completion Rate:</strong>

        <span class="confirmed">
            <?php echo e($completionRate); ?>%
        </span>

    </div>

    <!-- Monthly Bookings -->
    <h3 class="section-title">
        Monthly Bookings - Last 6 Months
    </h3>

    <table>

        <tr>
            <th>Month</th>
            <th>Total Bookings</th>
        </tr>

        <?php $__currentLoopData = $monthlyLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

            <tr>
                <td><?php echo e($label); ?></td>

                <td>
                    <?php echo e($monthlyBookings[$index] ?? 0); ?>

                </td>
            </tr>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </table>

    <!-- Monthly Revenue -->
    <h3 class="section-title">
        Monthly Revenue - Last 6 Months
    </h3>

    <table>

        <tr>
            <th>Month</th>
            <th>Revenue</th>
        </tr>

        <?php $__currentLoopData = $monthlyLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

            <tr>
                <td><?php echo e($label); ?></td>

                <td class="total">
                    Rs. <?php echo e(number_format((float) ($monthlyRevenue[$index] ?? 0), 2)); ?>

                </td>
            </tr>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </table>

    <!-- Footer -->
    <div class="footer">

        Travel Package Management System

        <br>

        Admin Reports - Confidential

    </div>

</body>
</html>
<?php /**PATH C:\laragon\www\travel-package-management\resources\views/admin/reports/pdf.blade.php ENDPATH**/ ?>