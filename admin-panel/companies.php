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
if (isset($_POST['editcompanysubmitbutton'])) {
    $ID = secure($_POST['companyID']);
    $companyName = secure($_POST['editcompanyname']);
    $companyemail = secure($_POST['editcompanyemail']);
    $companyphone = secure($_POST['editcompanyphone']);
    $companycity = secure($_POST['editcandidatecity']);
    $companyaddress = secure($_POST['editcandidatesaddress']);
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
    $update = "UPDATE `company` SET `name`='$companyName',`email`='$companyemail',`phoneNumber`=' $companyphone',`address`='$companyaddress',`city`='$companycity' WHERE `isDeleted`='0' AND `id`='$ID'";
    if ($mysqli->query($update) === true) {
        echo "Investment updated!";
    } else {
        echo "Failed to upload file.";
    }
    redirect("companies.php");
}
// Edit INVESTMENT ends
// Delete INVESTMENT 
if (isset($_POST['deletecompany'])) {
    $id = secure($_POST['companyDeleteId']);
    $sql = "UPDATE `company` SET `isDeleted`='1' WHERE `id`= '$id'";
        if ($mysqli->query($sql)) {
        $_SESSION['LOGGEDINN'] = "Company Deleted Successfully";
        header("Location: companies.php");
        exit();
    } else {
        $_SESSION['error'] = "Something Went Wrong";
    }
}
// Delete INVESTMENT Ends
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AL-Taiba</title>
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
                    <h1><u>COMPANIES</u></h1>
                </div>
            </div>
            <div class="head-buttons">
                <div class="right">
                    <button type="button" class="btn btn-outline-info" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#addInvestmentModal"> <i class='bx bxs-plus-circle pe-2'></i>Add Company</button>
                </div>
            </div>
            <!-- Investment page table  -->
            <div class="table-data">
                <div class="order">
                    <div class="head">
                        <h3>List of Companies</h3>
                    </div>
                    <table id="example" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>Sr.No</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone Number</th>
                                <th>Address</th>
                                <th>City</th>
                                <th>Created On </th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = $mysqli->query("SELECT * FROM `company` WHERE `isDeleted` = '0'");
                            $i = 1;
                            while ($row = $sql->fetch_object()) {
                            ?>
                                <tr>
                                    <td class="ps-4"><?= $i ?></td>
                                    <td><?=nl2br( $row->name) ?></td>
                                    <td><?=nl2br($row->email) ?></td>
                                    <td><?= $row->phoneNumber ?></td>
                                    <td><?= nl2br($row->address) ?></td>
                                    <td><?= nl2br($row->city) ?></td>
                                    <td><?= $row->createdOn ?></td>
                                    <td class="">
                                        <div class="">
                                            <button type="button" class="btn btn-sm btn-primary btn-rounded hoverBtn p-2 " data-mdb-toggle="modal" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#editModal" data-id="<?= $row->id ?>" data-name="<?= $row->name ?>" data-email="<?= $row->email ?>" data-phonenumber="<?= $row->phoneNumber ?>"data-address="<?= $row->address ?>"data-city="<?= $row->city ?>"data-mdb-ripple-init data-mdb-tooltip-init data-mdb-placement="top" title="Edit"><i class='fa-2x bx bx-edit'></i></button>

                                            <button type="button" class="btn btn-sm btn-success btn-rounded hoverBtn p-2 " data-mdb-toggle="modal" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#viewModal" data-id="<?= $row->id ?>"  data-name="<?= $row->name ?>" data-email="<?= $row->email ?>" data-phoneNumber="<?= $row->phoneNumber ?>"data-address="<?= $row->address ?>"data-city="<?= $row->city ?>"data-mdb-ripple-init data-mdb-tooltip-init data-mdb-placement="top" title="View"><i class='fa-2x bx bx-spreadsheet'></i></button>

                                            <button class="btn btn-danger btn-rounded hoverBtn p-2" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#companyDelete" data-id="<?= $row->id ?>" data-name=" <?= $row->name ?>" data-mdb-ripple-init data-mdb-tooltip-init data-mdb-placement="top" title="Delete">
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
        <?php require('companies-modals.php'); ?>
    </section>
    <?php require('required/footer.php') ?>
    <script src="assets/js/companies-js.js"></script>
</body>

</html>