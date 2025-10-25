<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>While</title>
</head>
<body>
    <p>
        {{ $numero }}
    </p>

    @while ($numero > 0)
        <p>El número es {{ $numero }}</p>
        @php
            $numero--;
        @endphp
    @endwhile
</body>
</html>