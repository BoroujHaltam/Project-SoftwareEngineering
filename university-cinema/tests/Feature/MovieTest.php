
<?php

use App\Models\User;
use App\Models\Movie;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    Schema::create('Users', function (Blueprint $table) {
        $table->increments('User_ID');
        $table->string('Name', 100);
        $table->string('Email', 150)->unique();
        $table->string('Password_Hash');
        $table->string('Role', 20)->default('Student');
    });

    Schema::create('Movies', function (Blueprint $table) {
        $table->increments('Movie_ID');
        $table->string('Title', 150);
        $table->text('Description')->nullable();
        $table->integer('Duration');
    });

    $user = User::create([
        'Name' => 'Test Student',
        'Email' => 'movie@example.com',
        'Password_Hash' => bcrypt('password123'),
        'Role' => 'Student',
    ]);

    Sanctum::actingAs($user);
});

// Test 1: View all movies
test('student can view all movies', function () {
    Movie::create([
        'Title' => 'Interstellar',
        'Description' => 'A science fiction movie',
        'Duration' => 169,
    ]);

    Movie::create([
        'Title' => 'Inception',
        'Description' => 'A dream-based movie',
        'Duration' => 148,
    ]);

    $response = $this->getJson('/api/movies');

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonCount(2, 'data');
});

// Test 2: View movie details
test('student can view movie details', function () {
    $movie = Movie::create([
        'Title' => 'Interstellar',
        'Description' => 'A science fiction movie',
        'Duration' => 169,
    ]);

    $response = $this->getJson('/api/movies/' . $movie->Movie_ID);

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.Title', 'Interstellar')
        ->assertJsonPath('data.Duration', 169);
});

// Test 3: Movie does not exist
test('student receives 404 when movie does not exist', function () {
    $response = $this->getJson('/api/movies/99999');

    $response->assertNotFound()
        ->assertJsonPath('success', false)
        ->assertJsonPath('message', 'Movie not found');
});

// Test 4: Search by title
test('student can search movies by title', function () {
    Movie::create([
        'Title' => 'Interstellar',
        'Description' => 'A space adventure',
        'Duration' => 169,
    ]);

    Movie::create([
        'Title' => 'Inception',
        'Description' => 'A dream-based movie',
        'Duration' => 148,
    ]);

    $response = $this->getJson('/api/movies?search=Interstellar');

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.Title', 'Interstellar');
});

// Test 5: Search by description
test('student can search movies by description', function () {
    Movie::create([
        'Title' => 'Interstellar',
        'Description' => 'A space adventure',
        'Duration' => 169,
    ]);

    Movie::create([
        'Title' => 'Inception',
        'Description' => 'A dream-based movie',
        'Duration' => 148,
    ]);

    $response = $this->getJson('/api/movies?search=dream');

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.Title', 'Inception');
});

// Test 6: Search with no matching results
test('student receives empty data when search has no matches', function () {
    Movie::create([
        'Title' => 'Interstellar',
        'Description' => 'A space adventure',
        'Duration' => 169,
    ]);

    $response = $this->getJson('/api/movies?search=NonExistingMovie');

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('message', 'No movies found')
        ->assertJsonCount(0, 'data');
});
