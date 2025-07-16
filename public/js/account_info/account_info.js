$(function () {
    // パスワード表示切り替え
    $('#togglePassword').click(function () {
        togglePasswordVisibility('#password', '#togglePasswordIcon');
    });

    $('#togglePasswordConfirmation').click(function () {
        togglePasswordVisibility('#password_confirmation', '#togglePasswordConfirmationIcon');
    });

    function togglePasswordVisibility(inputSelector, iconSelector) {
        const passwordInput = $(inputSelector);
        const icon = $(iconSelector);

        if (passwordInput.attr('type') === 'password') {
            passwordInput.attr('type', 'text');
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            passwordInput.attr('type', 'password');
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    }

    // 成功・エラーメッセージ表示
    if (message) {
        toastr.success(message);
    }

    // エラーメッセージ表示
    if (errors && errors.length > 0) {
        const uniqueErrors = [...new Set(errors)];
        uniqueErrors.reverse().forEach(function (error) {
            toastr.error(error);
        });
    }
});
