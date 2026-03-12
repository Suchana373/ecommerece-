  <?php  include './views/admin/superadmin_dashboard.php';?>

<?php


$rows = $db->findall('users');
?>

<h1>table-content</h1>
<div class="container">
    <table class="table">
        <tr>
            <th>S.N</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phonenumber</th>
            <th>Address</th>
            <th>Role</th>
            <th>Gender</th>
            
            <th>Action</th>
        </tr>
          <?php if (!empty($rows)) {?>

        <?php foreach ($rows as $index => $row) { ?>
            <tr>
                <th><?= ++$index ?></th>
                <th><?= $row['name'] ?></th>
                <th><?= $row['email'] ?></th>
                <th><?= $row['phonenumber'] ?></th>
                <th><?= $row['address'] ?></th>
                <th><?= $row['role'] ?></th>
                <th><?= $row['gender'] ?>
                

                <th>
                  <button class='edit-btn'>
                       <a href="/edit?id=<?= $row['id'] ?>">Edit</a>

                    </button>
                    <button class="del-btn">
                        <a href="/delete?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this item?');">Delete
                        </a>
                    </button>
                </th>

            </tr>
        <?php }
        ?>
 <?php }
        ?>

    </table>
</div>


