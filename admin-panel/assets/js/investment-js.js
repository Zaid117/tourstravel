$("#viewModal").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget);
    var id = button.data("id");
    var viewImage = button.data("image");
    var InvestmentHeading = button.data("heading");
    var InvestmentIcons = button.data("icon");
    var InvestmentContent = button.data("content");
    var modal = $(this);
    modal
        .find(".modal-body .change-image-on-edit")
        .attr("src", "assets/images/storage/investment/" + viewImage);
    modal.find(".modal-body #viewInvestmentName").val(InvestmentHeading);
    modal.find(".modal-body #viewInvestmentIcons").val(InvestmentIcons);
    modal.find(".modal-body #viewInvestmentContent").val(InvestmentContent);
    modal.find(".modal-body input[name=userID]").val(id);
    modal.find(".modal-body input").prop("disabled", true);
    modal.find(".modal-body textarea").prop("disabled", true);
    modal.find(".modal-body select").prop("disabled", true);
});
$("#editModal").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget);
    var Id = button.data("id");
    var Image = button.data("image");
    var InvestmentHeading = button.data("heading");
    var InvestmentIcons = button.data("icon");
    var InvestmentContent = button.data("content");
    var modal = $(this);
    modal
        .find(".modal-body .edit-image")
        .attr("src", "assets/images/storage/investment/" + Image);
    modal.find(".modal-body #editInvestmentName").val(InvestmentHeading);
    modal.find(".modal-body #editInvestmentIcons").val(InvestmentIcons);
    modal.find(".modal-body #editInvestmentContent").val(InvestmentContent);
    modal.find(".modal-body input[name=IDuser]").val(Id);
});
// Delete modal Js
$("#deleteInvestment").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget);
    var id = button.data("id");
    var title = button.data("name");
    var modal = $(this);
    modal.find(".modal-body #title").text(title);
    modal.find(".modal-body input[name=investmentDeleteId]").val(id);
});


$("#editModalText").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget);
    var id = button.data("id");
    var InvestmentContent = button.data("content");
    $(this).find(".modal-body #editInvestmentContent").val(InvestmentContent);
    $(this).find(".modal-body #textIDuser").val(id);
});


$("#deleteText").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget);
    var id = button.data("id");
    // var InvestmentContent = button.data("content");
    var modal = $(this);
    // modal.find(".modal-body #title").text(InvestmentContent);
    modal.find(".modal-body input[name=textDeleteId]").val(id);
});