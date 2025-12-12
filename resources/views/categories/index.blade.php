<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Catégories</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="container">
        <h1>📂 Gestion des Catégories</h1>

        @if(session('success'))
            <div class="alert">
                ✅ {{ session('success') }}
            </div>
        @endif

        <div class="header-section">
            <div>
                <p style="color: #666;">Total: <strong>{{ $categories->total() }}</strong> catégorie(s)</p>
            </div>
            <a href="{{ route('categories.create') }}" class="btn btn-primary">
                ➕ Nouvelle Catégorie
            </a>
        </div>

        @if($categories->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Slug</th>
                        <th>Description</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                        <tr>
                            <td><strong>#{{ $category->id }}</strong></td>
                            <td><strong>{{ $category->name }}</strong></td>
                            <td><code>{{ $category->slug }}</code></td>
                            <td>{{ \Illuminate\Support\Str::limit($category->description, 50) }}</td>
                            <td>
                                <span class="status-badge {{ $category->is_active ? 'status-active' : 'status-inactive' }}">
                                    {{ $category->is_active ? '✓ Actif' : '✗ Inactif' }}
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('categories.show', $category) }}" class="btn btn-info">👁️ Voir</a>
                                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning">✏️ Modifier</a>
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST" style="display: inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">🗑️ Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="pagination">
                {{ $categories->links() }}
            </div>
        @else
            <div class="empty-state">
                <h3>📭 Aucune catégorie trouvée</h3>
                <p>Commencez par créer votre première catégorie!</p>
            </div>
        @endif
    </div>
</body>
</html>
