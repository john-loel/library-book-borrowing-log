# Library Book Borrowing Log

## Project Description

The Library Book Borrowing Log is a Laravel web application that helps librarians manage library books and record borrowing and returning transactions.

The system allows users to add, view, edit, and delete books, record book borrowing transactions, process book returns, and monitor borrowing statuses.

## Developer
- John Loel Butlig

## Technologies Used

- Laravel
- PHP
- MySQL
- HTML
- CSS
- Blade Templates

## Installation and Setup

### 1. Clone the Repository

```bash
git clone YOUR_GITHUB_REPOSITORY_URL
```

### 2. Open the Project Folder

```bash
cd library-log
```

### 3. Install Dependencies

```bash
composer install
```

### 4. Create the Environment File

Copy `.env.example` and rename the copy to `.env`.

For Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

### 5. Configure the Database

Create a MySQL database named:

```text
library_log
```

Update the database settings in your `.env` file according to your local MySQL configuration.

### 6. Generate the Application Key

```bash
php artisan key:generate
```

### 7. Run Migrations and Seeders

```bash
php artisan migrate --seed
```

### 8. Start the Laravel Development Server

```bash
php artisan serve
```

Open the application in your browser:

http://127.0.0.1:8000

## Main Features

- Book Management (Create, Read, Update, Delete)
- Record Book Borrowing
- Process Book Returns
- Automatic Available Copies Updating
- Borrowing Records
- Borrowed, Overdue, and Returned Status
- Search and Filter Borrowing Records

## Screenshots

### Book Management
![Book Management](screenshots/books.png)

### Add New Book
![Add New Book](screenshots/add-book.png)

### Edit Book
![Edit Book](screenshots/edit-book.png)

### Borrowing Records
![Borrowing Records](screenshots/borrowings.png)

### Borrow a Book
![Borrow a Book](screenshots/borrow-book.png)

## Notes

- Do not upload the `.env` file or the `vendor` folder to GitHub.
- Run `composer install` after cloning the repository.
- Create your own `.env` file using `.env.example`.
