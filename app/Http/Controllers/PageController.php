<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Book;
use App\Models\BorrowRequest;

class PageController extends Controller
{
    // Other methods remain the same
    public function showaboutus()
    {
        return view('static.about_us');
    }

    public function showuserhome()
    {
        // Get the 3 latest books added
    $newestBooks = Book::orderBy('created_at', 'desc')->take(3)->get();

        // Best Books: Get the top 3 books with the most borrow requests
        $bestBooks = Book::withCount('borrowRequests')
                        ->orderByDesc('borrow_requests_count')  // Order by the number of borrow requests
                        ->take(3)  // Get the top 3 books
                        ->get();

        return view('static.userhome', compact('newestBooks', 'bestBooks'));
    }



    public function showbookhome(Request $request)
    {
    // If there is a search query, filter the books
    $query = Book::query();

    // Default $search to null if it's not set
    $search = null;

    if ($request->has('search') && !empty($request->search)) {
        $search = $request->input('search');
        $query->where('title', 'like', '%' . $search . '%')
              ->orWhere('author', 'like', '%' . $search . '%')
              ->orWhere('genre', 'like', '%' . $search . '%');
    }

    // Get the books after applying the search filter
    $books = $query->get();
    
    // Return the view with books and the search query
    return view('static.bookhome', compact('books', 'search'));
    }


    public function showDetailBookhome($id)
    {
        $book = Book::findOrFail($id);  // Find the book by its ID
        $user = Auth::user();  // Get the authenticated user
    
        return view('static.detailBookhome', compact('book', 'user'))->with('success', 'Your borrow request has been submitted successfully!');  // Pass both book and user data to the view
    }
    

    public function submitBorrowRequest(Request $request, $id)
    {
        // Validate the incoming data
        $request->validate([
            'location' => 'required|string|max:255',
            'pickup_date' => 'required|date|after_or_equal:today',
            'return_date' => 'required|date|after:pickup_date',
            'reason' => 'required|string|max:500',
            'contact' => 'required|string|regex:/^01[0-9]{8,9}$/',  // Add validation for contact

        ]);

        // Get the authenticated user
        $user = Auth::user();
        $book = Book::findOrFail($id);

        // Check if the book is available
        if ($book->quantity > 0) {
            // Create a new borrow request and store it
            $borrowRequest = new BorrowRequest();
            $borrowRequest->user_id = $user->id;
            $borrowRequest->book_id = $id;
            $borrowRequest->contact = $request->contact;  // Use contact from the request
            $borrowRequest->location = $request->location;
            $borrowRequest->pickup_date = $request->pickup_date;
            $borrowRequest->return_date = $request->return_date;
            $borrowRequest->reason = $request->reason;
            $borrowRequest->status = 'pending';  // Default status set to pending
            $borrowRequest->save();
                        
            // Reduce quantity if the borrow request is successful
            $book->quantity -= 1;
            $book->save();

            // Redirect back with a success message
            return redirect()->route('book.detail', $id)->with('success', 'Your borrow request has been submitted successfully!');
        } else {
            // If no quantity left, display an error
            return redirect()->route('book.detail', $id)->with('error', 'Sorry, the book is no longer available.');
        }
    }

    public function showBorrowHistory()
    {
        $user = Auth::user();
        $borrowRequests = BorrowRequest::where('user_id', $user->id)->with('book')->get();
        return view('static.borrowhistory', compact('borrowRequests'));
    }

}
