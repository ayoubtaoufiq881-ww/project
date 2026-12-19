const books = [
    { 
        id: 1, 
        title: "Think Python : Apprendre à programmer", 
        author: "Allen B. Downey", 
        category: "Informatique & IA", 
        views: 145, 
        description: "Guide complet d'algorithmique, structures de données et programmation orientée objet en Python 3.", 
        pdf: "https://greenteapress.com" 
    },
    { 
        id: 2, 
        title: "Mathematics for Machine Learning", 
        author: "Marc Peter Deisenroth", 
        category: "Mathématiques", 
        views: 130, 
        description: "Algèbre linéaire, calcul matriciel, probabilités et optimisation appliqués à l'intelligence artificielle.", 
        pdf: "https://course.ccs.neu.edu/ds4420sp20/readings/mml-book.pdf" 
    },
    { 
        id: 3, 
        title: "An Introduction to Statistical Learning", 
        author: "Gareth James & Trevor Hastie", 
        category: "Mathématiques", 
        views: 95, 
        description: "Régression, classification, rééchantillonnage et méthodes d'apprentissage statistique.", 
        pdf: "https://www.stat.berkeley.edu/~rabbee/s154/ISLR_First_Printing.pdf" 
    },
    { 
        id: 4, 
        title: "Principles of Economics (3e éd.)", 
        author: "OpenStax - Rice University", 
        category: "Économie & Gestion", 
        views: 110, 
        description: "Fondements de la microéconomie, macroéconomie, offre et demande et politiques monétaires.", 
        pdf: "https://assets.openstax.org/oscms-prodcms/media/documents/principles-economics-3e_-_WEB.pdf" 
    },
    { 
        id: 5, 
        title: "Principles of Management", 
        author: "OpenStax - Rice University", 
        category: "Économie & Gestion", 
        views: 85, 
        description: "Stratégie d'entreprise, leadership, comportement organisationnel et pilotage d'équipes.", 
        pdf: "https://assets.openstax.org/oscms-prodcms/media/documents/principles-management_-_WEB.pdf" 
    }
];

let userHistory = [];
let favoriteCategory = null;
let currentBook = null;

const recommendedGrid = document.getElementById('recommendedGrid');
const catalogGrid = document.getElementById('catalogGrid');
const searchInput = document.getElementById('searchInput');
const categoryFilter = document.getElementById('categoryFilter');
const recoReason = document.getElementById('recoReason');

const modal = document.getElementById('bookModal');
const closeModal = document.getElementById('closeModal');
const stars = document.querySelectorAll('#starContainer span');
const ratingFeedback = document.getElementById('ratingFeedback');

function createBookCard(book) {
    const card = document.createElement('div');
    card.className = 'book-card';
    card.innerHTML = `
        <div>
            <span class="badge">${book.category}</span>
            <h3>${book.title}</h3>
            <p class="author">Par ${book.author}</p>
            <p class="desc">${book.description}</p>
        </div>
        <button class="btn" onclick="openBook(${book.id})">Consulter le livre (PDF)</button>
    `;
    return card;
}

function renderRecommendations() {
    recommendedGrid.innerHTML = '';
    let recos = [];

    if (!favoriteCategory) {
        recos = [...books].sort((a, b) => b.views - a.views).slice(0, 3);
        recoReason.textContent = "🔥 Tendances (Nouvel utilisateur)";
    } else {
        recos = books.filter(b => b.category === favoriteCategory);
        recoReason.textContent = `🎯 Basé sur votre intérêt pour : ${favoriteCategory}`;
    }

    recos.forEach(book => recommendedGrid.appendChild(createBookCard(book)));
}

function renderCatalog() {
    catalogGrid.innerHTML = '';
    const query = searchInput.value.toLowerCase();
    const selectedCat = categoryFilter.value;

    const filtered = books.filter(book => {
        const matchesText = book.title.toLowerCase().includes(query) || book.author.toLowerCase().includes(query);
        const matchesCat = selectedCat === 'all' || book.category === selectedCat;
        return matchesText && matchesCat;
    });

    filtered.forEach(book => catalogGrid.appendChild(createBookCard(book)));
}

function openBook(id) {
    currentBook = books.find(b => b.id === id);
    if (!currentBook) return;

    if (!userHistory.includes(id)) {
        userHistory.push(id);
    }
    favoriteCategory = currentBook.category;
    currentBook.views++;

    document.getElementById('modalCategory').textContent = currentBook.category;
    document.getElementById('modalTitle').textContent = currentBook.title;
    document.getElementById('modalAuthor').textContent = `Auteur : ${currentBook.author}`;
    
    // Chargement direct du PDF en ligne dans le lecteur et le bouton plein écran
    document.getElementById('pdfViewer').src = currentBook.pdf;
    document.getElementById('downloadPdfBtn').href = currentBook.pdf;

    ratingFeedback.textContent = '';
    stars.forEach(s => s.classList.remove('active'));

    modal.classList.remove('hidden');
    renderRecommendations();
}

stars.forEach(star => {
    star.addEventListener('click', () => {
        const val = star.getAttribute('data-value');
        stars.forEach(s => s.classList.toggle('active', s.getAttribute('data-value') <= val));
        ratingFeedback.textContent = `Merci ! Vous avez attribué ${val}/5 à cet ouvrage.`;
        
        if (val >= 4 && currentBook) {
            favoriteCategory = currentBook.category;
            renderRecommendations();
        }
    });
});

function closeBookModal() {
    modal.classList.add('hidden');
    document.getElementById('pdfViewer').src = '';
}

closeModal.addEventListener('click', closeBookModal);
window.addEventListener('click', (e) => { if (e.target === modal) closeBookModal(); });
searchInput.addEventListener('input', renderCatalog);
categoryFilter.addEventListener('change', renderCatalog);

renderRecommendations();
renderCatalog();