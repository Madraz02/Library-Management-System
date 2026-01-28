<!DOCTYPE html>
<html>
<head>
    <title>Borrow Report</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }
        .table {
            width: 100%;
            margin-top: 20px;
        }
        .table th, .table td {
            padding: 12px;
            text-align: left;
        }
        .table th {
            background-color: #f2f2f2;
            color: #333;
        }
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(0, 0, 0, 0.05);
        }
    </style>
</head>
<body>
    <h2>Borrow Report</h2>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Borrow ID</th>
                <th>Book Title</th>
                <th>User</th>
                <th>Borrow Date</th>
                <th>Due Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>#<?php echo e($borrowRequest->id); ?></td>
                <td><?php echo e($borrowRequest->book->title); ?></td>
                <td><?php echo e($borrowRequest->user->name); ?></td>
                <td><?php echo e($borrowRequest->pickup_date); ?></td>
                <td><?php echo e($borrowRequest->return_date); ?></td>
                <td><?php echo e(ucfirst($borrowRequest->status)); ?></td>
            </tr>
        </tbody>
    </table>
</body>
</html>
<?php /**PATH C:\laragon\www\LibraryMS\resources\views/admin/reports/borrowreport.blade.php ENDPATH**/ ?>