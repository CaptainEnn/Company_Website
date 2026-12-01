console.log("Comments JavaScript loaded");

const commentForm = document.getElementById('commentForm');

console.log("Comment form found:", commentForm);

document.addEventListener('DOMContentLoaded', () => {
    const params = new URLSearchParams(window.location.search);
    const postId = params.get('id');

    const commentForm = document.getElementById('commentForm');
    const commentsList = document.getElementById('commentsList');
    const commentMessage = document.getElementById('commentMessage');

    if (!postId || !commentForm || !commentsList) {
        console.error('Missing post ID or comment elements.');
        return;
    }

    // Load comments for the CURRENT blog post
    async function loadComments() {
        try {
            const response = await fetch(
                `../api/blog-comments.php?post_id=${encodeURIComponent(postId)}`,
                { cache: 'no-store' }
            );

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.error || 'Unable to load comments.');
            }

            document.getElementById('averageRating').textContent =
                `${data.average_rating} / 5`;

            document.getElementById('totalRatings').textContent =
                `${data.total} review(s)`;

            commentsList.replaceChildren();

            if (data.comments.length === 0) {
                commentsList.textContent = 'No comments yet. Be the first!';
                return;
            }

            data.comments.forEach(item => {
                const card = document.createElement('div');
                card.className = 'comment-card';

                const name = document.createElement('h4');
                name.textContent = item.name;

                const stars = document.createElement('p');
                stars.className = 'comment-stars';
                stars.textContent =
                    '★'.repeat(Number(item.rating)) +
                    '☆'.repeat(5 - Number(item.rating));

                const comment = document.createElement('p');
                comment.textContent = item.comment;

                const date = document.createElement('small');
                date.textContent = new Date(item.created_at).toLocaleString();

                card.append(name, stars, comment, date);
                commentsList.appendChild(card);
            });

        } catch (error) {
            console.error(error);
            commentsList.textContent = error.message;
        }
    }

    
    commentForm.addEventListener('submit', async function(event) {
    event.preventDefault();

    const formData = new FormData(commentForm);

    formData.set('post_id', postId);

    console.log("Sending comment data:");
    console.log("Post ID:", formData.get('post_id'));
    console.log("Name:", formData.get('name'));
    console.log("Rating:", formData.get('rating'));
    console.log("Comment:", formData.get('comment'));

    try {
        const response = await fetch('../api/blog-comments.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        console.log("Server response:", data);

        if (!response.ok) {
            throw new Error(data.error || 'Submission failed.');
        }

        commentMessage.textContent = data.message;

        commentForm.reset();

        await loadComments();

    } catch (error) {
        console.error("Comment submission error:", error);
        commentMessage.textContent = error.message;
    }
});


    loadComments();
});
