<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Against Laravel Product App</title>
</head>
<body>
    @include('partials.header');
    <main>
        @yield('content')

        @include('partials.footer');
    </main>
</body>
</html>