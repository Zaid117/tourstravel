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
if (isset($_POST['deleteJobResponse'])) {
    $id = secure($_POST['jobresponseDeleteId']);
    $sql = "UPDATE `candidate_job_response` SET `isDeleted`='1' WHERE `id`= '$id'";
    if ($mysqli->query($sql)) {
        $_SESSION['LOGGEDINN'] = "Response Deleted Successfully";
        header("Location: job-response.php");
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
                    <h1><u>Job-Response</u></h1>
                </div>
            </div>
            <!-- Investment page table  -->
            <div class="table-data">
                <div class="order">
                    <div class="head">
                        <h3>List of Job Responses</h3>
                    </div>
                    <table id="example" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>Sr.No</th>
                                <th>Candidate Name</th>
                                <th>Candidate Email</th>
                                <th>Candidate Phone Number</th>
                                <th>Job Name</th>
                                <th>Company Name</th>
                                <th>Application Status</th>
                                <th>Applied On</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = $mysqli->query("
                                SELECT 
                                    cmp.name AS `CompanyName`,
                                    j.title AS `JobTitle`,
                                    CONCAT(cd.firstName, ' ', cd.lastName) AS `CandidateName`,
                                    cd.email AS `CandidateEmail`,
                                    cd.phoneNumber1 AS `CandidatePhone`,
                                    cjr.applicationStatus AS `ApplicationStatus`,
                                    cjr.AppliedOn AS `AppliedOn`,
                                    cjr.id AS `ID`  
                                FROM 
                                    candidate_job_response cjr
                                INNER JOIN 
                                    job j ON cjr.jobId = j.id
                                INNER JOIN 
                                    company cmp ON cjr.companyId = cmp.id
                                INNER JOIN 
                                    candidate cd ON cjr.candidateId = cd.id
                                WHERE 
                                    cjr.isDeleted = 0
                                ORDER BY 
                                    cjr.AppliedOn DESC;
                            ");
                            $i = 1;
                            while ($row = $sql->fetch_object()) {
                            ?>
                                <tr>
                                    <td class="ps-4"><?= $i ?></td>
                                    <td><?= htmlspecialchars($row->CandidateName) ?></td>
                                    <td><?= htmlspecialchars($row->CandidateEmail) ?></td>
                                    <td><?= htmlspecialchars($row->CandidatePhone) ?></td>
                                    <td><?= htmlspecialchars($row->JobTitle) ?></td>
                                    <td><?= htmlspecialchars($row->CompanyName) ?></td>
                                    <td><?= htmlspecialchars($row->ApplicationStatus) ?></td>
                                    <td><?= htmlspecialchars($row->AppliedOn) ?></td>
                                    <td>
                                        <div>
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-primary btn-rounded hoverBtn p-2"
                                                data-mdb-toggle="modal"
                                                data-mdb-ripple-init
                                                data-mdb-modal-init
                                                data-mdb-target="#editModal"
                                                data-id="<?= $row->ID ?>"
                                                data-company-name="<?= $row->CompanyName ?>"
                                                data-job-title="<?= $row->JobTitle ?>"
                                                data-candidate-name="<?= $row->CandidateName ?>"
                                                data-candidate-email="<?= $row->CandidateEmail ?>"
                                                data-candidate-phone="<?= $row->CandidatePhone ?>"
                                                data-application-status="<?= $row->ApplicationStatus ?>"
                                                data-applied-on="<?= $row->AppliedOn ?>"
                                                data-mdb-tooltip-init
                                                data-mdb-placement="top"
                                                title="Edit">
                                                <i class='fa-2x bx bx-edit'></i>
                                            </button>

                                            <button
                                                type="button"
                                                class="btn btn-sm btn-success btn-rounded hoverBtn p-2"
                                                data-mdb-toggle="modal"
                                                data-mdb-ripple-init
                                                data-mdb-modal-init
                                                data-mdb-target="#viewModal"
                                                data-id="<?= $row->ID ?>"
                                                data-company-name="<?= $row->CompanyName ?>"
                                                data-job-title="<?= $row->JobTitle ?>"
                                                data-candidate-name="<?= $row->CandidateName ?>"
                                                data-candidate-email="<?= $row->CandidateEmail ?>"
                                                data-candidate-phone="<?= $row->CandidatePhone ?>"
                                                data-application-status="<?= $row->ApplicationStatus ?>"
                                                data-applied-on="<?= $row->AppliedOn ?>"
                                                data-mdb-tooltip-init
                                                data-mdb-placement="top"
                                                title="View">
                                                <i class='fa-2x bx bx-spreadsheet'></i>
                                            </button>

                                            <button
                                                class="btn btn-danger btn-rounded hoverBtn p-2"
                                                data-mdb-ripple-init
                                                data-mdb-modal-init
                                                data-mdb-target="#deleteResponseModal"
                                                data-id="<?= $row->ID ?>"
                                                data-name="<?= $row->CandidateName ?>"
                                                title="Delete">
                                                <i class='fa-2x bx bx-trash-alt'></i>
                                            </button>

                                        </div>
                                    </td>
                                </tr>
                            <?php
                                $i++;
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- Investment page table  -->
        </main>
        <!-- MAIN -->
        <?php require('job-response-modal.php'); ?>
    </section>
    <?php require('required/footer.php') ?>
    <script src="assets/js/jobresponse-js.js"></script>
</body>

</html>