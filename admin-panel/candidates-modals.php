 <!-- View Modal   -->
 <div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
     <div class="modal-dialog modal-fullscreen">
         <div class="modal-content">
             <div class="modal-header">
                 <h3 class="modal-title " id="viewModalLabel">View Candidates</h3>
                 <button type="button" class="btn-close" data-mdb-dismiss="modal" aria-label="Close"></button>
             </div>
             <div class="modal-body">
                 <div class="container glassmorphism ">
                     <div class="row ">
                         <div class="col-sm-6 ">
                             <h3>Canadidate's Photo</h3>
                             <div class="photo-box">
                                 <img src="" alt="candidate-img" id="candidate-img" class="img-fluid img-thumbnail">
                             </div>
                         </div>
                     </div>
                     <div class="row p-3">
                         <center>
                             <h3><u>Canadidate's Details</u></h3>
                         </center>
                         <div class="col-md-6 p-3">
                             <input type="hidden" id="candidateUserID" name="userIDcandidate">
                             <b> <label for="viewCandidatefirstname"> Candidate First Name <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                             <div data-mdb-input-init class="form-outline">
                                 <input type="text" name="ViewCandidatefirstname" id="ViewCandidatefirstname" class="form-control styled-input" />
                                 <label class="form-label" for="ViewCandidatefirstname"></label>
                             </div>
                         </div>
                         <div class="col-md-6 p-3">
                             <b> <label for="viewCandidatelastname"> Candidate Last Name <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                             <div data-mdb-input-init class="form-outline">
                                 <input type="text" name="viewCandidatelastname" id="viewCandidatelastname" class="form-control styled-input" />
                                 <label class="form-label" for="viewCandidatelastname"></label>
                             </div>
                         </div>
                         <div class="col-md-6 p-3">
                             <b> <label for="candidateemail"> Candidate Email <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                             <div data-mdb-input-init class="form-outline">
                                 <input type="text" name="candidateemail" id="candidateemail" class="form-control styled-input" />
                                 <label class="form-label" for="candidateemail"></label>
                             </div>
                         </div>
                         <div class="col-md-6 p-3">
                             <b> <label for="candidatephone1"> Candidate Phone Number 1 <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                             <div data-mdb-input-init class="form-outline">
                                 <input type="text" name="candidatephone1" id="candidatephone1" class="form-control styled-input" />
                                 <label class="form-label" for="candidatephone1"></label>
                             </div>
                         </div>
                         <div class="col-md-6 p-3">
                             <b> <label for="candidatephone2"> Candidate Phone Number 2 <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                             <div data-mdb-input-init class="form-outline">
                                 <input type="text" name="candidatephone2" id="candidatephone2" class="form-control styled-input" />
                                 <label class="form-label" for="candidatephone2"></label>
                             </div>
                         </div>
                         <div class="col-md-6 p-3">
                             <b> <label for="candidatecity"> Candidate City <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                             <div data-mdb-input-init class="form-outline">
                                 <input type="text" name="candidatecity" id="candidatecity" class="form-control styled-input" />
                                 <label class="form-label" for="candidatecity"></label>
                             </div>
                         </div>
                         <div class="col-md-6 p-3">
                             <b> <label for="candidateage"> Candidate Age <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                             <div data-mdb-input-init class="form-outline">
                                 <input type="text" name="candidateage" id="candidateage" class="form-control styled-input" />
                                 <label class="form-label" for="candidateage"></label>
                             </div>
                         </div>
                         <div class="col-md-6 p-3">
                             <b> <label for="candidatemaritialstatus"> Candidate Maritial Status <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                             <div data-mdb-input-init class="form-outline">
                                 <input type="text" name="candidatemaritialstatus" id="candidatemaritialstatus" class="form-control styled-input" />
                                 <label class="form-label" for="candidatemaritialstatus"></label>
                             </div>
                         </div>
                         <div class="col-md-6 p-3">
                             <b> <label for="candidatdisability"> Candidate Disability <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                             <div data-mdb-input-init class="form-outline">
                                 <input type="text" name="candidatdisability" id="candidatdisability" class="form-control styled-input" />
                                 <label class="form-label" for="candidatdisability"></label>
                             </div>
                         </div>
                         <div class="col-md-6 p-3">
                             <b> <label for="candidategender"> Candidate Gender <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                             <div data-mdb-input-init class="form-outline">
                                 <input type="text" name="candidategender" id="candidategender" class="form-control styled-input" />
                                 <label class="form-label" for="candidategender"></label>
                             </div>
                         </div>
                         <div class="col-md-6 p-3">
                             <b>
                                 <label for="candidateskills">
                                     Candidate Skills
                                     <sup class="text-small">
                                         <i class="text-danger fas fa-star-of-life"></i>
                                     </sup>
                                 </label>
                             </b>
                             <div data-mdb-input-init class="form-outline">
                                 <textarea name="candidateskills" id="candidateskills" class="form-control"></textarea>
                                 <label class="form-label" for="candidateskills"></label>
                             </div>
                         </div>
                         <div class="col-md-6 p-3">
                             <b>
                                 <label for="candidatesaddress">
                                     Candidate Address
                                     <sup class="text-small">
                                         <i class="text-danger fas fa-star-of-life"></i>
                                     </sup>
                                 </label>
                             </b>
                             <div data-mdb-input-init class="form-outline">
                                 <textarea name="candidatesaddress" id="candidatesaddress" class="form-control"></textarea>
                                 <label class="form-label" for="candidatesaddress"></label>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
             <div class="modal-footer">
                 <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.05);">
                     © 2024 Copyright: Hire Ace Placement, Designed with <span class="pe-2 ps-2" style="color: red;">&hearts;</span> by
                     <a class="ps-2" href="https://www.linkedin.com/in/mohdzaidrehmatpure1/" target="_blank">Zaid Rehmatpure</a>
                 </div>
             </div>
         </div>
     </div>
 </div>
 <!-- View Modal Ends  -->
 <!-- Edit Modal -->
 <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
     <div class="modal-dialog modal-fullscreen">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="editModalLabel">Edit Candidates</h5>
                 <button type="button" class="btn-close" data-mdb-dismiss="modal" aria-label="Close"></button>
             </div>
             <div class="modal-body">
                 <form id="editCandidatesForm" method="POST" enctype="multipart/form-data">
                     <input type="hidden" id="userIDcandidate" name="userIDcandidate">
                     <div class="container glassmorphism ">
                         <div class="row p-2">
                             <div class="col-sm-12 text-center ">
                                 <center>
                                     <h3><u>Canadidate's Photo</u></h3>
                                 </center>
                                 <div class="photo-box ">
                                     <img src="" alt="candidate-img" class="img-fluid img-thumbnail">
                                 </div>
                             </div>
                         </div>
                         <div class="row p-4">
                             <center>
                                 <h3><u>Candidate's Details</u></h3>
                             </center>
                             <div class="col-md-6 p-3">
                                 <b><label for="editCandidatefirstname">Candidate First Name <sup class="text-small"><i class="text-danger fas fa-star-of-life"></i></sup></label></b>
                                 <div data-mdb-input-init class="form-outline">
                                     <input type="text" name="editCandidatefirstname" id="editCandidatefirstname" class="form-control styled-input" maxlength="25" oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g,'')" />
                                     <label class="form-label" for="editCandidatefirstname"></label>
                                 </div>
                             </div>
                             <div class="col-md-6 p-3">
                                 <b><label for="editCandidatelastname">Candidate Last Name <sup class="text-small"><i class="text-danger fas fa-star-of-life"></i></sup></label></b>
                                 <div data-mdb-input-init class="form-outline">
                                     <input type="text" name="editCandidatelastname" id="editCandidatelastname" class="form-control styled-input" maxlength="25" oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g,'')" />
                                     <label class="form-label" for="editCandidatelastname"></label>
                                 </div>
                             </div>
                             <div class="col-md-6 p-3">
                                 <b><label for="editcandidateemail">Candidate Email <sup class="text-small"><i class="text-danger fas fa-star-of-life"></i></sup></label></b>
                                 <div data-mdb-input-init class="form-outline">
                                     <input type="text" name="editcandidateemail" id="editcandidateemail" class="form-control styled-input" maxlength="50" oninput="this.value=this.value.replace(/[^a-zA-Z0-9@._-]/g,'')" />
                                     <label class="form-label" for="editcandidateemail"></label>
                                 </div>
                             </div>
                             <div class="col-md-6 p-3">
                                 <b><label for="editcandidatephone1">Candidate Phone Number 1 <sup class="text-small"><i class="text-danger fas fa-star-of-life"></i></sup></label></b>
                                 <div data-mdb-input-init class="form-outline">
                                     <input type="text" name="editcandidatephone1" id="editcandidatephone1" class="form-control styled-input" maxlength="10" oninput="this.value=this.value.replace(/[^0-9]/g,'')" />
                                     <label class="form-label" for="editcandidatephone1"></label>
                                 </div>
                             </div>
                             <div class="col-md-6 p-3">
                                 <b><label for="editcandidatephone2">Candidate Phone Number 2 <sup class="text-small"><i class="text-danger fas fa-star-of-life"></i></sup></label></b>
                                 <div data-mdb-input-init class="form-outline">
                                     <input type="text" name="editcandidatephone2" id="editcandidatephone2" class="form-control styled-input" maxlength="10" oninput="this.value=this.value.replace(/[^0-9]/g,'')" />
                                     <label class="form-label" for="editcandidatephone2"></label>
                                 </div>
                             </div>
                             <div class="col-md-6 p-3">
                                 <b><label for="editcandidatecity">Candidate City <sup class="text-small"><i class="text-danger fas fa-star-of-life"></i></sup></label></b>
                                 <div data-mdb-input-init class="form-outline">
                                     <input type="text" name="editcandidatecity" id="editcandidatecity" class="form-control styled-input" maxlength="25" oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g,'')" />
                                     <label class="form-label" for="editcandidatecity"></label>
                                 </div>
                             </div>
                             <div class="col-md-6 p-3">
                                 <b><label for="editcandidateage">Candidate Age <sup class="text-small"><i class="text-danger fas fa-star-of-life"></i></sup></label></b>
                                 <div data-mdb-input-init class="form-outline">
                                     <input type="text" name="editcandidateage" id="editcandidateage" class="form-control styled-input" maxlength="2" oninput="this.value=this.value.replace(/[^0-9]/g,'')" />
                                     <label class="form-label" for="editcandidateage"></label>
                                 </div>
                             </div>
                             <div class="col-md-6 p-3">
                                 <b><label for="editcandidatemaritialstatus">Candidate Marital Status <sup class="text-small"><i class="text-danger fas fa-star-of-life"></i></sup></label></b>
                                 <div data-mdb-input-init class="form-outline">
                                     <input type="text" name="editcandidatemaritialstatus" id="editcandidatemaritialstatus" class="form-control styled-input" maxlength="15" oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g,'')" />
                                     <label class="form-label" for="editcandidatemaritialstatus"></label>
                                 </div>
                             </div>
                             <div class="col-md-6 p-3">
                                 <b><label for="editcandidatdisability">Candidate Disability <sup class="text-small"><i class="text-danger fas fa-star-of-life"></i></sup></label></b>
                                 <div data-mdb-input-init class="form-outline">
                                     <input type="text" name="editcandidatdisability" id="editcandidatdisability" class="form-control styled-input" maxlength="50" oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g,'')" />
                                     <label class="form-label" for="editcandidatdisability"></label>
                                 </div>
                             </div>
                             <div class="col-md-6 p-3">
                                 <b><label for="editcandidategender">Candidate Gender <sup class="text-small"><i class="text-danger fas fa-star-of-life"></i></sup></label></b>
                                 <div data-mdb-input-init class="form-outline">
                                     <input type="text" name="editcandidategender" id="editcandidategender" class="form-control styled-input" maxlength="10" oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g,'')" />
                                     <label class="form-label" for="editcandidategender"></label>
                                 </div>
                             </div>
                             <div class="col-md-6 p-3">
                                 <b><label for="editcandidateskills">Candidate Skills <sup class="text-small"><i class="text-danger fas fa-star-of-life"></i></sup></label></b>
                                 <div data-mdb-input-init class="form-outline">
                                     <textarea name="editcandidateskills" id="editcandidateskills" class="form-control" maxlength="200" oninput="this.value=this.value.replace(/[^a-zA-Z0-9,.\s]/g,'')"></textarea>
                                     <label class="form-label" for="editcandidateskills"></label>
                                 </div>
                             </div>
                             <div class="col-md-6 p-3">
                                 <b><label for="editcandidatesaddress">Candidate Address <sup class="text-small"><i class="text-danger fas fa-star-of-life"></i></sup></label></b>
                                 <div data-mdb-input-init class="form-outline">
                                     <textarea name="editcandidatesaddress" id="editcandidatesaddress" class="form-control" maxlength="200" oninput="this.value=this.value.replace(/[^a-zA-Z0-9,.\s]/g,'')"></textarea>
                                     <label class="form-label" for="editcandidatesaddress"></label>
                                 </div>
                             </div>
                             <button data-mdb-ripple-init type="submit" name="editcandidatessubmitbutton" class="btn btn-primary btn-block mb-4">Edit Candidate</button>
                         </div>
                     </div>
                 </form>
             </div>
             <div class="modal-footer">
                 <div class="text-center">
                     <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.05);">
                         © 2024 Copyright: Hire Ace Placement, Designed with <span class="pe-2 ps-2" style="color: red;">&hearts;</span> by
                         <a class="ps-2" href="https://www.linkedin.com/in/mohdzaidrehmatpure1/" target="_blank">Zaid Rehmatpure</a>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 </div>
 <!-- Edit modal ends -->
 <!-- Delete Modal  -->
 <div class="modal fade" id="deleteInsurance" data-mdb-backdrop="static" data-mdb-keyboard="false" tabindex="-1" aria-labelledby="deleteInsuranceLabel" aria-hidden="true">
     <div class="modal-dialog">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="deleteInsuranceLabel"> Confirm Delete Candidate</h5>
                 <button type="button" class="btn-close" data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
             </div>
             <form method="POST">
                 <div class="modal-body">
                     Are you sure you want to delete <b><span id='title'></span></b>
                     <input type="hidden" name='deleteId' id="deleteId">
                 </div>
                 <div class=" modal-footer">
                     <button type="submit" name="deleteCandidate" id="deleteCandidate" class="btn btn-danger">Delete</button>
                 </div>
             </form>
         </div>
     </div>
 </div>
 <!-- Delete Modal ends  -->