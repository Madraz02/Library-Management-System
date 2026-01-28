<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Report Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        .navbar {
            background-color: #004080;
            color: white;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-right: 20px;
        }

        .content {
            padding: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        textarea {
            height: 200px;
        }

        .button-container {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .button-container button {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .button-container .save {
            background-color: #007bff;
            color: white;
        }

        .button-container .submit {
            background-color: #28a745;
            color: white;
        }

        .button-container .delete {
            background-color: #dc3545;
            color: white;
        }

    </style>
</head>
<body>
    <div class="navbar">
        <div>Library Management System</div>
        <div>
            <a href="#">Dashboard</a>
            <a href="#">Book</a>
            <a href="#">User</a>
            <a href="#">Approvals</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="content">
        <h1>Admin Report Page</h1>
        <form>
            <div class="form-group">
                <label for="report-title">Report Title</label>
                <input type="text" id="report-title" name="report-title" placeholder="Enter report title">
            </div>
            
            <div class="form-group">
                <label for="report-writer">Wrote By</label>
                <input type="text" id="report-writer" name="report-writer" placeholder="Admin name">
            </div>

            <div class="form-group">
                <label for="report-date">Date</label>
                <input type="date" id="report-date" name="report-date">
            </div>

            <div class="form-group">
                <label for="receiver">Receiver</label>
                <select id="receiver" name="receiver">
                    <option value="">Select User</option>
                    <option value="user1">User 1</option>
                    <option value="user2">User 2</option>
                    <option value="user3">User 3</option>
                </select>
            </div>

            <div class="form-group">
                <label for="report-content">Report Content</label>
                <textarea id="report-content" name="report-content" placeholder="Type the report here..."></textarea>
            </div>

            <div class="button-container">
                <button type="button" class="save">Save</button>
                <button type="submit" class="submit">Submit</button>
                <button type="button" class="delete">Delete</button>
            </div>
        </form>
    </div>
</body>
</html>
