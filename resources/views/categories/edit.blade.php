<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une Catégorie</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="container">
        <h1>✏️ Modifier la Catégorie</h1>

        <div class="info-box">
            <p><strong>Modification de:</strong> {{ $category->name }}</p>
        </div>

        <form action="{{ route('categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nom de la catégorie *</label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    value="{{ old('name', $category->name) }}" 
                    required
                    placeholder="Ex: Technologie"
                >
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
                <div class="help-text">Le slug sera mis à jour automatiquement</div>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea 
                    id="description" 
                    name="description" 
                    placeholder="Description de la catégorie..."
                >{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <div class="error">{{ $message }}</div>
                @enderror>
            </div>

            <div class="form-group">
                <div class="checkbox-group">
                    <input 
                        type="checkbox" 
                        id="is_active" 
                        name="is_active" 
                        value="1"
                        {{ old('is_active', $category->is_active) ? 'checked' : '' }}
                    >
                    <label for="is_active" style="margin: 0;">Catégorie active</label>
                </div>
                @error('is_active')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">💾 Mettre à jour</button>
                <a href="{{ route('categories.index') }}" class="btn btn-secondary">↩️ Retour</a>
            </div>
        </form>
    </div>
</body>
</html>
