
<style>
.comment-btn {
    background-color: #28a745;
    color: white;
    border: none;
    padding: 12px 20px;
    font-size: 1rem;
    border-radius: 8px;
    cursor: pointer;
    margin: 20px;
}

.comment-section {
    text-align: center;
    margin-top: 40px;
}

.comment-section .modal {
    position: fixed;
    z-index: 999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0,0,0,0.5);
}

.comment-section .modal-content {
    background-color: #fff;
    color: #222;
    margin: 8% auto;
    padding: 25px;
    width: 90%;
    max-width: 500px;
    border-radius: 10px;
    text-align: left;
}

.comment-section .modal-content input,
.comment-section .modal-content textarea {
    box-sizing: border-box;
    width: 100%;
    margin-bottom: 15px;
    padding: 10px;
    border-radius: 5px;
    border: 1px solid #ccc;
}

.comment-section .modal-content button {
    width: 100%;
    padding: 10px;
    background-color: #28a745;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.comment-section .close-btn {
    float: right;
    font-size: 20px;
    cursor: pointer;
    color: #999;
}
</style>

<div class="comment-section">
    <h2>We Value Your Feedback</h2>
    <p>Leave your comment and help us improve our Lunch Box service.</p>

    <button class="comment-btn" type="button" onclick="openCommentModal()">
        Leave a Comment
    </button>

    <div id="commentModal" class="modal" style="display:none;">
        <div class="modal-content">
            <span class="close-btn" onclick="closeCommentModal()">&times;</span>

            <h3>Leave a Comment</h3>

            <form method="POST" action="index.php">
                <input type="hidden" name="form_type" value="comment">

                <label for="comment_name">Name</label>
                <input type="text" id="comment_name" name="name" required>

                <label for="comment_email">Email</label>
                <input type="email" id="comment_email" name="email" required>

                <label for="comment_text">Comment</label>
                <textarea id="comment_text" name="comment" rows="5" required></textarea>

                <button type="submit">Submit Comment</button>
            </form>
        </div>
    </div>
</div>

<script>
function openCommentModal() {
    document.getElementById('commentModal').style.display = 'block';
}

function closeCommentModal() {
    document.getElementById('commentModal').style.display = 'none';
}
</script>
