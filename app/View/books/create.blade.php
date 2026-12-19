<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un livre PDF</title>
</head>
<body>
    <h1>Ajouter un livre avec son PDF</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div>
            <label for="title">Titre :</label><br>
            <input type="text" name="title" id="title" value="{{ old('title') }}" required>
        </div>

        <br>

        <div>
            <label for="author">Auteur :</label><br>
            <input type="text" name="author" id="author" value="{{ old('author') }}" required>
        </div>

        <br>

        <div>
            <label for="category_id">Catégorie :</label><br>
            <select name="category_id" id="category_id" required>
                <option value="">-- Choisir une catégorie --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label for="description">Description :</label><br>
            <textarea name="description" id="description" rows="4" required>{{ old('description') }}</textarea>
        </div>

        <br>

        <div>
            <label for="pdf_file">Fichier PDF du livre (max 10 Mo) :</label><br>
            <input type="file" name="pdf_file" id="pdf_file" accept="application/pdf" required>
        </div>

        <br>

        <button type="submit">Enregistrer le livre</button>
    </form>

    <br>
    <a href="{{ route('dashboard') }}">Retour au tableau de bord</a>
</body>
</html>