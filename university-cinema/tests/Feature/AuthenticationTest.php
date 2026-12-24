
<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

beforeEach(function () {
    Schema::dropIfExists('personal_access_tokens');
    Schema::dropIfExists('Users');

    Schema::create('Users', function (Blueprint $table) {
        $table->increments('User_ID');
        $table->string('Name', 100);
        $table->string('Email', 150)->unique();
        $table->string('Password_Hash');
        $table->string('Role', 20)->default('Student');
    });

    Schema::create('personal_access_tokens', function (Blueprint $table) {
        $table->bigIncrements('id');
        $table->morphs('tokenable');
        $table->text('name');
        $table->string('token', 64)->unique();
        $table->text('abilities')->nullable();
        $table->timestamp('last_used_at')->nullable();
        $table->timestamp('expires_at')->nullable();
        $table->timestamps();
    });
});

test('student can register successfully', function () {
    $response = $this->postJson('/api/auth/register', [
        'name' => 'Test Student',
        'email' => 'student@example.com',
        'password' => 'password123',
    ]);

    $response->assertStatus(201)
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.user.role', 'Student');

    $this->assertDatabaseHas('Users', [
        'Email' => 'student@example.com',
        'Role' => 'Student',
    ]);
});

test('registration rejects missing required fields', function () {
    $response = $this->postJson('/api/auth/register', []);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['name', 'email', 'password']);
});

test('registration rejects duplicate email', function () {
    User::create([
        'Name' => 'Existing Student',
        'Email' => 'student@example.com',
        'Password_Hash' => 'password123',
        'Role' => 'Student',
    ]);

    $response = $this->postJson('/api/auth/register', [
        'name' => 'Another Student',
        'email' => 'student@example.com',
        'password' => 'password123',
    ]);

    $response->assertStatus(409)
        ->assertJsonPath('success', false);
});

test('student can login and receive an api token', function () {
    User::create([
        'Name' => 'Test Student',
        'Email' => 'student@example.com',
        'Password_Hash' => Hash::make('password123'),
        'Role' => 'Student',
    ]);

    $response = $this->postJson('/api/auth/login', [
        'email' => 'student@example.com',
        'password' => 'password123',
    ]);

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonStructure(['data' => ['token']]);
});

test('login rejects an incorrect password', function () {
    User::create([
        'Name' => 'Test Student',
        'Email' => 'student@example.com',
        'Password_Hash' => Hash::make('password123'),
        'Role' => 'Student',
    ]);

    $response = $this->postJson('/api/auth/login', [
        'email' => 'student@example.com',
        'password' => 'wrong-password',
    ]);

    $response->assertStatus(401)
        ->assertJsonPath('success', false);
});

test('student can logout and invalidate the api token', function () {
    $user = User::create([
        'Name' => 'Test Student',
        'Email' => 'logout@example.com',
        'Password_Hash' => Hash::make('password123'),
        'Role' => 'Student',
    ]);

    $token = $user->createToken('test-token')->plainTextToken;

    // Logout
    $response = $this->withToken($token)->postJson('/api/auth/logout');

    $response->assertOk()
        ->assertJsonPath('success', true);

    // Verify token deletion
    $this->assertDatabaseMissing('personal_access_tokens', [
        'tokenable_id' => $user->User_ID,
        'name' => 'test-token',
    ]);

    // Clear cached authentication guards
    auth()->forgetGuards();

    // Try accessing protected data using the deleted token
    $check = $this->withToken($token)->getJson('/api/user');

    $check->assertUnauthorized();
});

test('unauthenticated user cannot access protected user data', function () {
    $this->getJson('/api/user')
        ->assertUnauthorized();
});
