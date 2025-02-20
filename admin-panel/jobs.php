<?php require('required/header.php') ?>
<?php
if (!isset($_SESSION['LOGGEDINN'])) {
    header("location: login.php");
}
// ADD INVESTMENT
if (isset($_POST['addInvestment'])) {
    $investmentName = secure($_POST['investmentName']);
    $investmentDescription = secure($_POST['investmentDescription']);
    $investmentIcons = secure($_POST['investmentIcons']);
    $targetdir = "./assets/images/storage/investment/";
    $targetFilePath = basename($_FILES['newCoverImage']['name']);
    $filename = pathinfo($targetFilePath, PATHINFO_FILENAME);
    $extension = pathinfo($targetFilePath, PATHINFO_EXTENSION);
    $newFilename = $filename . '_' . uniqid() . '.' . $extension;
    $targetPath = $targetdir . $newFilename;
    if (compress($_FILES['newCoverImage']['tmp_name'], $targetPath,  410, 270)) {
        $insert = "INSERT INTO `investment` (`heading`, `content`,`image`,`icon`) VALUES ('$investmentName', '$investmentDescription','$newFilename','$investmentIcons')";
        if ($mysqli->query($insert) === true) {
            echo "Investment added successfully!";
        } else {
            echo "Error: " . $insert . "<br>" . $mysqli->error;
        }
    } else {
        echo "Failed to upload file.";
    }
    redirect("investment-cms.php");
}
// ADD INVESTMENT
// Edit INVESTMENT  
if (isset($_POST['editInvestment'])) {
    $ID = secure($_POST['IDuser']);
    $investmentName = secure($_POST['editInvestmentname']);
    $investmentDescription = secure($_POST['editInvestmentDescription']);
    $investmentIcons = secure($_POST['editInvestmentIcons']);
    $imagequery = "";
    if (!empty($_FILES['editCoverImage']['tmp_name'])) {
        $targetdir = "./assets/images/storage/investment/";
        $targetFilePath = basename($_FILES['editCoverImage']['name']);
        $filename = pathinfo($targetFilePath, PATHINFO_FILENAME);
        $extension = pathinfo($targetFilePath, PATHINFO_EXTENSION);
        $newFilename = $filename . '_' . uniqid() . '.' . $extension;
        $targetPath = $targetdir . $newFilename;
        compress($_FILES['editCoverImage']['tmp_name'], $targetPath,  410, 270);
        $imagequery = ",`image` = '$newFilename'";
    }
    $update = "UPDATE `investment` SET `heading`='$investmentName', `content`='$investmentDescription', `icon`= '$investmentIcons' $imagequery WHERE `isDeleted`='0' AND `id`='$ID'";
    if ($mysqli->query($update) === true) {
        echo "Investment updated!";
    } else {
        echo "Failed to upload file.";
    }
    redirect("investment-cms.php");
}
// Edit INVESTMENT ends
// Delete INVESTMENT 
if (isset($_POST['investmentDeleteId'])) {
    $id = secure($_POST['investmentDeleteId']);
    $sql = "UPDATE `investment` SET `isDeleted`='1' WHERE `id`= '$id'";
    if ($mysqli->query($sql)) {
        $_SESSION['LOGGEDINN'] = "Investment Deleted Successfully";
        header("Location: investment-cms.php");
        exit();
    } else {
        $_SESSION['error'] = "Something Went Wrong";
    }
}
// Delete INVESTMENT Ends



// Edit Text
if (isset($_POST['editText'])) {
    $ID = secure($_POST['textIDuser']);
    $editInvestmentText = secure($_POST['editInvestmentDescription']);
    if (!empty($editInvestmentText)) {
        $update = "UPDATE `trending_text` SET `ongoingInvestment`='$editInvestmentText' WHERE `isDeleted`='0' AND `id`='$ID'";
    }
    if ($mysqli->query($update) === true) {
        echo "Text updated!";
    } else {
        echo "Failed to upload file.";
    }
    redirect("investment-cms.php");
}
// Edit Text


// Delete Text 
if (isset($_POST['textDeleteId'])) {
    $id = secure($_POST['textDeleteId']);
    $sql = "UPDATE `trending_text` SET `isDeleted`='1' WHERE `id`= '$id'";
    if ($mysqli->query($sql)) {
        $_SESSION['LOGGEDINN'] = "Investment Text Deleted Successfully";
        header("Location: investment-cms.php");
        exit();
    } else {
        $_SESSION['error'] = "Something Went Wrong";
    }
}
// Delete Text Ends
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hire Ace Placement </title>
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
                    <h1><u>JOBS</u></h1>
                </div>
            </div>
            <div class="head-buttons">
                <div class="right">
                    <button type="button" class="btn btn-outline-info" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#addInvestmentModal"> <i class='bx bxs-plus-circle pe-2'></i>Add Jobs</button>
                </div>
            </div>
            <!-- Investment page table  -->
            <div class="table-data">
                <div class="order">
                    <div class="head">
                        <h3>List of Jobs</h3>
                    </div>
                    <table id="example" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>Sr.No</th>
                               <th style="min-width: 150px; max-width: 200px;">Title</th>   
                               <th style="min-width: 150px; max-width: 200px;">Description</th>
                               <th style="min-width: 150px; max-width: 200px;">Type</th>
                               <th style="min-width: 150px; max-width: 200px;">Location</th>
                               <th style="min-width: 150px; max-width: 200px;">Salary</th>
                               <th style="min-width: 150px; max-width: 200px;">Experience</th>
                               <th style="min-width: 150px; max-width: 200px;">Qualification</th>
                               <th style="min-width: 150px; max-width: 200px;">Timings</th>
                               <th style="min-width: 150px; max-width: 200px;">Designation</th>
                               <th style="min-width: 150px; max-width: 200px;">Process</th>
                               <th style="min-width: 150px; max-width: 200px;">Openings</th>
                               <th style="min-width: 150px; max-width: 200px;">Requirements</th>
                               <th style="min-width: 150px; max-width: 200px;">Status</th>
                               <th style="min-width: 150px; max-width: 200px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = $mysqli->query("SELECT * FROM `job` WHERE `isDeleted` = '0'");
                            $i = 1;
                            while ($row = $sql->fetch_object()) {
                            ?>
                                <tr>
                                    <td class="ps-4"><?= $i ?></td>
                                    <td><?= $row->title ?></td>
                                    <td><?= $row->description ?></td>
                                    <td><?= $row->type ?></td>
                                    <td><?= $row->location ?></td>
                                    <td><?= $row->salary ?></td>
                                    <td><?= $row->experienceRequired ?></td>
                                    <td><?= $row->qualifications ?></td>
                                    <td><?= $row->timings ?></td>
                                    <td><?= $row->designation ?></td>
                                    <td><?= $row->process ?></td>
                                    <td><?= $row->openings ?></td>
                                    <td><?= $row->requirements ?></td>
                                    <td><?= $row->status ?></td>
                                    <td class="">
                                        <div class="">
                                            <button type="button" class="btn btn-sm btn-primary btn-rounded hoverBtn p-2 " data-mdb-toggle="modal" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#editModal" data-id="<?= $row->id ?>" data-heading="<?= $row->heading ?>" data-image="<?= $row->image ?>" data-content="<?= $row->content ?>" data-icon="<?= $row->icon ?>" data-mdb-ripple-init data-mdb-tooltip-init data-mdb-placement="top" title="Edit"><i class='fa-2x bx bx-edit'></i></button>
                                            <button type="button" class="btn btn-sm btn-success btn-rounded hoverBtn p-2 " data-mdb-toggle="modal" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#viewModal" data-id="<?= $row->id ?>" data-heading="<?= $row->heading ?>" data-image="<?= $row->image ?>" data-content="<?= $row->content ?>" data-icon="<?= $row->icon ?>" data-mdb-ripple-init data-mdb-tooltip-init data-mdb-placement="top" title="View"><i class='fa-2x bx bx-spreadsheet'></i></button>
                                            <button class="btn btn-danger btn-rounded hoverBtn p-2" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#deleteInvestment" data-id="<?= $row->id ?>" data-name=" <?= $row->name ?>" data-mdb-ripple-init data-mdb-tooltip-init data-mdb-placement="top" title="Delete">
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
            <!-- Investment page table  -->
        </main>
        <!-- MAIN -->
        <?php require('jobs-modals.php'); ?>
    </section>
    <?php require('required/footer.php') ?>
    <script src="assets/js/investment-js.js"></script>
</body>

</html>