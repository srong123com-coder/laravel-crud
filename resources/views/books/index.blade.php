<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book List</title>

    <style>
        /* Modern System Font Stack & Reset */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            padding: 40px 20px;
            line-height: 1.5;
        }

        /* Container Layout */
        .container {
            max-width: 1100px;
            margin: 0 auto;
        }

        /* Header & Action Bar */
        .header-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        h1 {
            font-size: 28px;
            font-weight: 700;
            color: #0f172a;
        }

        /* Create Button */
        .btn-create {
            display: inline-flex;
            align-items: center;
            background-color: #4f46e5;
            color: white;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: background-color 0.2s;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .btn-create:hover {
            background-color: #4338ca;
        }

        /* Success Alert Flash Message */
        .success-alert {
            background-color: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 24px;
            font-size: 15px;
            font-weight: 500;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Modernized Cards and Data Tables */
        .table-card {
            background: white;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            /* Switched to left-align for human scannability */
        }

        th {
            background: #f8fafc;
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 14px 20px;
            border-bottom: 1px solid #e2e8f0;
        }

        td {
            padding: 16px 20px;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            font-size: 15px;
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
            /* Clean bottom row */
        }

        tr:hover td {
            background-color: #f8fafc;
            /* Subtle row highlight */
        }

        /* Utility column treatments */
        .col-id {
            color: #94a3b8;
            font-weight: 500;
            width: 60px;
        }

        .col-title {
            font-weight: 600;
            color: #0f172a;
        }

        .col-price {
            font-weight: 600;
            color: #0f172a;
        }

        .col-actions {
            text-align: right;
            width: 160px;
        }

        /* Action Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            padding: 6px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
        }

        .edit {
            background: #f1f5f9;
            color: #334155;
            margin-right: 4px;
        }

        .edit:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        .delete {
            background: #fef2f2;
            color: #991b1b;
        }

        .delete:hover {
            background: #fee2e2;
            color: #7f1d1d;
        }
    </style>
</head>

<body>

    <div class="container">

        <!-- Header Action Bar Structure -->
        <div class="header-bar">
            <h1>Books Management</h1>
            <a href="{{ route('book.create') }}" class="btn-create">
                <span style="margin-right: 6px; font-size: 16px;">+</span> Add New Book
            </a>
        </div>

        <!-- Feedback Banner Layer -->
        @if(session()->has('success'))
        <div class="success-alert">
            <span>✨ {{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" style="background: none; border: none; color: inherit; cursor: pointer; font-size: 16px;">&times;</button>
        </div>
        @endif

        <!-- Main Table Card Wrapper -->
        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Price</th>
                        <th>Description</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($books as $book)
                    <tr>
                        <td class="col-id">#{{ $book->id }}</td>
                        <td class="col-title">{{ $book->title }}</td>
                        <td>{{ $book->author }}</td>
                        <td class="col-price">${{ number_format($book->price, 2) }}</td>
                        <td style="color: #64748b; max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                            {{ $book->description }}
                        </td>

                        <td class="col-actions">
                            <a class="btn edit" href="{{ route('book.edit', $book->id) }}">Edit</a>

                            <form method="post" action="{{ route('book.destroy', $book->id) }}" style="display:inline;">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn delete" onclick="return confirm('Are you sure you want to delete this book permanently?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

</body>

</html>