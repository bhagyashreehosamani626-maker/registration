
$(document).ready(function () {

    // Show form with a small animation
    $(".container").hide().fadeIn(700);

    // Validate the registration form
    $("#registrationForm").on("submit", function (event) {

        let password = $("#password").val();
        let confirmPassword = $("#confirm_password").val();

        if (!/(?=.*[A-Za-z])(?=.*[0-9]).{6,}/.test(password)) {
            event.preventDefault();
            alert("Password must contain at least 6 characters, including letters and numbers!");
            $("#password").focus();
            return;
        }

        if (password !== confirmPassword) {
            event.preventDefault();
            alert("Password and Confirm Password do not match!");
            $("#confirm_password").focus();
            return;
        }

        let mobile = $("#mobile").val();

        if (!/^[0-9]{10}$/.test(mobile)) {
            event.preventDefault();
            alert("Please enter a valid 10-digit mobile number!");
            $("#mobile").focus();
            return;
        }

        alert("Registration form submitted successfully!");
    });

    // Reset form
    $(".reset-btn").on("click", function () {
        $("#registrationForm")[0].reset();
        $(".password-toggle").removeClass("is-visible");
        $(".password-toggle").attr("aria-label", function () {
            return $(this).data("target") === "#password"
                ? "Show password"
                : "Show confirm password";
        });
        $(".password-toggle").attr("title", function () {
            return $(this).data("target") === "#password"
                ? "Show password"
                : "Show confirm password";
        });
        $(".password-field input").attr("type", "password");
    });

    // Toggle password visibility independently
    $(".password-toggle").on("click", function () {
        let $button = $(this);
        let $input = $($button.data("target"));
        let fieldName = $input.attr("id") === "password"
            ? "password"
            : "confirm password";

        if ($input.attr("type") === "password") {
            $input.attr("type", "text");
            $button.addClass("is-visible");
            $button.attr("aria-label", "Hide " + fieldName);
            $button.attr("title", "Hide " + fieldName);
        } else {
            $input.attr("type", "password");
            $button.removeClass("is-visible");
            $button.attr("aria-label", "Show " + fieldName);
            $button.attr("title", "Show " + fieldName);
        }
    });

});
