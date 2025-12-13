<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de la Catégorie</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="container">
        <h1>👁️ Détails de la Catégorie</h1>
        <p class="subtitle">Informations complètes sur cette catégorie</p>

        <div class="detail-card">
            <div class="detail-row">
                <div class="detail-label">ID:</div>
                <div class="detail-value"><strong>#{{ $category->id }}</strong></div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Nom:</div>
                <div class="detail-value"><strong style="font-size: 18px;">{{ $category->name }}</strong></div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Slug:</div>
                <div class="detail-value"><code>{{ $category->slug }}</code></div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Description:</div>
                <div class="detail-value">
                    @if($category->description)
                        {{ $category->description }}
                    @else
                        <em style="color: #999;">Aucune description</em>
                    @endif
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-label">Statut:</div>
                <div class="detail-value">
                    <span class="status-badge {{ $category->is_active ? 'status-active' : 'status-inactive' }}">
                        {{ $category->is_active ? '✓ Actif' : '✗ Inactif' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="meta-info">
            <p><strong>📅 Créée le:</strong> {{ $category->created_at->format('d/m/Y à H:i') }}</p>
            <p><strong>🔄 Mise à jour le:</strong> {{ $category->updated_at->format('d/m/Y à H:i') }}</p>
        </div>

        <div class="actions">
            <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning">✏️ Modifier</a>
            <form action="{{ route('categories.destroy', $category) }}" method="POST" style="display: inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">🗑️ Supprimer</button>
            </form>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">↩️ Retour à la liste</a>
        </div>
    </div>
</body>
</html>
