<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\PDF as DomPDF;
use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Book;
use App\Models\BorrowRequest;
use Carbon\Carbon;

class AdminController extends Controller
{
    // public function dashboard()
    // {
    //     $userList = User::select('id as user_id', 'name as username', 'email as email')->get();
    //     $bookList = Book::select('id as book_id', 'title', 'author', 'genre', 'isbn')->get();
    //     $borrowRequests = BorrowRequest::where('status', 'approved')->get(); // Fetch only approved borrow requests
    //     $borrowedBooks = Book::where('status', 'borrowed')->count();
    //     $overdueBooks = Book::where('status', 'overdue')->count();
    //     $newMembers = User::where('created_at', '>=', now()->subMonth())->count();
    //     $totalVisitors = User::count();

    //     return view('admin.admindashboard', compact('userList', 'bookList', 'borrowRequests', 'borrowedBooks', 'overdueBooks', 'newMembers', 'totalVisitors'));
    // }

    public function dashboard()
    {
        // Fetch general user and book data
        $userList = User::select('id as user_id', 'name as username', 'email as email')->get();
        $bookList = Book::select('id as book_id', 'title', 'author', 'genre', 'isbn')->get();

        // Borrow requests: approved, borrowed, returned, and overdue
        $borrowRequests = BorrowRequest::all(); // To fetch all borrow requests if you need to display data or stats
        $borrowedBooks = BorrowRequest::where('status', 'borrowed')->count();  // Count of borrowed requests
        $returnedBooks = BorrowRequest::where('status', 'returned')->count();  // Count of returned requests
        $overdueBooks = BorrowRequest::where('status', 'overdue')->count();    // Count of overdue requests

        // New members in the last month
        $newMembers = User::where('created_at', '>=', now()->subMonth())->count();

        // Total number of visitors (total number of users)
        $totalVisitors = User::count();

        // Return the view with the data
        return view('admin.admindashboard', compact('userList', 'bookList', 'borrowRequests', 'borrowedBooks', 'returnedBooks', 'overdueBooks', 'newMembers', 'totalVisitors'));
    }



    // public function showborrowlist()
    // {
    //     // Fetch borrow requests with related user and book data
    //     $borrowRequests = BorrowRequest::with('user', 'book')->get();  // Load user and book data
    //     $books = Book::all(); // Fetch all books
    //     $users = User::all(); // Fetch all users
    
    //     return view('admin.borrowmanagement.borrowlist', compact('borrowRequests', 'books', 'users'));
    // }

    public function showborrowlist(Request $request)
    {
        // Apply filters
        $borrowRequests = BorrowRequest::with('user', 'book');

        if ($request->has('status') && $request->status != '') {
            $borrowRequests = $borrowRequests->where('status', $request->status);
        }

        if ($request->has('search') && $request->search != '') {
            $borrowRequests = $borrowRequests->whereHas('user', function($query) use ($request) {
                $query->where('name', 'LIKE', "%{$request->search}%");
            })->orWhereHas('book', function($query) use ($request) {
                $query->where('title', 'LIKE', "%{$request->search}%");
            });
        }

        if ($request->has('date') && $request->date != '') {
            $borrowRequests = $borrowRequests->whereDate('created_at', $request->date);
        }

        // Paginate results
        $borrowRequests = $borrowRequests->paginate(10);

        $books = Book::all(); // Fetch all books
        $users = User::all(); // Fetch all users

        return view('admin.borrowmanagement.borrowlist', compact('borrowRequests', 'books', 'users', 'request'));
    }

    public function showupdate()
    {
        return view('admin.usermanagement.user_update');
    }

    public function showbooks()
    {
        $books = Book::all();  // Retrieve all books from the database
        return view('admin.bookmanagement.booklist', compact('books'));  // Pass books to the view
    }

        public function store_book(Request $request)
    {
        // Validate the incoming data
        $request->validate([
            'book_name' => 'required|string|max:255',
            'author_name' => 'required|string|max:255',
            'Isbn' => 'required|string|unique:books,isbn',
            'genre' => 'required|string|max:255',
            'description' => 'required|string',
            'quantity' => 'required|integer|min:1', // Validation for quantity
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Image validation
        ]);

        // Create new book instance
        $book = new Book();
        $book->title = $request->book_name;
        $book->author = $request->author_name;
        $book->isbn = $request->Isbn;
        $book->genre = $request->genre;
        $book->synopsis = $request->description;
        $book->quantity = $request->quantity;  // Add the quantity

        // Set status based on quantity
        $book->status = $request->quantity >= 1 ? 'available' : 'unavailable';

        // Handle image upload if present
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/books'), $imageName);
            $book->image = $imageName;
        }

        $book->save();

        return redirect()->route('admin.books')->with('success', 'Book added successfully!');
    }

    public function edit_book($id)
    {
        // Find the book by ID
        $book = Book::find($id);

        // If book doesn't exist, redirect to book list
        if (!$book) {
            return redirect()->route('admin.books')->with('error', 'Book not found');
        }

        return view('admin.bookmanagement.editbook', compact('book'));
    }

    public function update_book(Request $request, $id)
    {
        // Validate the request data
        $request->validate([
            'book_name' => 'required|string|max:255',
            'author_name' => 'required|string|max:255',
            'isbn' => 'required|string|unique:books,isbn,' . $id,
            'genre' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'quantity' => 'required|integer|min:0',
        ]);

        // Debugging: Check if quantity is received
        \Log::info('Quantity received: ' . $request->quantity);
        


        // Find the book by ID
        $book = Book::find($id);
        if (!$book) {
            return redirect()->route('admin.books')->with('error', 'Book not found');
        }

        // Update book details
        $book->title = $request->book_name;
        $book->author = $request->author_name;
        $book->isbn = $request->isbn;
        $book->genre = $request->genre;
        $book->synopsis = $request->description;
        $book->quantity = $request->quantity;

        // Update status based on quantity
        $book->status = $request->quantity > 0 ? 'available' : 'unavailable';

        // Handle the image upload (if there is one)
        if ($request->hasFile('image')) {
            // Delete the old image if it exists
            if ($book->image) {
                unlink(public_path('images/books/' . $book->image));
            }

            // Store the new image
            $imageName = time() . '.' . $request->image->getClientOriginalExtension();
            $request->image->move(public_path('images/books'), $imageName);
            $book->image = $imageName;
        }

        // Save the book
        $book->save();

        return redirect()->route('admin.books')->with('success', 'Book updated successfully');
    }

    public function deleteBook($id)
    {
        // Find the book by ID
        $book = Book::find($id);
        
        // Check if the book exists
        if (!$book) {
            return redirect()->route('admin.books')->with('error', 'Book not found');
        }

        // Delete the book
        $book->delete();

        // Redirect back with a success message
        return redirect()->route('admin.books')->with('success', 'Book deleted successfully');
    }

    public function updateBorrowRequest(Request $request, $id, $status)
    {
        // Find the borrow request by ID
        $borrowRequest = BorrowRequest::findOrFail($id);
        
        // Get the book associated with the borrow request
        $book = $borrowRequest->book;

        // Case 1: If the borrow request is approved
        if ($status == 'approved') {
            if ($book->quantity > 0) {
                // Update the borrow request status to approved
                $borrowRequest->status = 'approved';

                // Decrease the book quantity by 1 when the book is approved
                $book->quantity -= 1;
                $book->save();

                // Save the updated borrow request
                $borrowRequest->save();
                
                return redirect()->route('admin.borrows')->with('success', 'Borrow request approved successfully!');
            } else {
                // If there are no available copies, return an error message
                return redirect()->route('admin.borrows')->with('error', 'Not enough copies of this book available.');
            }
        }
        
        // Case 2: If the borrow request is rejected
        elseif ($status == 'rejected') {
            $borrowRequest->status = 'rejected';
            $borrowRequest->save();

            return redirect()->route('admin.borrows')->with('success', 'Borrow request rejected successfully!');
        }

        // Case 3: If the borrow request is updated to "borrowed"
        elseif ($status == 'borrowed') {
            // Update the borrow request status to borrowed
            $borrowRequest->status = 'borrowed';
            $borrowRequest->save();

            // Optionally, you could also decrease the quantity when the book is marked as borrowed (if needed).
            // No need to modify quantity here because it was already reduced when approved.

            return redirect()->route('admin.borrows')->with('success', 'Book marked as borrowed!');
        }

        // Case 4: If the book is returned
        elseif ($status == 'returned') {
            // Get the book that was borrowed
            $book = $borrowRequest->book;

            // Increase the book quantity by 1 when the book is returned
            $book->quantity += 1;
            $book->save();

            // Update the borrow request status to 'returned'
            $borrowRequest->status = 'returned';
            $borrowRequest->save();

            return redirect()->route('admin.borrowlist')->with('success', 'The book has been returned successfully.');
        }

        // If status doesn't match any of the cases, redirect with an error
        return redirect()->route('admin.borrows')->with('error', 'Invalid status update.');
    }

    

    public function returnBook($id)
    {
        // Find the borrow request by ID
        $borrowRequest = BorrowRequest::findOrFail($id);

        // Get the current date and the due date
        $currentDate = Carbon::now();
        $dueDate = Carbon::parse($borrowRequest->return_date);
        
        // Check if the borrow request status is 'borrowed' or 'approved'
        if ($borrowRequest->status == 'approved' || $borrowRequest->status == 'borrowed') {
            
            // If the current date is past the due date, set status to 'overdue'
            if ($currentDate->gt($dueDate)) {
                $borrowRequest->status = 'overdue';
            } else {
                // If the current date is on time, mark as 'returned'
                $borrowRequest->status = 'returned';
            }

            // Save the updated borrow request status
            $borrowRequest->save();

            // Get the related book and increase its quantity
            $book = $borrowRequest->book;
            $book->quantity += 1;
            $book->save();

            // Redirect back with a success message
            return redirect()->route('admin.borrowlist')->with('success', 'The book has been returned successfully.');
        }

        // If the borrow request is not 'approved' or 'borrowed', show an error message
        return redirect()->route('admin.borrowlist')->with('error', 'The borrow request is not approved or borrowed.');
    }




    public function createBorrowRequest(Request $request)
    {
        // Validate incoming request data
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'user_id' => 'required|exists:users,id',
            'pickup_date' => 'required|date',
            'return_date' => 'required|date|after_or_equal:borrow_date',
            'reason' => 'required|string',
            'location' => 'required|string',
            'contact' => 'required|string|max:15',
        ]);

        // Create a new borrow request
        $borrowRequest = new BorrowRequest();
        $borrowRequest->book_id = $request->book_id;
        $borrowRequest->user_id = $request->user_id;
        $borrowRequest->pickup_date = $request->pickup_date;
        $borrowRequest->return_date = $request->return_date;
        $borrowRequest->reason = $request->reason;
        $borrowRequest->location = $request->location;
        $borrowRequest->contact = $request->contact;
        $borrowRequest->status = 'pending'; // Default status set to 'pending'
        $borrowRequest->save();

        return redirect()->route('admin.borrows')->with('success', 'Borrow request created successfully!');
    }

    public function generateReport($id)
    {
        // Fetch the specific borrow request by ID
        $borrowRequest = BorrowRequest::with('user', 'book')->findOrFail($id);

        // Generate the report
        $pdf = Pdf::loadView('admin.reports.borrowreport', compact('borrowRequest'));

        // Name the PDF according to the borrow request ID
        $fileName = 'borrow-report-' . $borrowRequest->id . '.pdf';

        // Download the report
        return $pdf->download($fileName);
    }

    public function overdueDetail($id)
    {
        // Find the borrow request by ID, including related book and user data
        $borrowRequest = BorrowRequest::with('book', 'user')->findOrFail($id);
        
        // Calculate overdue charges
        $currentDate = Carbon::now();
        $dueDate = Carbon::parse($borrowRequest->return_date);
        $overdueDays = $currentDate->diffInDays($dueDate, false); // Calculate overdue days


        $overdueCharge = 0; // Initialize overdue charge
        if ($overdueDays > 0) {
        // Example charge logic: $5 per day overdue
        $overdueCharge = $overdueDays * 5;
        }

        // Return the overdue detail view with the borrow request and overdue charge
        return view('admin.borrowmanagement.overdueDetail', compact('borrowRequest', 'overdueCharge'));
    }


}
