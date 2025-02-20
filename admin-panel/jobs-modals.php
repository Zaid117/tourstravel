 <!-- Add Investment Modal -->
 <div class="modal fade" id="addInvestmentModal" tabindex="-1" aria-labelledby="addInvestmentModalLabel" aria-hidden="true">
     <div class="modal-dialog modal-fullscreen">
         <div class="modal-content">
             <div class="modal-header">
                 <h1 class="modal-title text-black" id="addInvestmentModalLabel">Add Investment</h1>
                 <button type="button" class="btn-close" data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
             </div>
             <div class="modal-body">
                 <form method="post" enctype="multipart/form-data">
                     <div class="container">
                         <div class="row">
                             <div class="col-3">
                                 <div class='addimage'>
                                     <div class='imageUploadContainer'>
                                         <label class="form-label" for="newCoverImage">Cover Image<sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label>
                                         <div class='input-group'>
                                             <div class='custom-file'>
                                                 <input data-max-size='0' accept='image/jpeg, application/pdf' type='file' class='custom-file-input imageUploader' id='newCoverImage' name='newCoverImage'>
                                                 <label class="custom-file-label" for="newCoverImage">Choose file...</label>
                                             </div>
                                         </div>
                                         <img class='img-fluid' onerror="this.onerror=null;this.src='assets/images/not-found.svg'">
                                     </div>
                                 </div>
                             </div>
                             <div class="col-9">
                                 <div class="row mb-3">
                                     <div class="col">
                                         <b> <label> Investment Name <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                                         <div data-mdb-input-init class="form-outline">
                                             <input type="text" name="investmentName" id="investmentName" class="form-control" />
                                             <label class="form-label" for="investmentName"></label>
                                         </div>
                                     </div>
                                     <div class="col">
                                         <b> <label> Investment Icon <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                                         <div class="mb-3 ">
                                             <select class="icon-selectors-add form-control" name="investmentIcons">
                                                 <?php require('required/allIcons.php');
                                                    foreach ($allIcons as $icon) {
                                                        $text = explode(" ", $icon)[1];
                                                        $text = str_replace("fa-", " ", $text);
                                                        $text = str_replace("-", " ", $text);
                                                        $text = ucwords($text);
                                                    ?>
                                                     <option value="<?= $icon ?>"><?= $text ?></option>
                                                 <?php } ?>
                                             </select>
                                         </div>
                                     </div>
                                 </div>
                                 <b> <label> Investment Description <sup class='text-small '><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                                 <div data-mdb-input-init class="form-outline mb-4">
                                     <textarea class="form-control" name="investmentDescription" id="investmentDescription" rows="4"></textarea>
                                     <label class="form-label" for="investmentDescription"></label>
                                 </div>
                                 <button data-mdb-ripple-init type="submit" name="addInvestment" class="btn btn-primary btn-block mb-4">Add Investment</button>
                             </div>
                         </div>
                     </div>
                 </form>
             </div>
         </div>
     </div>
 </div>
 <!-- Add Investment Modal end-->
 <!-- edit Modal -->
 <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
     <div class="modal-dialog modal-fullscreen">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="editModalLabel">Edit Investment</h5>
                 <button type="button" class="btn-close" data-mdb-dismiss="modal" aria-label="Close"></button>
             </div>
             <div class="modal-body">
                 <form method="post" enctype="multipart/form-data">
                     <div class="container">
                         <div class="row">
                             <div class="col-3">
                                 <div class='addimage'>
                                     <div class='imageUploadContainer'>
                                         <label class="form-label" for="newCoverImage">Cover Image<sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label>
                                         <div class='input-group'>
                                             <div class='custom-file'>
                                                 <input data-max-size='0' accept='image/jpeg, application/pdf' type='file' class='custom-file-input imageUploader' id='editNewCoverImage' name='editCoverImage'>
                                                 <label class="custom-file-label" for="newCoverImage">Choose file...</label>
                                             </div>
                                         </div>
                                         <img class='img-fluid edit-image' onerror="this.onerror=null;this.src='assets/images/not-found.svg'">
                                     </div>
                                 </div>
                             </div>
                             <div class="col-9">
                                 <div class="row mb-4">
                                     <div class="col">
                                         <input type="hidden" id="IDuser" name="IDuser">
                                         <b> <label for="editInvestmentName"> Investment Name <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                                         <div data-mdb-input-init class="form-outline">
                                             <input type="text" name="editInvestmentname" id="editInvestmentName" class="form-control" />
                                             <label class="form-label" for="editInvestmentName"></label>
                                         </div>
                                     </div>
                                     <div class="col">
                                         <b> <label> Investment Icon <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                                         <div class="mb-3 ">
                                             <select class="icon-selectors-edit form-control" name="editInvestmentIcons" id="editInvestmentIcons">
                                                 <?php require('required/allIcons.php');
                                                    foreach ($allIcons as $icon) {
                                                        $text = explode(" ", $icon)[1];
                                                        $text = str_replace("fa-", " ", $text);
                                                        $text = str_replace("-", " ", $text);
                                                        $text = ucwords($text);
                                                    ?>
                                                     <option value="<?= $icon ?>"><?= $text ?></option>
                                                 <?php } ?>
                                             </select>
                                         </div>
                                     </div>
                                 </div>
                                 <b> <label for="editInvestmentContent"> Investment Description <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                                 <div data-mdb-input-init class="form-outline mb-4">
                                     <textarea class="form-control" name="editInvestmentDescription" id="editInvestmentContent" rows="4"></textarea>
                                     <label class="form-label" for="editInvestmentContent"></label>
                                 </div>
                                 <button data-mdb-ripple-init type="submit" name="editInvestment" class="btn btn-primary btn-block mb-4">Edit Investment</button>
                             </div>
                         </div>
                     </div>
                 </form>
             </div>
         </div>
     </div>
 </div>
 <!-- Edit Modal ends -->
 <!-- View Modal -->
 <div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
     <div class="modal-dialog modal-fullscreen">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="viewModalLabel">View Investment</h5>
                 <button type="button" class="btn-close" data-mdb-dismiss="modal" aria-label="Close"></button>
             </div>
             <div class="modal-body">
                 <form method="post" enctype="multipart/form-data">
                     <div class="container">
                         <div class="row">
                             <div class="col-3">
                                 <div class='addimage'>
                                     <div class='imageUploadContainer'>
                                         <label class="form-label" for="viewwCoverImage">Cover Image<sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label>
                                         <div class='input-group'>
                                             <div class='custom-file'>
                                                 <input data-max-size='0' accept='image/jpeg, application/pdf' type='file' class='custom-file-input imageUploader' id='viewwCoverImage' name='viewwCoverImage'>
                                                 <label class="custom-file-label" for="viewwCoverImage">Choose file...</label>
                                             </div>
                                         </div>
                                         <img class='img-fluid change-image-on-edit' onerror="this.onerror=null;this.src='assets/images/not-found.svg'">
                                     </div>
                                 </div>
                             </div>
                             <div class="col-9">
                                 <div class="row mb-4">
                                     <div class="col">
                                         <input type="hidden" id="IDuser" name="userID">
                                         <b> <label for="editInvestmentName"> Investment Name <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                                         <div data-mdb-input-init class="form-outline">
                                             <input type="text" name="editInvestmentname" id="viewInvestmentName" class="form-control" />
                                             <label class="form-label" for="editInvestmentName"></label>
                                         </div>
                                     </div>
                                     <div class="col">
                                         <b> <label> Investment Icon <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                                         <div class="mb-3 ">
                                             <select class="icon-selectors-edit form-control" name="editInvestmentIcons" id="viewInvestmentIcons">
                                                 <?php require('required/allIcons.php');
                                                    foreach ($allIcons as $icon) {
                                                        $text = explode(" ", $icon)[1];
                                                        $text = str_replace("fa-", " ", $text);
                                                        $text = str_replace("-", " ", $text);
                                                        $text = ucwords($text);
                                                    ?>
                                                     <option value="<?= $icon ?>"><?= $text ?></option>
                                                 <?php } ?>
                                             </select>
                                         </div>
                                     </div>
                                 </div>
                                 <b> <label for="editInvestmentContent"> Investment Description <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                                 <div data-mdb-input-init class="form-outline mb-4">
                                     <textarea class="form-control" name="editInvestmentDescription" id="viewInvestmentContent" rows="4"></textarea>
                                     <label class="form-label" for="viewInvestmentContent"></label>
                                 </div>
                             </div>
                         </div>
                     </div>
             </div>
             </form>
         </div>
     </div>
 </div>
 </div>
 <!-- View Modal ends -->
 <!-- Delete Modal -->
 <!-- Delete Modal  -->
 <div class="modal fade" id="deleteInvestment" data-mdb-backdrop="static" data-mdb-keyboard="false" tabindex="-1" aria-labelledby="deleteInvestmentLabel" aria-hidden="true">
     <div class="modal-dialog">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="deleteInvestmentLabel"> Confirm Delete Enquiry</h5>
                 <button type="button" class="btn-close" data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
             </div>
             <form method="POST">
                 <div class="modal-body">
                     Are you sure you want to delete <b><span id='title'></span></b>
                     <input type="hidden" name='investmentDeleteId'>
                 </div>
                 <div class=" modal-footer">
                     <button type="submit" class="btn btn-danger">Delete</button>
                 </div>
             </form>
         </div>
     </div>
 </div>
 <!-- Delete Modal ends  -->
 <!-- Delete Modal -->