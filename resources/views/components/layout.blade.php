<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Laragigs</title>
</head>
<body>
    <h1>Laragigs</h1>
    <header>
       <form action="/logout" method="POST" class="inline">
        @csrf
        <button type="submit">
            <i class="fa-solid fa-door-closed"></i>Logout
        </button>

       </form> 
    </header>
    {{--VIEW OUTPUT--}}
    <main>
        {{$slot}}
    </main>
    <footer class="fixed bottom-0 left-0 w-full flex items-center justify-start font-bold bg-laravel text-white h-24 mt-24 opacity-90 md:justify-center">
        <p class="ml-2">Copyright &copy; 2023, All Rights Reserved</p>

        <a href="/listings/create" class="absolute top-1/3 right-10 bg-black text-white py-2 px-5">Post Job</a>

    </footer>
</body>
</html>
