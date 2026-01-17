<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>ohwow</title>
    <!-- <link rel="icon" href="/favicon.ico" /> -->
    <link rel="stylesheet" href="css/styles.css" />
</head>

<?php
include('initialize.php');

$post_data = getPostData();
?>


<body>
    <header>
        <div class="container">
            <h1>https://www.ohwow.oliviaworld.ca</h1>
        </div>
    </header>

    <main class="container">

    <?php

    foreach($post_data as $post) {
        $date = date("F j, Y", strtotime($post['date']));
        $text = $post['text'];
        $images = explode(",", $post['images']);

        echo "<section id='post{$post['post_id']}'>";
        echo "<h2>{$date}</h2>";
        echo "<p>{$text}</p>";

        foreach($images as $image) {
            $postid = $post['post_id'];
            $imgsrc = trim("img/post{$postid}/{$image}");
            echo "<img src='{$imgsrc}'>";
        }

        echo"</section>";
    }

?>

        <!-- <section id="post1">

            <h2>January 14, 2026</h2>
            <p>There’s a lot going on out there and most of it involves environments of our own creation. Do you ever
                get tired of them? I certainly do, but there’s also a kind of stoicism that emerges from the aging
                concrete and metal. I like the way things get old and dirty and worn, like they are melting back into
                the ground from which they were extracted. A place can be drab and tired, or it can be a time capsule
                and a monument to the impermanent and the everlasting.</p>

            <img src="img/post1/IMG_3786.jpg">
            <img src="img/post1/IMG_3800.jpg">
            <img src="img/post1/IMG_3801.jpg">
            <img src="img/post1/IMG_3802.jpg">
            <img src="img/post1/IMG_3803.jpg">
            <img src="img/post1/IMG_3812.jpg">

        </section> -->

      



    </main>

    <footer>
            <p>olivia steed 2026</p>
    </footer>

    <script>
        // small helper: set current year
        // document.getElementById('year').textContent = new Date().getFullYear();
    </script>
</body>

</html>