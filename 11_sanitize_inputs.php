<?php
if (isset($_POST['submit'])) {
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
    $age = filter_input(INPUT_POST, 'age', FILTER_SANITIZE_SPECIAL_CHARS); // <--this is the best way

    // $name = filter_var($_POST['name'],FILTER_SANITIZE_SPECIAL_CHARS);

    echo $name;
    echo $age;
}
?>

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