<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book</title>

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

    <h1>Edit Book</h1>
    <p>Update the book information below.</p>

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

    <form action="{{ route('books.update', $book->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="title">Book Title</label>
        <input type="text" id="title" name="title"
               value="{{ old('title', $book->title) }}" required>
        @error('title')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="author">Author</label>
        <input type="text" id="author" name="author"
               value="{{ old('author', $book->author) }}" required>
        @error('author')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="isbn">ISBN</label>
        <input type="text" id="isbn" name="isbn"
               value="{{ old('isbn', $book->isbn) }}" required>
        @error('isbn')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="category">Category</label>
        <select id="category" name="category" required>
            <option value="">Select a category</option>

            @foreach(['Fiction', 'Science', 'IT', 'History', 'Mathematics', 'Technology'] as $category)
                <option value="{{ $category }}"
                    {{ old('category', $book->category) == $category ? 'selected' : '' }}>
                    {{ $category }}
                </option>
            @endforeach
        </select>
        @error('category')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="copies_available">Available Copies</label>
        <input type="number" id="copies_available"
               name="copies_available"
               min="0"
               value="{{ old('copies_available', $book->copies_available) }}"
               required>
        @error('copies_available')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit">Update Book</button>

        <a href="{{ route('books.index') }}" class="back">
            Cancel
        </a>
    </form>

</div>

</body>
</html>