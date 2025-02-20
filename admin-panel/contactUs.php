<?php require('required/header.php') ?>
<?php
if (!isset($_SESSION['LOGGEDINN'])) {
    header("location: login.php");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hire Ace Placement</title>
</head>

<body>
    <?php require('required/sidebar.php') ?>
    <!-- CONTENT -->
    <section id="content">
        <?php require('required/navbar.php') ?>
        <!-- MAIN -->
        <main>
            <div class="head-title">
                <div class="left">
                    <h1 id="pageTitle"><u>Contact US</u></h1>
                </div>
            </div>
            <div class="head-buttons">
            </div>
            <!-- candidates page table  -->
            <div class="table-data ">
                <div class="order">
                    <div class="head">
                        <h3>List Of Contact Us Queries</h3>
                    </div>
                    <table id="example" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th style="min-width: 60px;">Sr.No</th>
                                <th style="min-width: 150px; max-width: 200px;"> Name</th>
                                <th style="min-width: 200px; max-width: 300px;">Email</th>
                                <th style="min-width: 200px; max-width: 300px;">Phone Number</th>
                                <th class="pe-3" style="min-width: 210px; max-width: 300px;">Message</th>
                                <th style="min-width: 90px; max-width: 300px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = $mysqli->query("SELECT * FROM `contact_us` WHERE `isDeleted` = '0'");
                            $i = 1;
                            while ($row = $sql->fetch_object()) {
                            ?>
                                <tr>
                                    <td class="ps-4"><?= $i ?></td>
                                    <td><?= nl2br($row->name) ?></td>
                                    <td><?= nl2br($row->email) ?></td>
                                    <td><?= nl2br($row->phone) ?></td>
                                    <td><?= nl2br($row->message) ?></td>
                                    <td class="">
                                        <div class="">
                                            <button type="button" class="btn btn-sm btn-primary btn-rounded hoverBtn p-2 " data-mdb-toggle="modal" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#editModal" data-id="<?= $row->id ?>" data-heading="<?= $row->heading ?>" data-image="<?= $row->image ?>" data-category="<?= $row->type ?>" data-description="<?= $row->subHeading ?>" data-mdb-ripple-init data-mdb-tooltip-init data-mdb-placement="top" title="Edit"><i class='fa-2x bx bx-edit'></i></button>
                                            <button type="button" class="btn btn-sm btn-success btn-rounded hoverBtn p-2 " data-mdb-toggle="modal" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#viewModal" data-id="<?= $row->id ?>" data-heading="<?= $row->heading ?>" data-image="<?= $row->image ?>" data-category="<?= $row->type ?>" data-description="<?= $row->subHeading ?>" data-mdb-ripple-init data-mdb-tooltip-init data-mdb-placement="top" title="View"><i class='fa-2x bx bx-spreadsheet'></i></button>
                                            <button class="btn btn-danger btn-rounded hoverBtn p-2" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#deleteInsurance" data-id="<?= $row->id ?>" data-name=" <?= $row->firstName ?>" data-mdb-ripple-init data-mdb-tooltip-init data-mdb-placement="top" title="Delete">
                                                <i class=' fa-2x bx bx-trash-alt'></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php
                                $i++;
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
        <!-- MAIN -->
        <?php require('insurance-modals.php'); ?>
    </section>
    <!-- CONTENT -->
    <?php require('required/footer.php') ?>
    <script src="assets/js/insurance-js.js"></script>
</body>

</html>