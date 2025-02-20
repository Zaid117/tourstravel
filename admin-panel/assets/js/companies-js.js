$(document).ready(function () {
    // Function to open the View modal with candidate data
    $("#viewModal").on("show.bs.modal", function (event) {
      var button = $(event.relatedTarget);
      var id = button.data("id");
      var firstName = button.data("name");
      var email = button.data("email");
      var phone1 = button.data("phonenumber");
      var city = button.data("city");
      var address = button.data("address");
      var modal = $(this);
      modal.find(".modal-body #viewcompanyname").val(firstName);
      modal.find(".modal-body #companyemail").val(email);
      modal.find(".modal-body #viewcompanynumber").val(phone1);
      modal.find(".modal-body #viewcompanycity").val(city);
      modal.find(".modal-body #companyaddress").val(address);
      modal
        .find(".modal-body input, .modal-body textarea, .modal-body select")
        .prop("disabled", true);
    });
  
    // Function to open the Edit modal with candidate data
    $("#editModal").on("show.bs.modal", function (event) {
      var button = $(event.relatedTarget);
      var id = button.data("id");
      var firstName = button.data("name");
      var email = button.data("email");
      var phone1 = button.data("phonenumber");
      var city = button.data("city");
      var address = button.data("address");
      var modal = $(this);
      modal.find(".modal-body #editcompanyname").val(firstName);
      modal.find(".modal-body #editcompanyemail").val(email);
      modal.find(".modal-body #editcompanyphone").val(phone1);
      modal.find(".modal-body #editcandidatecity").val(city);
      modal.find(".modal-body #editcandidatesaddress").val(address);
      modal.find(".modal-body input[name=companyID]").val(id);
    });
  
    // Function to open the Delete modal with confirmation message
    $("#companyDelete").on("show.bs.modal", function (event) {
      var button = $(event.relatedTarget);
      var id = button.data("id");
      var title = button.data("name");
      var modal = $(this);
      modal.find(".modal-body #title").text(title);
      modal.find(".modal-body input[name=companyDeleteId]").val(id);
  });
  });
  