jQuery(function ($) {
  let timeout = null;
  let emailField = $("#billing_email");
  let placeOrderBtn = $("#place_order");

  if (!emailField.length) return;

  emailField.after('<div id="snapvalid-message"></div>');

  emailField.on("input", function () {
    clearTimeout(timeout);

    let email = $(this).val();
    let messageBox = $("#snapvalid-message");

    messageBox.removeClass().addClass("snapvalid-fade");
    messageBox.html("");
    placeOrderBtn.removeClass("snapvalid-disabled");
    placeOrderBtn.prop("disabled", false);

    if (email.length < 5) return;

    timeout = setTimeout(function () {
      messageBox
        .addClass("snapvalid-checking")
        .html('<div class="snapvalid-spinner"></div> Checking email...');

      placeOrderBtn.addClass("snapvalid-disabled");
      placeOrderBtn.prop("disabled", true);

      $.post(
        snapvalid_ajax.ajax_url,
        {
          action: "snapvalid_check_email",
          email: email,
          nonce: snapvalid_ajax.nonce,
        },
        function (response) {
          messageBox.removeClass();

          if (response.success && response.data.valid) {
            messageBox
              .addClass("snapvalid-valid snapvalid-fade")
              .html("✓ Email looks valid");

            placeOrderBtn.removeClass("snapvalid-disabled");
            placeOrderBtn.prop("disabled", false);
          } else {
            messageBox
              .addClass("snapvalid-invalid snapvalid-fade")
              .html("✗ Invalid email address");

            placeOrderBtn.addClass("snapvalid-disabled");
            placeOrderBtn.prop("disabled", true);
          }
        }
      );
    }, 600);
  });
});
