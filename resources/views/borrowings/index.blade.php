<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrowing Records</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        h1 {
            color: #1e293b;
        }

        .button {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 10px 16px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .back {
            display: inline-block;
            background: #64748b;
            color: white;
            padding: 10px 16px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .filter-form input,
        .filter-form select {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .filter-form input {
            flex: 1;
            min-width: 200px;
        }

        .filter-form button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 5px;
            cursor: pointer;
        }

        .clear-button {
            color: #64748b;
            padding: 10px;
            text-decoration: none;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #1e293b;
            color: white;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            margin-bottom: 15px;
        }

        .status {
            padding: 5px 9px;
            border-radius: 5px;
            font-size: 13px;
            font-weight: bold;
        }

        .borrowed {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .overdue {
            background: #fee2e2;
            color: #b91c1c;
        }

        .returned {
            background: #dcfce7;
            color: #166534;
        }

        .return-button {
            background: #16a34a;
            color: white;
            border: none;
            padding: 7px 10px;
            border-radius: 4px;
            cursor: pointer;
        }

        .disabled {
            color: #64748b;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Borrowing Records</h1>
    <p>Monitor borrowed, overdue, and returned books.</p>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('borrowings.create') }}" class="button">
        + Record New Borrowing
    </a>

    <a href="{{ route('books.index') }}" class="back">
        Back to Books
    </a>

    <form action="{{ route('borrowings.index') }}" method="GET" class="filter-form">

        <input
            type="text"
            name="search"
            placeholder="Search book, borrower, or ID..."
            value="{{ request('search') }}"
        >

        <select name="status">
            <option value="">All Statuses</option>
            <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>
                Borrowed
            </option>
            <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>
                Overdue
            </option>
            <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>
                Returned
            </option>
        </select>

        <button type="submit">Search / Filter</button>

        <a href="{{ route('borrowings.index') }}" class="clear-button">
            Clear
        </a>

    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Book Title</th>
                <th>Borrower</th>
                <th>Borrower ID</th>
                <th>Borrowed Date</th>
                <th>Due Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse($borrowings as $borrowing)
                @php
                    if ($borrowing->returned_at) {
                        $status = 'Returned';
                        $statusClass = 'returned';
                    } elseif ($borrowing->due_date->isPast() && !$borrowing->due_date->isToday()) {
                        $status = 'Overdue';
                        $statusClass = 'overdue';
                    } else {
                        $status = 'Borrowed';
                        $statusClass = 'borrowed';
                    }
                @endphp

                <tr>
                    <td>{{ $borrowing->id }}</td>
                    <td>{{ $borrowing->book->title }}</td>
                    <td>{{ $borrowing->borrower_name }}</td>
                    <td>{{ $borrowing->borrower_id_number }}</td>
                    <td>{{ $borrowing->borrowed_at->format('M d, Y') }}</td>
                    <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                    <td>
                        <span class="status {{ $statusClass }}">
                            {{ $status }}
                        </span>
                    </td>
                    <td>
                        @if(!$borrowing->returned_at)
                            <form action="{{ route('borrowings.return', $borrowing->id) }}"
                                  method="POST">
                                @csrf
                                @method('PATCH')

                                <button type="submit" class="return-button"
                                    onclick="return confirm('Confirm that this book has been returned?')">
                                    Return Book
                                </button>
                            </form>
                        @else
                            <span class="disabled">Completed</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">No borrowing records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

</body>
</html>