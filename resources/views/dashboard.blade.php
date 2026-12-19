<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bibliothèque Numérique - Laravel</title>
    <!-- Liaison Laravel vers public/css/style.css -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- Barre de navigation -->
    <header class="navbar">
        <div class="logo">📚 Biblio<span>Numérique</span></div>
        <div style="display: flex; align-items: center; gap: 15px;">
            <span class="user-info">👤 {{ Auth::user()->name ?? 'Etudiant Test' }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn" style="background-color: #ef4444; padding: 0.4rem 0.8rem; font-size: 0.85rem;">
                    Déconnexion
                </button>
            </form>
        </div>
    </header>

    <main class="container">
        
        <!-- Section 1 : Recommandations dynamiques -->
        <section class="reco-section">
            <div class="section-header">
                <h2>✨ Recommandés pour vous</h2>
                <span class="subtitle" id="recoReason">🔥 Tendances (Nouvel utilisateur)</span>
            </div>
            <div class="books-grid" id="recommendedGrid"></div>
        </section>

        <!-- Section 2 : Catalogue complet avec recherche et filtres -->
        <section class="catalog-section">
            <div class="catalog-controls">
                <h2>📖 Catalogue de la bibliothèque</h2>
                <div class="filters">
                    <input type="text" id="searchInput" placeholder="Rechercher un titre ou un auteur...">
                    <select id="categoryFilter">
                        <option value="all">Toutes les catégories</option>
                        <option value="Informatique & IA">Informatique & IA</option>
                        <option value="Économie & Gestion">Économie & Gestion</option>
                        <option value="Mathématiques">Mathématiques</option>
                    </select>
                </div>
            </div>
            <div class="books-grid" id="catalogGrid"></div>
        </section>

    </main>

    <!-- Fenêtre Modale avec Lecteur PDF intégré -->
    <div id="bookModal" class="modal hidden">
        <div class="modal-content" style="max-width: 850px; width: 95%;">
            <span class="close-btn" id="closeModal">&times;</span>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-right: 25px; flex-wrap: wrap; gap: 10px;">
                <div>
                    <span class="badge" id="modalCategory">Catégorie</span>
                    <h2 id="modalTitle">Titre du livre</h2>
                    <p class="author" id="modalAuthor">Auteur</p>
                </div>
                <a id="downloadPdfBtn" href="#" target="_blank" class="btn" style="background-color: #10b981; text-decoration: none;">
                    📥 Ouvrir / Télécharger le PDF
                </a>
            </div>
            
            <!-- LECTEUR PDF INTÉGRÉ -->
            <iframe id="pdfViewer" src="" style="width: 100%; height: 380px; border: 1px solid #cbd5e1; border-radius: 8px; margin-top: 10px;"></iframe>
            
            <div class="rating-box">
                <h4>Noter cet ouvrage (influence vos recommandations) :</h4>
                <div class="stars" id="starContainer">
                    <span data-value="1">★</span>
                    <span data-value="2">★</span>
                    <span data-value="3">★</span>
                    <span data-value="4">★</span>
                    <span data-value="5">★</span>
                </div>
                <p id="ratingFeedback" class="feedback"></p>
            </div>
        </div>
    </div>

    <!-- Liaison Laravel vers public/js/script.js -->
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>