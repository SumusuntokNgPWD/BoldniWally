const typeSelect = document.getElementById('type');
const queryInput = document.getElementById('query');
const resultArea = document.getElementById('result');
const statsDiv = document.getElementById('stats');
const searchBtn = document.getElementById('searchBtn');

typeSelect.addEventListener('change', toggleInputType);
searchBtn.addEventListener('click', search);

function toggleInputType() {
    if (typeSelect.value === 'Year') {
        queryInput.type = 'number';
        queryInput.min = 1900; 
        queryInput.max = 2026;
        queryInput.placeholder = 'Enter year (1900-2026)';
    } else {
        queryInput.type = 'text';
        queryInput.removeAttribute('min'); 
        queryInput.removeAttribute('max');
        queryInput.placeholder = 'Enter search term';
    }
}

function escapeHTML(str) {
    return String(str)
        .replace(/&/g,'&amp;')
        .replace(/</g,'&lt;')
        .replace(/>/g,'&gt;')
        .replace(/"/g,'&quot;')
        .replace(/'/g,'&#039;');
}

function escapeRegExp(str) { 
    return str.replace(/[.*+?^${}()|[\]\\]/g,'\\$&'); 
}

function search() {
    const type = typeSelect.value;
    const query = queryInput.value.trim();
    if(!query){ 
        resultArea.innerHTML = '<div class="alert">⚠ Please enter a search value.</div>'; 
        return; 
    }
    resultArea.innerHTML = '<div class="alert">Searching...</div>';
    statsDiv.textContent = '⏱ Retrieving stats...';

    fetch(`search.php?type=${encodeURIComponent(type)}&query=${encodeURIComponent(query)}`)
        .then(r => r.json())
        .then(data => {
            const books = data.results || [];
            const stats = data.stats || {};
            let out = '';
            if(!books.length) out='<div class="alert">⚠ Book not found.</div>';
            else {
                const regex = new RegExp(`(${escapeRegExp(query)})`, 'gi');
                books.forEach((b, idx) => {
                    let title = b.title.replace(regex,'<mark>$1</mark>');
                    let author = b.author.replace(regex,'<mark>$1</mark>');
                    let genre = b.genre.replace(regex,'<mark>$1</mark>');
                    let year = b.year;

                    // Include selected category in display
                    let categoryInfo = '';
                    if(type==='Author') categoryInfo = `<p><strong>Author:</strong> ${author}</p>`;
                    if(type==='Genre') categoryInfo = `<p><strong>Genre:</strong> ${genre}</p>`;
                    if(type==='Year') categoryInfo = `<p><strong>Year:</strong> ${year}</p>`;

                    out += `
                    <div class="book-card" data-title="${escapeHTML(b.title)}" 
                         data-author="${escapeHTML(b.author)}" 
                         data-genre="${escapeHTML(b.genre)}" 
                         data-year="${year}" 
                         data-category="${type}">
                        <h2>${title}</h2>
                        ${categoryInfo}
                    </div>`;
                });
            }
            resultArea.innerHTML = out;
            statsDiv.textContent = `⏱ Algorithm time: ${(stats.algorithm_time_seconds||0).toFixed(5)}s`;

            // Add click event for modal
            document.querySelectorAll('.book-card').forEach(card => {
                card.addEventListener('click', () => openModal(card));
            });
        })
        .catch(() => {
            resultArea.innerHTML = '<div class="alert">⚠ Search service unavailable.</div>';
            statsDiv.textContent = '⏱ Algorithm time: 0s';
        });
}

