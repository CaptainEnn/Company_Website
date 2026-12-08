
let posts = [];
let currentCategory = 'All';

const articleList = document.getElementById('articleList');
const resultCount = document.getElementById('resultCount');
const searchInput = document.getElementById('searchInput');


async function fetchJSON(url) {
    const response = await fetch(url);
    const text = await response.text();

    try {
        return JSON.parse(text);
    } catch (error) {
        console.error("Server response:", text);

        throw new Error(
            "Invalid JSON response. Check the API URL or PHP error."
        );
    }
}
// Load posts from the database.
async function loadPosts() {
    if (!articleList) return;

    articleList.textContent = 'Loading articles...';

    try {
        const response = await fetch('../../api/blog-posts.php');
        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Could not load articles.');
        }

        posts = data.posts;
        searchPosts();

    } catch (error) {
        articleList.textContent = error.message;
    }
}

// Display article cards.
function displayPosts(postArray) {
    if (!articleList) return;

    articleList.innerHTML = '';

    if (resultCount) {
        resultCount.textContent =
            `Showing ${postArray.length} article(s)`;
    }

    if (postArray.length === 0) {
        articleList.textContent = 'No articles found.';
        return;
    }

    postArray.forEach(post => {
        const card = document.createElement('div');
        card.className = 'article-card';

        const image = document.createElement('img');
        image.src = post.image || '';
        image.alt = post.title;
        image.addEventListener('click', () => viewPost(post.id));

        const info = document.createElement('div');
        info.className = 'article-info';

        const category = document.createElement('p');
        category.className = 'article-category';
        category.textContent = post.category;

        const title = document.createElement('h3');
        title.textContent = post.title;
        title.addEventListener('click', () => viewPost(post.id));

        const description = document.createElement('p');
        description.textContent = post.description;

        const author = document.createElement('p');
        author.className = 'author';

        const date = new Date(post.created_at).toLocaleDateString();

        author.textContent = `By ${post.author} | ${date}`;

        const link = document.createElement('a');
        link.href = `post.html?id=${post.id}`;
        link.className = 'read-more';
        link.textContent = 'Read Article →';

        info.append(category, title, description, author, link);
        card.append(image, info);
        articleList.appendChild(card);
    });
}

// Search posts.
function searchPosts() {
    if (!articleList) return;

    const keyword = searchInput
        ? searchInput.value.toLowerCase().trim()
        : '';

    const filteredPosts = posts.filter(post => {
        const searchableText = `
            ${post.title}
            ${post.category}
            ${post.description}
            ${post.keywords || ''}
            ${post.author}
        `.toLowerCase();

        const matchesKeyword = searchableText.includes(keyword);

        const matchesCategory =
            currentCategory === 'All' ||
            post.category === currentCategory;

        return matchesKeyword && matchesCategory;
    });

    displayPosts(filteredPosts);
}

// Filter by category.
function filterCategory(category) {
    currentCategory = category;
    searchPosts();
}

// Open a post.
function viewPost(postId) {
    window.location.href = `post.html?id=${postId}`;
}

// Search while typing.
if (searchInput) {
    searchInput.addEventListener('input', searchPosts);
}

// Load articles on the blog homepage.
if (articleList) {
    loadPosts();
}

// Load a single article on post.html.
async function loadSinglePost() {
    const content = document.getElementById('postContent');

    if (!content) return;

    const productLink = document.getElementById('productLink');
    const params = new URLSearchParams(window.location.search);
    const postId = params.get('id');

    if (!postId || !/^\d+$/.test(postId)) {
        content.textContent = 'Article not found.';
        return;
    }

    try {
        const response = await fetch(
            `../../api/blog-posts.php?id=${encodeURIComponent(postId)}`
        );

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Article not found.');
        }

        const post = data.post;

        document.title = `${post.title} - Fashion Center Blog`;

        content.innerHTML = '';

        if (post.image) {
            const image = document.createElement('img');
            image.className = 'post-image';
            image.src = post.image;
            image.alt = post.title;
            content.appendChild(image);
        }

        const category = document.createElement('p');
        category.className = 'post-category';
        category.textContent = post.category;

        const title = document.createElement('h1');
        title.textContent = post.title;

        const meta = document.createElement('div');
        meta.className = 'post-meta';

        const date = new Date(post.created_at).toLocaleDateString();
        meta.textContent = `By ${post.author} | ${date}`;

        const body = document.createElement('div');
        body.className = 'post-body';
        body.textContent = post.content;

        content.append(category, title, meta, body);

        if (productLink) {
            productLink.innerHTML = '';

            if (post.product_id) {
                const box = document.createElement('div');
                box.className = 'related-product';

                const heading = document.createElement('h2');
                heading.textContent = 'Interested in This Product?';

                const description = document.createElement('p');
                description.textContent =
                    'Check out the related product available in our Fashion Center store.';

                const link = document.createElement('a');
                link.href =
                    `../product_website/product.html?id=${encodeURIComponent(post.product_id)}`;
                link.textContent = 'View Product →';

                box.append(heading, description, link);
                productLink.appendChild(box);
            }
        }

    } catch (error) {
        content.textContent = error.message;
    }
}

loadSinglePost();
