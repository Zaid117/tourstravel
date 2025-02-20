 <!-- edit Modal -->
 <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
     <div class="modal-dialog modal-fullscreen">
         <div class="modal-content">
             <div class="modal-header">
                 <h3 class="modal-title" id="editModalLabel">Edit Job Response</h3>
                 <button type="button" class="btn-close" data-mdb-dismiss="modal" aria-label="Close"></button>
             </div>
             <div class="modal-body">
                 <div class="container glassmorphism ">
                     <div class="row p-3">
                         <center>
                             <h3><u>Job Response Details</u></h3>
                         </center>
                         <div class="col-md-6 p-3">
                             <input type="hidden" id="jobResponseUserIDedit" name="jobResponseUserIDedit">
                             <b> <label for="candidateNameedit"> Candidate Name <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                             <div data-mdb-input-init class="form-outline">
                                 <input type="text" name="candidateNameedit" id="candidateNameedit" class="form-control styled-input" />
                                 <label class="form-label" for="candidateNameedit"></label>
                             </div>
                         </div>
                         <div class="col-md-6 p-3">
                             <b> <label for="candidateEmailedit"> Candidate Email <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                             <div data-mdb-input-init class="form-outline">
                                 <input type="text" name="candidateEmailedit" id="candidateEmailedit" class="form-control styled-input" />
                                 <label class="form-label" for="candidateEmailedit"></label>
                             </div>
                         </div>
                         <div class="col-md-6 p-3">
                             <b> <label for="candidatephoneedit"> Canddiate Phone Number <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                             <div data-mdb-input-init class="form-outline">
                                 <input type="text" name="candidatephoneedit" id="candidatephoneedit" class="form-control styled-input" />
                                 <label class="form-label" for="candidatephoneedit"></label>
                             </div>
                         </div>
                         <div class="col-md-6 p-3">
                             <b> <label for="jobnameedit"> Job Name <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                             <div data-mdb-input-init class="form-outline">
                                 <input type="text" name="jobnameedit" id="jobnameedit" class="form-control styled-input" />
                                 <label class="form-label" for="jobnameedit"></label>
                             </div>
                         </div>
                         <div class="col-md-6 p-3">
                             <b> <label for="companynameedit"> Company Name <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                             <div data-mdb-input-init class="form-outline">
                                 <input type="text" name="companynameedit" id="companynameedit" class="form-control styled-input" />
                                 <label class="form-label" for="companynameedit"></label>
                             </div>
                         </div>
                         <div class="col-md-6 p-3">
                             <b> <label for="applicationstatusedit"> Application Status <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                             <div data-mdb-input-init class="form-outline">
                                 <input type="text" name="applicationstatusedit" id="applicationstatusedit" class="form-control styled-input" />
                                 <label class="form-label" for="applicationstatusedit"></label>
                             </div>
                         </div>
                         <div class="col-md-6 p-3">
                             <b> <label for="appliedonedit"> Applied On <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                             <div data-mdb-input-init class="form-outline">
                                 <input type="text" name="appliedonedit" id="appliedonedit" class="form-control styled-input" />
                                 <label class="form-label" for="appliedonedit"></label>
                             </div>
                         </div>
                         <button data-mdb-ripple-init type="submit" name="editcompanysubmitbutton" class="btn btn-primary btn-block mb-4">Edit Response</button>
                     </div>
                 </div>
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
                 <h3 class="modal-title" id="viewModalLabel">View Job Response</h3>
                 <button type="button" class="btn-close" data-mdb-dismiss="modal" aria-label="Close"></button>
             </div>
             <div class="modal-body">
                 <div class="container glassmorphism ">
                     <div class="row p-3">
                         <center>
                             <h3><u>Job Response Details</u></h3>
                         </center>
                         <div class="col-md-6 p-3">
                             <input type="hidden" id="jobResponseUserID" name="jobResponseUserID">
                             <b> <label for="candidateNameview"> Candidate Name <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                             <div data-mdb-input-init class="form-outline">
                                 <input type="text" name="candidateNameview" id="candidateNameview" class="form-control styled-input" />
                                 <label class="form-label" for="candidateNameview"></label>
                             </div>
                         </div>
                         <div class="col-md-6 p-3">
                             <b> <label for="candidateEmailview"> Candidate Email <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                             <div data-mdb-input-init class="form-outline">
                                 <input type="text" name="candidateEmailview" id="candidateEmailview" class="form-control styled-input" />
                                 <label class="form-label" for="candidateEmailview"></label>
                             </div>
                         </div>
                         <div class="col-md-6 p-3">
                             <b> <label for="candidatephoneview"> Canddiate Phone Number <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                             <div data-mdb-input-init class="form-outline">
                                 <input type="text" name="candidatephoneview" id="candidatephoneview" class="form-control styled-input" />
                                 <label class="form-label" for="candidatephoneview"></label>
                             </div>
                         </div>
                         <div class="col-md-6 p-3">
                             <b> <label for="jobnameview"> Job Name <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                             <div data-mdb-input-init class="form-outline">
                                 <input type="text" name="jobnameview" id="jobnameview" class="form-control styled-input" />
                                 <label class="form-label" for="jobnameview"></label>
                             </div>
                         </div>
                         <div class="col-md-6 p-3">
                             <b> <label for="companynameview"> Company Name <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                             <div data-mdb-input-init class="form-outline">
                                 <input type="text" name="companynameview" id="companynameview" class="form-control styled-input" />
                                 <label class="form-label" for="companynameview"></label>
                             </div>
                         </div>
                         <div class="col-md-6 p-3">
                             <b> <label for="applicationstatusview"> Application Status <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                             <div data-mdb-input-init class="form-outline">
                                 <input type="text" name="applicationstatusview" id="applicationstatusview" class="form-control styled-input" />
                                 <label class="form-label" for="applicationstatusview"></label>
                             </div>
                         </div>
                         <div class="col-md-6 p-3">
                             <b> <label for="appliedonview"> Applied On <sup class='text-small'><i class='text-danger fas fa-star-of-life'></i></sup></label></b>
                             <div data-mdb-input-init class="form-outline">
                                 <input type="text" name="appliedonview" id="appliedonview" class="form-control styled-input" />
                                 <label class="form-label" for="appliedonview"></label>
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
 <div class="modal fade" id="deleteResponseModal" data-mdb-backdrop="static" data-mdb-keyboard="false" tabindex="-1" aria-labelledby="deleteResponseModalLabel" aria-hidden="true">
     <div class="modal-dialog">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="deleteResponseModalLabel">Confirm Delete Job Response</h5>
                 <button type="button" class="btn-close" data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
             </div>
             <form method="POST">
                 <div class="modal-body">
                     Are you sure you want to delete <b><span id='title'></span></b>
                     <input type="hidden" name="jobresponseDeleteId">
                 </div>
                 <div class="modal-footer">
                     <button type="submit" id="deleteJobResponse" name="deleteJobResponse" class="btn btn-danger">Delete</button>
                 </div>
             </form>
         </div>
     </div>
 </div>

 <!-- Delete Modal ends  -->
 <!-- Delete Modal -->