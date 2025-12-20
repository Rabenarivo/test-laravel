<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Système de Gestion - Laravel</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            max-width: 800px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 60px 40px;
            text-align: center;
        }
        
        h1 {
            color: #333;
            font-size: 3em;
            margin-bottom: 20px;
        }
        
        p {
            color: #666;
            font-size: 1.2em;
            margin-bottom: 40px;
        }
        
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }
        
        .card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            text-decoration: none;
            transition: transform 0.3s, box-shadow 0.3s;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }
        
        .card-icon {
            font-size: 3em;
            margin-bottom: 15px;
        }
        
        .card-title {
            font-size: 1.5em;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .card-description {
            font-size: 0.9em;
            opacity: 0.9;
        }
        
        .badge {
            background: rgba(255, 255, 255, 0.3);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8em;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 Bienvenue</h1>
        <p>Système de Gestion - Laravel</p>
        
        <div class="cards">
            <a href="{{ route('products.index') }}" class="card">
                <div class="card-icon">📦</div>
                <div class="card-title">Produits</div>
                <div class="card-description">
                    Gérer les produits avec filtres, recherche et tri
                </div>
                <div class="badge">CRUD Complet</div>
            </a>
            
            <a href="{{ route('categories.index') }}" class="card">
                <div class="card-icon">📁</div>
                <div class="card-title">Catégories</div>
                <div class="card-description">
                    Gérer les catégories de produits
                </div>
                <div class="badge">Gestion</div>
            </a>
        </div>
        
        <div style="margin-top: 40px; color: #999; font-size: 0.9em;">
            <p>✨ Fonctionnalités : CRUD • Validation FR • Eager Loading • Filtres • Recherche • Tri</p>
        </div>
    </div>
</body>
</html>
