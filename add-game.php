<?php
require_once 'partials/header.php';
?>

    <form action="save-game.php" method="POST">
        <label for="title">title</label>
        <input type="text" name="title">

        <label for="year">year</label>
        <input type="text" name="year">

        <label for="genre">Select Game Type:</label>
        <select id="genre" name="genre">
            <option value="puzzle">Puzzle</option>
            <option value="trivia">Trivia</option>
            <option value="racing">Racing</option>
        </select>


        <label for="url">url</label>
        <input type="text" name="url">
        <button>Submit</button>
    </form>

<?php
require_once 'partials/footer.php';
?>
