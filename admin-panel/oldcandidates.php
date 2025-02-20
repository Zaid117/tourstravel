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
    <?php
    // ADD INSURANCE
    if (isset($_POST['submit'])) {
        $insuranceName = secure($_POST['insuranceName']);
        $insuranceCategory = secure($_POST['category']);
        $insuranceDescription = secure($_POST['insuranceDescription']);
        $targetdir = "./assets/images/storage/insurance/";
        $targetFilePath = basename($_FILES['addCoverImage']['name']);
        $filename = pathinfo($targetFilePath, PATHINFO_FILENAME);
        $extension = pathinfo($targetFilePath, PATHINFO_EXTENSION);
        $newFilename = $filename . '_' . uniqid() . '.' . $extension;
        $targetPath = $targetdir . $newFilename;
        if (compress($_FILES['addCoverImage']['tmp_name'], $targetPath,  410, 270)) {
            $insert = "INSERT INTO `insurance` (`type`, `image`, `heading`, `subHeading`) VALUES ('$insuranceCategory', '$newFilename', '$insuranceName', '$insuranceDescription')";
            if ($mysqli->query($insert) === true) {
                echo "Insurance added successfully!";
            } else {
                echo "Error: " . $insert . "<br>" . $mysqli->error;
            }
        } else {
            echo "Failed to upload file.";
        }
        redirect("insurance-cms.php");
    }
    ?>
    <!-- ADD INSURANCE -->
    <title>Hire Ace Placement</title>
    <?php
    if (isset($_POST['deleteId'])) {
        $id = secure($_POST['deleteId']);
        $sql = "UPDATE `insurance` SET `isDeleted`='1' WHERE `id`= '$id'";
        if ($mysqli->query($sql)) {
            $_SESSION['LOGGEDINN'] = "Insurance Deleted Successfully";
            header("Location: insurance-cms.php");
            exit();
        } else {
            $_SESSION['error'] = "Something Went Wrong";
        }
    }
    ?>
    <!-- edit code  -->
    <?php
    if (isset($_POST['submited'])) {
        $ID = secure($_POST['IDuser']);
        $insuranceName = secure($_POST['editInsurancename']);
        $insuranceCategory = secure($_POST['editInsuranceCategory']);
        $insuranceDescription = secure($_POST['editInsuranceDescription']);
        $imagequery = "";
        if (!empty($_FILES['editCoverImage']['tmp_name'])) {
            $targetdir = "./assets/images/storage/insurance/";
            $targetFilePath = basename($_FILES['editCoverImage']['name']);
            $filename = pathinfo($targetFilePath, PATHINFO_FILENAME);
            $extension = pathinfo($targetFilePath, PATHINFO_EXTENSION);
            $newFilename = $filename . '_' . uniqid() . '.' . $extension;
            $targetPath = $targetdir . $newFilename;
            compress($_FILES['editCoverImage']['tmp_name'], $targetPath,  410, 270);
            $imagequery = ",`image` = '$newFilename'";
        }
        $update = "UPDATE `insurance` SET `type`='$insuranceCategory', `heading`='$insuranceName', `subHeading`='$insuranceDescription' $imagequery WHERE `isDeleted`='0' AND `id`='$ID'";
        if ($mysqli->query($update) === true) {
            echo "Insurance updated!";
        } else {
            echo "Error: " . $update . "<br>" . $mysqli->error;
        }
        redirect("insurance-cms.php");
    }
    ?>
    <!-- edit code ends -->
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
                    <h1 id="pageTitle"><u>CANDIDATES</u></h1>
                </div>
            </div>
            <div class="head-buttons">
            </div>
            <!-- insurance page table  -->
            <div class="table-data ">
                <div class="order">
                    <div class="head">
                        <h3>ADDED INSURANCE's</h3>
                    </div>
                    <table id="example" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>Sr.No</th>
                                <th>Insurance Name</th>
                                <th>Category</th>
                                <th>Created On</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = $mysqli->query("SELECT * FROM `insurance` WHERE `isDeleted` = '0'");
                            $i = 1;
                            while ($row = $sql->fetch_object()) {
                            ?>
                                <tr>
                                    <td class="ps-4"><?= $i ?></td>
                                    <td><?= $row->heading ?></td>
                                    <td><?= $row->type ?></td>
                                    <td><?= $row->createdOn ?></td>
                                    <td class="">
                                        <div class="">
                                            <button type="button" class="btn btn-sm btn-primary btn-rounded hoverBtn p-2 " data-mdb-toggle="modal" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#editModal" data-id="<?= $row->id ?>" data-heading="<?= $row->heading ?>" data-image="<?= $row->image ?>" data-category="<?= $row->type ?>" data-description="<?= $row->subHeading ?>" data-mdb-ripple-init data-mdb-tooltip-init data-mdb-placement="top" title="Edit"><i class='fa-2x bx bx-edit'></i></button>
                                            <button type="button" class="btn btn-sm btn-success btn-rounded hoverBtn p-2 " data-mdb-toggle="modal" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#viewModal" data-id="<?= $row->id ?>" data-heading="<?= $row->heading ?>" data-image="<?= $row->image ?>" data-category="<?= $row->type ?>" data-description="<?= $row->subHeading ?>" data-mdb-ripple-init data-mdb-tooltip-init data-mdb-placement="top" title="View"><i class='fa-2x bx bx-spreadsheet'></i></button>
                                            <button class="btn btn-danger btn-rounded hoverBtn p-2" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#deleteInsurance" data-id="<?= $row->id ?>" data-name=" <?= $row->heading ?>" data-mdb-ripple-init data-mdb-tooltip-init data-mdb-placement="top" title="Delete">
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