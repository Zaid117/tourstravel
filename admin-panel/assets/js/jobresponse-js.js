$(document).ready(function () {
  function formatDateTime(dateString) {
    if (!dateString) return "";

    // Parse the date string
    var date = new Date(dateString);

    // Month names
    var months = [
      "Jan",
      "Feb",
      "Mar",
      "Apr",
      "May",
      "Jun",
      "Jul",
      "Aug",
      "Sep",
      "Oct",
      "Nov",
      "Dec",
    ];

    // Extract components
    var day = date.getDate();
    var month = months[date.getMonth()];
    var year = date.getFullYear();
    var hours = String(date.getHours()).padStart(2, "0");
    var minutes = String(date.getMinutes()).padStart(2, "0");
    var seconds = String(date.getSeconds()).padStart(2, "0");

    // Format the date
    return `${day}-${month}-${year} (${hours}:${minutes}:${seconds})`;
  }
  // Function to open the View modal with candidate data
  $("#viewModal").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget);
    var id = button.data("id");
    var companyName = button.data("company-name");
    var jobTitle = button.data("job-title");
    var candidateName = button.data("candidate-name");
    var candidateEmail = button.data("candidate-email");
    var candidatePhone = button.data("candidate-phone");
    var applicationStatus = button.data("application-status");
    var appliedOn = button.data("applied-on");
    var formattedDateview = formatDateTime(appliedOn);
    var modal = $(this);
    modal.find("#jobResponseUserID").val(id);
    modal.find("#companynameview").val(companyName);
    modal.find("#jobnameview").val(jobTitle);
    modal.find("#candidateNameview").val(candidateName);
    modal.find("#candidateEmailview").val(candidateEmail);
    modal.find("#candidatephoneview").val(candidatePhone);
    modal.find("#applicationstatusview").val(applicationStatus);
    modal.find("#appliedonview").val(formattedDateview);
    modal
      .find(".modal-body input, .modal-body textarea, .modal-body select")
      .prop("disabled", true);
  });

  // Function to open the Edit modal with candidate data
  $("#editModal").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget);
    var id = button.data("id");
    var companyName = button.data("company-name");
    var jobTitle = button.data("job-title");
    var candidateName = button.data("candidate-name");
    var candidateEmail = button.data("candidate-email");
    var candidatePhone = button.data("candidate-phone");
    var applicationStatus = button.data("application-status");
    var appliedOn = button.data("applied-on");
    var formattedDateedit = formatDateTime(appliedOn);
    var modal = $(this);
    modal.find("#companynameedit").val(companyName);
    modal.find("#jobnameedit").val(jobTitle);
    modal.find("#candidateNameedit").val(candidateName);
    modal.find("#candidateEmailedit").val(candidateEmail);
    modal.find("#candidatephoneedit").val(candidatePhone);
    modal.find("#applicationstatusedit").val(applicationStatus);
    modal.find("#appliedonedit").val(formattedDateedit);
    modal.find(".modal-body input[name=jobResponseUserIDedit]").val(id);
  });

  // Function to open the Delete modal with confirmation message
  $("#deleteResponseModal").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget);
    var id = button.data("id");
    var title = button.data("name");
    var modal = $(this);
    modal.find(".modal-body #title").text(title);
    modal.find(".modal-body input[name=jobresponseDeleteId]").val(id);
  });
});
