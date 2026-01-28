<!DOCTYPE html>
<html>
<head>
    <title>Borrow Report</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/your-fontawesome-key.js" crossorigin="anonymous"></script>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fa;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-weight: bold;
        }
        .table {
            margin-top: 20px;
        }
        .table th {
            background-color: #007bff;
            color: white;
        }
        .table-hover tbody tr:hover {
            background-color: #f1f1f1;
        }
        .badge {
            font-size: 14px;
            padding: 6px 10px;
        }
        .status-pending {
            background-color: #ffc107;
            color: #fff;
        }
        .status-approved {
            background-color: #28a745;
            color: #fff;
        }
        .status-rejected {
            background-color: #dc3545;
            color: #fff;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2><i class="fas fa-book"></i> Borrow Report</h2>
        <table class="table table-hover table-bordered">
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
                    <td>#{{ $borrowRequest->id }}</td>
                    <td>{{ $borrowRequest->book->title }}</td>
                    <td>{{ $borrowRequest->user->name }}</td>
                    <td>{{ $borrowRequest->pickup_date }}</td>
                    <td>{{ $borrowRequest->return_date }}</td>
                    <td>
                        <span class="badge 
                            {{ $borrowRequest->status == 'pending' ? 'status-pending' : '' }}
                            {{ $borrowRequest->status == 'approved' ? 'status-approved' : '' }}
                            {{ $borrowRequest->status == 'rejected' ? 'status-rejected' : '' }}">
                            {{ ucfirst($borrowRequest->status) }}
                        </span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

</body>
</html>
