<?php require('required/header.php') ?>
<?php
if (!isset($_SESSION['LOGGEDINN'])) {
    header("location: login.php");
}
?>
<?php
// Edit INVESTMENT  
if (isset($_POST['editcandidatessubmitbutton'])) {
    $Id = secure($_POST['userIDcandidate']);
    $firstName = secure($_POST['editCandidatefirstname']);
    $lastName = secure($_POST['editCandidatelastname']);
    $email = secure($_POST['editcandidateemail']);
    $pn1 = secure($_POST['editcandidatephone1']);
    $pn2 = secure($_POST['editcandidatephone2']);
    $address = secure($_POST['editcandidatesaddress']);
    $city = secure($_POST['editcandidatecity']);
    $age = secure($_POST['editcandidateage']);
    $gender = secure($_POST['editcandidategender']);
    $skill = secure($_POST['editcandidateskills']);
    $maritial = secure($_POST['editcandidatemaritialstatus']);
    $disability = secure($_POST['editcandidatdisability']);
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
    $update = "UPDATE `candidate` SET 
    `firstName`='$firstName', 
    `lastName`='$lastName', 
    `email`='$email', 
    `phoneNumber1`='$pn1', 
    `phoneNumber2`='$pn2', 
    `address`='$address', 
    `city`='$city', 
    `age`='$age', 
    `gender`='$gender', 
    `skill`='$skill', 
    `maritalStatus`='$maritial', 
    `disability`='$disability' 
    WHERE `isDeleted`='0' AND `id`='$Id'";
    if ($mysqli->query($update) === true) {
        echo "Investment updated!";
    } else {
        echo "Failed to upload file.";
    }
    redirect("candidates.php");
}
// Edit INVESTMENT ends
// Delete INVESTMENT 
if (isset($_POST['deleteCandidate'])) {
    $id = secure($_POST['deleteId']);
    $sql = "UPDATE `candidate` SET `isDeleted`='1' WHERE `id`= '$id'";
    if ($mysqli->query($sql)) {
        $_SESSION['LOGGEDINN'] = "candidates Deleted Successfully";
        header("Location: candidates.php");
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
                    <h1 id="pageTitle"><u>CANDIDATES</u></h1>
                </div>
            </div>
            <div class="head-buttons">
            </div>
            <!-- candidates page table  -->
            <div class="table-data ">
                <div class="order">
                    <div class="head">
                        <h3>List Of Candidates</h3>
                    </div>
                    <table id="example" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th style="min-width: 60px;">Sr.No</th>
                                <th style="min-width: 150px; max-width: 200px;">First Name</th>
                                <th style="min-width: 150px; max-width: 200px;">Last Name</th>
                                <th style="min-width: 200px; max-width: 300px;">Email</th>
                                <th style="min-width: 150px; max-width: 200px;">Phone Number 1</th>
                                <th style="min-width: 150px; max-width: 200px;">Phone Number 2</th>
                                <th style="min-width: 300px; max-width: 400px;">Address</th>
                                <th style="min-width: 150px; max-width: 200px;">City</th>
                                <th style="min-width: 80px; max-width: 100px;">Age</th>
                                <th style="min-width: 120px; max-width: 150px;">Gender</th>
                                <th style="min-width: 200px; max-width: 250px;">Skill</th>
                                <th style="min-width: 150px; max-width: 200px;">Marital Status</th>
                                <th style="min-width: 150px; max-width: 200px;">Disability</th>
                                <th style="min-width: 200px; max-width: 250px;">Created On</th>
                                <th style="min-width: 120px; max-width: 300px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = $mysqli->query("SELECT * FROM `candidate` WHERE `isDeleted` = '0'");
                            $i = 1;
                            while ($row = $sql->fetch_object()) {
                            ?>
                                <tr>
                                    <td class="ps-4"><?= $i ?></td>
                                    <td><?= nl2br($row->firstName) ?></td>
                                    <td><?= nl2br($row->lastName) ?></td>
                                    <td><?= nl2br($row->email) ?></td>
                                    <td><?= nl2br($row->phoneNumber1) ?></td>
                                    <td><?= nl2br($row->phoneNumber2) ?></td>
                                    <td><?= nl2br($row->address) ?></td>
                                    <td><?= nl2br($row->city) ?></td>
                                    <td><?= $row->age ?></td>
                                    <td><?= $row->gender ?></td>
                                    <td><?= nl2br($row->skill) ?></td>
                                    <td><?= $row->maritalStatus ?></td>
                                    <td><?= $row->disability ?></td>
                                    <td><?= $row->createdOn ?></td>
                                    <td class="">
                                        <div class="">
                                            <button type="button" class="btn btn-sm btn-primary btn-rounded hoverBtn p-2 " data-mdb-toggle="modal" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#editModal" data-id="<?= $row->id ?>" data-firstname="<?= $row->firstName ?>" data-lastName="<?= $row->lastName ?>" data-email="<?= $row->email ?>" data-phoneNumber1="<?= $row->phoneNumber1 ?>" data-phoneNumber2="<?= $row->phoneNumber2 ?>" data-address="<?= $row->address ?>" data-city="<?= $row->city ?>" data-age="<?= $row->age ?>" data-gender="<?= $row->gender ?>" data-skill="<?= $row->skill ?>" data-maritalStatus="<?= $row->maritalStatus ?>" data-disability="<?= $row->disability ?>" data-createdOn="<?= $row->createdOn ?>" data-mdb-ripple-init data-mdb-tooltip-init data-mdb-placement="top" title="Edit"><i class='fa-2x bx bx-edit'></i></button>

                                            <button type="button" class="btn btn-sm btn-success btn-rounded hoverBtn p-2 " data-mdb-toggle="modal" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#viewModal" data-id="<?= $row->id ?>" data-firstname="<?= $row->firstName ?>" data-lastName="<?= $row->lastName ?>" data-email="<?= $row->email ?>" data-phoneNumber1="<?= $row->phoneNumber1 ?>" data-phoneNumber2="<?= $row->phoneNumber2 ?>" data-address="<?= $row->address ?>" data-city="<?= $row->city ?>" data-age="<?= $row->age ?>" data-gender="<?= $row->gender ?>" data-skill="<?= $row->skill ?>" data-maritalStatus="<?= $row->maritalStatus ?>" data-disability="<?= $row->disability ?>" data-createdOn="<?= $row->createdOn ?>" data-mdb-ripple-init data-mdb-tooltip-init data-mdb-placement="top" title="View"><i class='fa-2x bx bx-spreadsheet'></i></button>

                                            <button class="btn btn-danger btn-rounded hoverBtn p-2" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#deleteInsurance" data-id="<?= $row->id ?>" data-firstname=" <?= $row->firstName ?>" data-mdb-ripple-init data-mdb-tooltip-init data-mdb-placement="top" title="Delete">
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
        <?php require('candidates-modals.php'); ?>
    </section>
    <!-- CONTENT -->
    <?php require('required/footer.php') ?>
    <script src="assets/js/candidate-js.js"></script>
</body>

</html>