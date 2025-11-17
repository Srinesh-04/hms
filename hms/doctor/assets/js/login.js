"use strict";

var Login = (function () {
  // ✅ Default jQuery Validation Styling
  function setDefaultValidation() {
    $.validator.setDefaults({
      errorElement: "span",
      errorClass: "text-danger small d-block mt-1",
      highlight: function (element) {
        $(element).closest(".form-group").addClass("has-error");
      },
      unhighlight: function (element) {
        $(element).closest(".form-group").removeClass("has-error");
      },
      success: function (label) {
        label.remove();
      },
    });
  }

  // ✅ Login Form Validation
  function initLoginValidation() {
    const form = $(".form-login");
    const errorBox = $(".errorHandler", form);

    form.validate({
      rules: {
        username: {
          required: true,
          minlength: 2,
        },
        password: {
          required: true,
          minlength: 6,
        },
      },
      messages: {
        username: "Please enter your username (min 2 chars)",
        password: "Password must be at least 6 characters",
      },
      invalidHandler: function () {
        errorBox.slideDown().text("Please correct the highlighted errors.");
      },
      submitHandler: function (form) {
        errorBox.hide();
        form.submit();
      },
    });
  }

  // ✅ Forgot Password Validation
  function initForgotValidation() {
    const form = $(".form-forgot");
    const errorBox = $(".errorHandler", form);

    form.validate({
      rules: {
        email: {
          required: true,
          email: true,
        },
      },
      messages: {
        email: "Enter a valid email address.",
      },
      invalidHandler: function () {
        errorBox.slideDown().text("Please provide your registered email.");
      },
      submitHandler: function (form) {
        errorBox.hide();
        form.submit();
      },
    });
  }

  // ✅ Registration Form Validation
  function initRegisterValidation() {
    const form = $(".form-register");
    const errorBox = $(".errorHandler", form);

    form.validate({
      rules: {
        full_name: {
          required: true,
          minlength: 2,
        },
        address: {
          required: true,
          minlength: 2,
        },
        city: {
          required: true,
          minlength: 2,
        },
        gender: {
          required: true,
        },
        email: {
          required: true,
          email: true,
        },
        password: {
          required: true,
          minlength: 6,
        },
        password_again: {
          required: true,
          equalTo: "#password",
        },
        agree: {
          required: true,
        },
      },
      messages: {
        full_name: "Enter your full name",
        address: "Enter your address",
        city: "Enter your city",
        gender: "Select your gender",
        email: "Enter a valid email",
        password: "Enter a password (min 6 chars)",
        password_again: "Passwords must match",
        agree: "You must agree to continue",
      },
      invalidHandler: function () {
        errorBox.slideDown().text("Please check all required fields.");
      },
      submitHandler: function (form) {
        errorBox.hide();
        form.submit();
      },
    });
  }

  // ✅ Initialize All
  return {
    init: function () {
      setDefaultValidation();
      initLoginValidation();
      initForgotValidation();
      initRegisterValidation();
    },
  };
})();
