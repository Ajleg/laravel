<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>
    <h1>Books trial </h1>    

</head>
<body>
    <nav>
        @auth
            <span>Welcome, {{ auth()->user()->name }}!</span> |
            <a href="/books">My Books</a> |
            <form method="POST" action="/logout" style="display:inline;">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @else
            <span>Not logged in</span>
        @endauth
    </nav>
    <p><strong>This is a trial for the books mini-project.</strong></p>
     @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif
    @guest
    <Form method="POST" action="/register">
         @csrf
    <fieldset>
        <legend>Register</legend>
        <label>name</label><br>
        <input type="text" name="name" placeholder="name required" required><br>
        <label>email</label><br>
        <input type="email" name="email" placeholder="enter your email" required><br>
        <label>password</label><br>
        <input type="password" name="password" required><br>
        <label>Confirm your password</label><br>
        <input type="password" name="password_confirmation" required><br>
    </fieldset>
    <button type="submit">Register now!</button>
    </Form>
    <Form method="POST" action="/login">
         @csrf
    <fieldset>
        <legend>Login</legend>
        <label>email</label><br>
        <input type="email" name="email" placeholder="enter your email" required><br>
        <label>password</label><br>
        <input type="password" name="password" required><br>
    </fieldset>
    <button type="submit">Login</button>
    </Form>
    @endguest
</body>
</html>
