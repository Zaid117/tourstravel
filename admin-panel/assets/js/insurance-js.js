$("#viewModal").on("show.bs.modal", function (event) {
  var button = $(event.relatedTarget);
  var id = button.data("id");
  var Image = button.data("image");
  var heading = button.data("heading");
  var category = button.data("category");
  var description = button.data("description");
  var modal = $(this);
  modal
    .find(".modal-body .change-image-on-edit")
    .attr("src", "assets/images/storage/insurance/" + Image);
  modal.find(".modal-body #insuranceName").val(heading);
  modal.find(".modal-body #viewInsuranceCategory").val(category);
  modal.find(".modal-body #insuranceDescription").val(description);
  modal.find(".modal-body input[name=userID]").val(id);
  modal.find(".modal-body input").prop("disabled", true);
  modal.find(".modal-body textarea").prop("disabled", true);
  modal.find(".modal-body select").prop("disabled", true);
});
$("#editModal").on("show.bs.modal", function (event) {
  var button = $(event.relatedTarget);
  var Id = button.data("id");
  var Image = button.data("image");
  var Insuranceheading = button.data("heading");
  var Typecategory = button.data("category");
  var Insurancedescription = button.data("description");
  var modal = $(this);
  modal
    .find(".modal-body .edit-image")
    .attr("src", "assets/images/storage/insurance/" + Image);
  modal.find(".modal-body #editInsuranceName").val(Insuranceheading);
  modal.find(".modal-body #editInsuranceCategory").val(Typecategory);
  modal.find(".modal-body #editInsuranceDescription").val(Insurancedescription);
  modal.find(".modal-body input[name=IDuser]").val(Id);
});
// Delete modal Js
$("#deleteInsurance").on("show.bs.modal", function (event) {
  var button = $(event.relatedTarget);
  var id = button.data("id");
  var title = button.data("name");
  var modal = $(this);
  modal.find(".modal-body #title").text(title);
  modal.find(".modal-body input[name=deleteId]").val(id);
});
