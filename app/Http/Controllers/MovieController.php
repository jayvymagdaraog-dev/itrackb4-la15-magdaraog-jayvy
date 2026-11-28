<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use App\Models\Movie;
use App\Models\Genre;
use Illuminate\Support\Facades\Log;
class MovieController extends Controller
{
   

public function index(Request $request)
{
    $query = Movie::with('genre');

    // Search by movie title
    $search = $request->query('search');

    if ($search !== null && $search !== '') {
        $query->where('title', 'like', "%{$search}%");
    }

    // Filter by genre
    $genreId = $request->query('genre_id');

    if ($genreId !== null && $genreId !== '') {
        $query->where('genre_id', $genreId);
    }

    // Filter by year
    $year = $request->query('year');

    if ($year !== null && $year !== '') {
        $query->where('year', $year);
    }

    // Filter by boolean column
    $isShowing = $request->query('is_showing');

    if ($isShowing !== null && $isShowing !== '') {
        $query->where('is_showing', $isShowing);
    }

    // Sorting with an allowed list
    $sort = $request->query('sort', 'title');

    if (! in_array($sort, ['title', 'year'])) {
        $sort = 'title';
    }

    // Pagination while keeping search and filters
    $movies = $query->orderBy($sort)->paginate(7)->withQueryString();

    $genres = Genre::all();

    return view('movies.index', compact(
        'movies',
        'genres',
        'genreId',
        'year',
        'search',
        'isShowing',
        'sort'
    ));
}



    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    Gate::authorize('create', Movie::class);
    $genres = Genre::all();
    return view('movies.create', compact('genres'));
}

    
    public function store(Request $request)
{
    Gate::authorize('create', Movie::class);
    $validated = $request->validate([
        'title' => 'required|string|max:100',
        'genre_id' => 'required|exists:genres,id',
        'rating' => 'required|numeric|min:0|max:10',
        'year' => 'required|integer|min:1900|max:2030',
    ]);

    Movie::create($validated);

    return redirect()->route('movies.index')->with('success', 'Movie added successfully.');
}

    /**
     * Display the specified resource.
     */
    public function show(Movie $movie)
    {
        
        return view('movies.show', compact('movie'));
    
    }

    
    public function edit(Movie $movie)
    {
        Gate::authorize('update', $movie);
        $genres = Genre::all();
        return view('movies.edit', compact('movie', 'genres'));
    }

    
    public function update(Request $request, Movie $movie)
    {
        Gate::authorize('update', $movie);
        $validated = $request->validate([
        'title' => 'required|string|max:100',
        'genre_id' => 'required|exists:genres,id',
        'rating' => 'required|numeric|min:0|max:10',
        'year' => 'required|integer|min:1900|max:2030',
    ]);

    $movie->update($validated);

    Log::info('Movie saved', [
        'id' => $movie->id,
        'genre_id' => $movie->genre_id,
    ]);

    return redirect()->route('movies.index');
    
    }

    
    public function destroy(Movie $movie)
    {

        Gate::authorize('delete', $movie);
        abort_if($movie->genre->movies()->count() === 1, 403);

        $movie->delete();

        return redirect()->route('movies.index');
    
    }

    /**
     * Filter movies by genre.
     */
    public function filter($genre = null)
    {
        $movies = $this->movies();
        if ($genre) {
            $movies = array_filter($movies, function ($movie) use ($genre) {
                return $movie['genre'] === $genre;
            });
        }

        return view('movies.filter', ['movies' => $movies, 'activeGenre' => $genre]);
    }

    private function movies()
    {
        $path = storage_path('movies.json');

        return json_decode(file_get_contents($path), true);
    }

    private function saveMovies(array $movies){
        file_put_contents(
            storage_path('movies.json'),
            json_encode($movies, JSON_PRETTY_PRINT)
        );
    }

}