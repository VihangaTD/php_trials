<?php
/*$_GET & POST supergoals */
/*
we can pass data though urls amd forms using the $_GET and $_POST supergoals.
*/
if (isset($_POST['submit'])) {
    echo $_POST['name'];
    echo $_POST['age'];
}
?>

<a href="<?php echo $_SERVER['PHP_SELF']; ?>?name=John&age=30">Click</a>

<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST"> <!-- usually GET use for searching something -->
    <div>
        <label for="name">Name: </label>
        <input type="text" name='name'>
    </div>
    <div>
        <label for="age">Age: </label>
        <input type="text" name='age'>
    </div>
    <input type="Submit" value="Submit" name='submit'>

</form>