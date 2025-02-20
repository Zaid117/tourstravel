 <!-- Add  Modal -->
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
 <!-- Add  Modal end-->
 <!-- edit Modal -->
 <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
     <div class="modal-dialog modal-fullscreen">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="editModalLabel">Edit Investment</h5>
                 <button type="button" class="btn-close" data-mdb-dismiss="modal" aria-label="Close"></button>
             </div>
             <div class="modal-body">
                 <form id="editCandidatesForm" method="POST" enctype="multipart/form-data">
                     <input type="hidden" id="companyID" name="companyID">
                     <div class="container glassmorphism ">
                         <div class="row p-2">
                             <div class="col-sm-12 text-center ">
                                 <center>
                                     <h3><u>Companies Photo</u></h3>
                                 </center>
                                 <div class="photo-box ">
                                     <img src="" alt="company-img" class="img-fluid img-thumbnail">
                                 </div>
                             </div>
                         </div>
                         <div class="row p-4">
                             <center>
                                 <h3><u>Companies Details</u></h3>
                             </center>
                             <div class="col-md-6 p-3">
                                 <b><label for="editcompanyname">Company Name <sup class="text-small"><i class="text-danger fas fa-star-of-life"></i></sup></label></b>
                                 <div data-mdb-input-init class="form-outline">
                                     <input type="text" name="editcompanyname" id="editcompanyname" class="form-control styled-input" maxlength="30" oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g,'')" />
                                     <label class="form-label" for="editcompanyname"></label>
                                 </div>
                             </div>
                             <div class="col-md-6 p-3">
                                 <b><label for="editcompanyemail">Company Email <sup class="text-small"><i class="text-danger fas fa-star-of-life"></i></sup></label></b>
                                 <div data-mdb-input-init class="form-outline">
                                     <input type="text" name="editcompanyemail" id="editcompanyemail" class="form-control styled-input" maxlength="50" oninput="this.value=this.value.replace(/[^a-zA-Z0-9@._-]/g,'')" />
                                     <label class="form-label" for="editcompanyemail"></label>
                                 </div>
                             </div>
                             <div class="col-md-6 p-3">
                                 <b><label for="editcompanyphone">Company Phone Number <sup class="text-small"><i class="text-danger fas fa-star-of-life"></i></sup></label></b>
                                 <div data-mdb-input-init class="form-outline">
                                     <input type="text" name="editcompanyphone" id="editcompanyphone" class="form-control styled-input" maxlength="10" oninput="this.value=this.value.replace(/[^0-9]/g,'')" />
                                     <label class="form-label" for="editcompanyphone"></label>
                                 </div>
                             </div>
                             <div class="col-md-6 p-3">
                                 <b><label for="editcandidatecity">Company City <sup class="text-small"><i class="text-danger fas fa-star-of-life"></i></sup></label></b>
                                 <div data-mdb-input-init class="form-outline">
                                     <input type="text" name="editcandidatecity" id="editcandidatecity" class="form-control styled-input" maxlength="25" oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g,'')" />
                                     <label class="form-label" for="editcandidatecity"></label>
                                 </div>
                             </div>
                             <div class="col-md-12 p-3">
                                 <b><label for="editcandidatesaddress">Company Address <sup class="text-small"><i class="text-danger fas fa-star-of-life"></i></sup></label></b>
                                 <div data-mdb-input-init class="form-outline">
                                     <textarea name="editcandidatesaddress" id="editcandidatesaddress" class="form-control" maxlength="200" oninput="this.value=this.value.replace(/[^a-zA-Z0-9,.\s]/g,'')"></textarea>
                                     <label class="form-label" for="editcandidatesaddress"></label>
                                 </div>
                             </div>
                             <button data-mdb-ripple-init type="submit" name="editcompanysubmitbutton" class="btn btn-primary btn-block mb-4">Edit Company</button>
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
                 <h3 class="modal-title" id="viewModalLabel">View Company</h3>
                 <button type="button" class="btn-close" data-mdb-dismiss="modal" aria-label="Close"></button>
             </div>
             <div class="modal-body">
                 <div class="container glassmorphism ">
                     <div class="row ">
                         <div class="col-sm-6 ">
                             <h3>Company Photo</h3>
                             <div class="photo-box">
                                 <img src="" alt="company-img" id="company-img" class="img-fluid img-thumbnail">
                             </div>
                         </div>
                     </div>
                     <div class="row p-3">
                         <center>
                             <h3><u>Company Details</u></h3>
                         </center>
                         <div class="col-md-6 p-3">
                             <input type="hidden" id="companyUserID" name="companyUserID">
                             <b> <label for="viewcompanyname"> Company Name <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                             <div data-mdb-input-init class="form-outline">
                                 <input type="text" name="viewcompanyname" id="viewcompanyname" class="form-control styled-input" />
                                 <label class="form-label" for="viewcompanyname"></label>
                             </div>
                         </div>
                         <div class="col-md-6 p-3">
                             <b> <label for="companyemail"> Company Email <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                             <div data-mdb-input-init class="form-outline">
                                 <input type="text" name="companyemail" id="companyemail" class="form-control styled-input" />
                                 <label class="form-label" for="companyemail"></label>
                             </div>
                         </div>
                         <div class="col-md-6 p-3">
                             <b> <label for="viewcompanynumber"> Company Phone Number  <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                             <div data-mdb-input-init class="form-outline">
                                 <input type="text" name="viewcompanynumber" id="viewcompanynumber" class="form-control styled-input" />
                                 <label class="form-label" for="viewcompanynumber"></label>
                             </div>
                         </div>
                         <div class="col-md-6 p-3">
                             <b> <label for="viewcompanycity"> Company City <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                             <div data-mdb-input-init class="form-outline">
                                 <input type="text" name="viewcompanycity" id="viewcompanycity" class="form-control styled-input" />
                                 <label class="form-label" for="viewcompanycity"></label>
                             </div>
                         </div>
                         <div class="col-md-12 p-3">
                             <b>
                                 <label for="companyaddress">
                                     Company Address
                                     <sup class="text-small">
                                         <i class="text-danger fas fa-star-of-life"></i>
                                     </sup>
                                 </label>
                             </b>
                             <div data-mdb-input-init class="form-outline">
                                 <textarea name="companyaddress" id="companyaddress" class="form-control"></textarea>
                                 <label class="form-label" for="companyaddress"></label>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 </div>
 </div>
 <!-- View Modal ends -->
 <!-- Delete Modal -->
 <!-- Delete Modal  -->
 <div class="modal fade" id="companyDelete" data-mdb-backdrop="static" data-mdb-keyboard="false" tabindex="-1" aria-labelledby="deleteInvestmentLabel" aria-hidden="true">
     <div class="modal-dialog">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="deleteInvestmentLabel"> Confirm Delete Enquiry</h5>
                 <button type="button" class="btn-close" data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
             </div>
             <form method="POST">
                 <div class="modal-body">
                     Are you sure you want to delete <b><span id='title'></span></b>
                     <input type="hidden" name='companyDeleteId'>
                 </div>
                 <div class=" modal-footer">
                     <button type="submit" id="deletecompany" name="deletecompany" class="btn btn-danger">Delete</button>
                 </div>
             </form>
         </div>
     </div>
 </div>
 <!-- Delete Modal ends  -->
 <!-- Delete Modal -->