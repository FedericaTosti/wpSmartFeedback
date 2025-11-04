(function ($) {
  "use strict";

  $(document).ready(function () {
    $(document).on("submit", "#wpsmartfeedback-form", function (e) {
      e.preventDefault();

      var $form = $(this);
      var data = {
        action: "wpsmartfeedback_submit",
        nonce: wpSmartFeedback.nonce,
        first_name: $.trim($form.find('[name="first_name"]').val()),
        last_name: $.trim($form.find('[name="last_name"]').val()),
        email: $.trim($form.find('[name="email"]').val()),
        subject: $.trim($form.find('[name="subject"]').val()),
        message: $.trim($form.find('[name="message"]').val()),
      };

      if (
        !data.first_name ||
        !data.last_name ||
        !data.email ||
        !data.subject ||
        !data.message
      ) {
        alert("Please fill all fields.");
        return;
      }

      $.post(wpSmartFeedback.ajax_url, data)
        .done(function (resp) {
          if (resp && resp.success) {
            $form.hide();
            $("#wpsmartfeedback-response").show();
          } else {
            var msg =
              resp && resp.data && resp.data.message
                ? resp.data.message
                : "Error";
            alert(msg);
          }
        })
        .fail(function () {
          alert("Server error");
        });
    });
  });
})(jQuery);
