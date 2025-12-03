<h2>Register</h2>

@if(session('error')) <p>{{ session('error') }}</p> @endif

<form method="POST" action="/register">
    @csrf
    <input type="text" name="name" placeholder="Name"><br>
    <input type="email" name="email" placeholder="Email"><br>
    <input type="password" name="password" placeholder="Password"><br>
    <button type="submit">Register</button>
</form>
