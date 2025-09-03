<?php include 'inc/header.php'; ?>

<?php
// $feedback = [
//   [
//     'id' => '1',
//     'name' => 'Beth williams',
//     'email' => 'beth@gmail.com',
//     'body' => 'this is ok'
//   ],
//   [
//     'id' => '2',
//     'name' => 'Seth williams',
//     'email' => 'Seth@gmail.com',
//     'body' => 'this is not ok'
//   ],
//   [
//     'id' => '3',
//     'name' => 'Veth williams',
//     'email' => 'Veth@gmail.com',
//     'body' => 'this is amazing'
//   ],
// ]

$sql = 'SELECT * FROM feedback';
$result = mysqli_query($conn, $sql);
$feedback = mysqli_fetch_all($result, MYSQLI_ASSOC);

?>

<h2>Past Feedback</h2>

<?php if (empty($feedback)): ?>
  <p class="lead mt3">There is no Feedback</p>
<?php endif; ?>

<?php foreach ($feedback as $item): ?>
  <div class="card my-3 w-75">
    <div class="card-body text-center">
      <?php echo $item['body']; ?>
      <div class="text-secondary mt-2">
        By <?php echo $item['name']; ?> on <?php echo $item['date']; ?>
      </div>
    </div>
  </div>
<?php endforeach; ?>

<?php include 'inc/footer.php'; ?>