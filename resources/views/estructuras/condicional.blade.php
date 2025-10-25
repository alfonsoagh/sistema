<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Estructuras de control</title>
</head>
<body>
    <h1>Su nota es {{ $nota }}</h1>
    <p>
        Situación:
        @if ($nota >= 6 && $nota <= 10)
            Aprobado
        @else
            Reprobado
        @endif
    </p>
    <p>
        Categoría:
        @if ($nota >= 9 && $nota <= 10)
            Excelente
        @elseif ($nota >= 7 && $nota < 9)
            Buena
        @elseif ($nota >= 5 && $nota < 7)
            Regular
        @elseif ($nota >= 3 && $nota < 5)
            Mala
        @elseif ($nota >= 0 && $nota < 3)
            Muy mala
        @else
            Nota inválida
        @endif
    </p>

    
</body>
</html>