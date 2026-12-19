<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Interaction;
use App\Services\RecommendationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    public function index(RecommendationService $recommendationService)
    {
        $user = Auth::user();
        $recommendedBooks = $recommendationService->getRecommendationsForUser($user, 4);
        $allBooks = Book::with('category')->latest()->get();

        return view('dashboard', compact('recommendedBooks', 'allBooks'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'author'      => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'pdf_file'    => 'required|file|mimes:pdf|max:10240',
        ]);

        $pdfPath = $request->file('pdf_file')->store('books', 'public');

        Book::create([
            'title'       => $validated['title'],
            'author'      => $validated['author'],
            'description' => $validated['description'],
            'category_id' => $validated['category_id'],
            'file_path'   => $pdfPath,
        ]);

        return redirect()->route('dashboard')->with('succes', 'Livre et PDF ajoutés avec succès !');
    }

    public function show(Book $book)
    {
        Interaction::firstOrCreate([
            'user_id' => Auth::id(),
            'book_id' => $book->id,
            'type'    => 'view',
        ]);

        return view('books.show', compact('book'));
    }

    public function rate(Request $request, Book $book)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
        ]);

        Interaction::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'book_id' => $book->id,
                'type'    => 'rating',
            ],
            [
                'rating' => $request->rating,
            ]
        );

        return back()->with('succes', 'Votre note a bien été enregistrée !');
    }
}