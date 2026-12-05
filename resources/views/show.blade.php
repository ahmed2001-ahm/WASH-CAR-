<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }} — WashCar</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f9f9f9;
        }
        .container {
            max-width: 800px;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        h1 { margin-bottom: 20px; }
        img {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        p {
            line-height: 1.8;
            color: #555;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
        }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="container">

    <h1>{{ $post->title }}</h1>

    {{-- Fixed: was asset('blog1' . $post->image) which concatenated wrong --}}
    @if ($post->image)
        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}">
    @endif

    <p>{{ $post->content }}</p>

    <a href="{{ route('home') }}">⬅ Retour à l'accueil</a>

</div>

</body>
</html>