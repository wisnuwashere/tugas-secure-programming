<article class="comment-user" id="comment-1">

    <!--comment header-->
    <header class="comment-header">
        <img src="avatar.png" alt="User avatar" class="comment-avatar">

        <div class="comment-author-info">
            <span class="comment-author">WhiteCat_123</span>
            <span class="comment-rank">Member</span>
            <span class="join-date">Join date: 10/12/2005</span>
        </div>

    </header>
    
    <div class="comment-body">
        <p>
            <?php 
                $contoh_komen = "> be me\n> see this cat post\n>Lol!! So cute!\n>i want to pet the cat\n>notices you";
                echo format_greentext($contoh_komen);
            ?>
        </p>
    </div>

    <footer class="comment-footer">
        <button class="like-button">Like</button>
        <button class="reply-button">Reply</button>
        <button type="delete-button">Delete</button> <!--khusus author commentnya-->
    </footer>

</article>  