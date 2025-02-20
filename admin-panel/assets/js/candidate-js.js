$(document).ready(function () {
  // Function to open the View modal with candidate data
  $("#viewModal").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget);
    var id = button.data("id");
    var firstName = button.data("firstname");
    var lastName = button.data("lastname");
    var email = button.data("email");
    var phone1 = button.data("phonenumber1");
    var phone2 = button.data("phonenumber2");
    var city = button.data("city");
    var age = button.data("age");
    var maritalStatus = button.data("maritalstatus");
    var disability = button.data("disability");
    var gender = button.data("gender");
    var skills = button.data("skill");
    var address = button.data("address");
    var modal = $(this);
    modal.find(".modal-body #ViewCandidatefirstname").val(firstName);
    modal.find(".modal-body #viewCandidatelastname").val(lastName);
    modal.find(".modal-body #candidateemail").val(email);
    modal.find(".modal-body #candidatephone1").val(phone1);
    modal.find(".modal-body #candidatephone2").val(phone2);
    modal.find(".modal-body #candidatecity").val(city);
    modal.find(".modal-body #candidateage").val(age);
    modal.find(".modal-body #candidatemaritialstatus").val(maritalStatus);
    modal.find(".modal-body #candidatdisability").val(disability);
    modal.find(".modal-body #candidategender").val(gender);
    modal.find(".modal-body #candidateskills").val(skills);
    modal.find(".modal-body #candidatesaddress").val(address);
    modal
      .find(".modal-body input, .modal-body textarea, .modal-body select")
      .prop("disabled", true);
  });

  // Function to open the Edit modal with candidate data
  $("#editModal").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget);
    var id = button.data("id");
    var firstName = button.data("firstname");
    var lastName = button.data("lastname");
    var email = button.data("email");
    var phone1 = button.data("phonenumber1");
    var phone2 = button.data("phonenumber2");
    var city = button.data("city");
    var age = button.data("age");
    var maritalStatus = button.data("maritalstatus");
    var disability = button.data("disability");
    var gender = button.data("gender");
    var skills = button.data("skill");
    var address = button.data("address");
    var modal = $(this);
    modal.find(".modal-body #editCandidatefirstname").val(firstName);
    modal.find(".modal-body #editCandidatelastname").val(lastName);
    modal.find(".modal-body #editcandidateemail").val(email);
    modal.find(".modal-body #editcandidatephone1").val(phone1);
    modal.find(".modal-body #editcandidatephone2").val(phone2);
    modal.find(".modal-body #editcandidatecity").val(city);
    modal.find(".modal-body #editcandidateage").val(age);
    modal.find(".modal-body #editcandidatemaritialstatus").val(maritalStatus);
    modal.find(".modal-body #editcandidatdisability").val(disability);
    modal.find(".modal-body #editcandidategender").val(gender);
    modal.find(".modal-body #editcandidateskills").val(skills);
    modal.find(".modal-body #editcandidatesaddress").val(address);
    modal.find(".modal-body input[name=userIDcandidate]").val(id);
  });

  // Function to open the Delete modal with confirmation message
  $("#deleteInsurance").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget);
    var id = button.data("id");
    var title = button.data("firstname");
    var modal = $(this);
    modal.find(".modal-body #title").text(title);
    modal.find(".modal-body input[name=deleteId]").val(id);
});
});
