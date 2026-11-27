<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrow a Book</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        h1 {
            color: #1e293b;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            background: #2563eb;
            color: white;
            padding: 12px 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
        }

        .back {
            color: #2563eb;
            text-decoration: none;
            margin-left: 10px;
        }

        .error {
            color: #dc2626;
            font-size: 14px;
            margin-top: 5px;
        }

        .alert {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Borrow a Book</h1>
    <p>Enter the borrower's information below.</p>

    @if($errors->any())
        <div class="alert">
            <strong>Please fix the following errors:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('borrowings.store') }}" method="POST">
        @csrf

        <label for="book_id">Select Book</label>
        <select id="book_id" name="book_id" required>
            <option value="">Select a book</option>

            @foreach($books as $book)
                <option value="{{ $book->id }}"
                    {{ old('book_id') == $book->id ? 'selected' : '' }}>
                    {{ $book->title }} ({{ $book->copies_available }} available)
                </option>
            @endforeach
        </select>

        @error('book_id')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="borrower_name">Borrower's Name</label>
        <input type="text" id="borrower_name" name="borrower_name"
               value="{{ old('borrower_name') }}" required>

        @error('borrower_name')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="borrower_id_number">Borrower's ID Number</label>
        <input type="text" id="borrower_id_number"
               name="borrower_id_number"
               value="{{ old('borrower_id_number') }}" required>

        @error('borrower_id_number')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="due_date">Due Date</label>
        <input type="date" id="due_date" name="due_date"
               min="{{ now()->addDay()->format('Y-m-d') }}"
               value="{{ old('due_date') }}" required>

        @error('due_date')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit">Record Borrowing</button>

        <a href="{{ route('borrowings.index') }}" class="back">
            Cancel
        </a>
    </form>

</div>

</body>
</html>