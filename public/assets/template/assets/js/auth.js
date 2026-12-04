function nextStep(step) {
    document.querySelectorAll('.step').forEach(el => el.classList.add('hidden'));
    document.getElementById(`step${step}`).classList.remove('hidden');
}

var isopen = `<svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="30" height="30" x="0" y="0" viewBox="0 0 128 128" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M64 104C22.127 104 1.367 67.496.504 65.943a4 4 0 0 1 0-3.887C1.367 60.504 22.127 24 64 24s62.633 36.504 63.496 38.057a4 4 0 0 1 0 3.887C126.633 67.496 105.873 104 64 104M8.707 63.994C13.465 71.205 32.146 96 64 96c31.955 0 50.553-24.775 55.293-31.994C114.535 56.795 95.854 32 64 32 32.045 32 13.447 56.775 8.707 63.994M64 88c-13.234 0-24-10.766-24-24s10.766-24 24-24 24 10.766 24 24-10.766 24-24 24m0-40c-8.822 0-16 7.178-16 16s7.178 16 16 16 16-7.178 16-16-7.178-16-16-16" fill="#000000" opacity="1" data-original="#000000"></path></g></svg>`;
var isclose = `<svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="25" height="25" x="0" y="0" viewBox="0 0 128 128" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="m79.891 65.078 7.27-7.27C87.69 59.787 88 61.856 88 64c0 13.234-10.766 24-24 24-2.144 0-4.213-.31-6.192-.839l7.27-7.27a15.93 15.93 0 0 0 14.813-14.813m47.605-3.021c-.492-.885-7.47-13.112-21.11-23.474l-5.821 5.821c9.946 7.313 16.248 15.842 18.729 19.602C114.553 71.225 95.955 96 64 96c-4.792 0-9.248-.613-13.441-1.591l-6.573 6.573C50.029 102.835 56.671 104 64 104c41.873 0 62.633-36.504 63.496-38.057a4 4 0 0 0 0-3.886m-16.668-39.229-88 88C22.047 111.609 21.023 112 20 112s-2.047-.391-2.828-1.172a3.997 3.997 0 0 1 0-5.656l11.196-11.196C10.268 83.049 1.071 66.964.504 65.943a4 4 0 0 1 0-3.887C1.367 60.504 22.127 24 64 24c10.827 0 20.205 2.47 28.222 6.122l12.95-12.95c1.563-1.563 4.094-1.563 5.656 0s1.563 4.094 0 5.656M34.333 88.011 44.46 77.884C41.663 73.96 40 69.175 40 64c0-13.234 10.766-24 24-24 5.175 0 9.96 1.663 13.884 4.459l8.189-8.189C79.603 33.679 72.251 32 64 32 32.045 32 13.447 56.775 8.707 63.994c3.01 4.562 11.662 16.11 25.626 24.017m15.934-15.935 21.809-21.809C69.697 48.862 66.958 48 64 48c-8.822 0-16 7.178-16 16 0 2.958.862 5.697 2.267 8.076" fill="#000000" opacity="1" data-original="#000000" class=""></path></g></svg>`

$('.toggle-password').on('click', function () {

    const targetId = $(this).data('target');
    const passwordInput = $('#' + targetId);
    const icon = $(this).find('i');

    if (passwordInput.attr('type') === 'password') {

        passwordInput.attr('type', 'text');

        $(this).html(isopen);

        $(this).attr('aria-label', 'Hide password');

    } else {

        passwordInput.attr('type', 'password');

        $(this).html(isclose);

        $(this).attr('aria-label', 'Show password');
    }
});

function prevStep(step) {
    document.querySelectorAll('.step').forEach(el => el.classList.add('hidden'));
    document.getElementById(`step${step}`).classList.remove('hidden');
}

$('#registerForm').on('submit', function (e) {
    e.preventDefault();
    const formData = new FormData(this);
    $.ajax({
        url: App.getSiteurl() + '/register',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function (response) {
            if (response.success) {
                window.location.href = response.url;
            } else {
                $('.is-invalid').removeClass('is-invalid');
                $('.invalid-feedback').text('');
                if (response.errors) {
                    $.each(response.errors, function (field, msg) {
                        $('#' + field).addClass('is-invalid');
                        $('#' + field + 'Error').text(msg.replaceAll('_', ' '));
                    })
                }
            }
        }
    });
})

$('#loginForm').on('submit', function (e) {
    e.preventDefault();
    const formData = new FormData(this);
    $('.is-invalid').removeClass('is-invalid');
    $('.invalid-feedback').empty();
    $('#loginBtn').prop('disabled', true).html(
        '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Login...'
    );

    $.ajax({
        url: App.getSiteurl() + '/user-login',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                window.location.href = response.url;
            } else {
                $('.is-invalid').removeClass('is-invalid');
                $('.invalid-feedback').text('');
                if (response.errors) {
                    $.each(response.errors, function (field, msg) {
                        $('#' + field).addClass('is-invalid');
                        $('#' + field + 'Error').text(msg.replaceAll('_', ' '));
                    })
                }
                $('#loginBtn').prop('disabled', false).html('Login');
            }
        }
    });
})

$('#forgotPasswordForm').on('submit', function (e) {
    e.preventDefault();
    const formData = new FormData(this);
    $('.is-invalid').removeClass('is-invalid');
    $('.invalid-feedback').empty();
    $('#forgotPasswordBtn').prop('disabled', true).html(
        '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Sending...'
    );

    $.ajax({
        url: App.getSiteurl() + 'emailverify',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                toastr.success(response.message);
                $('#forgotPasswordForm')[0].reset();
                $('#forgotPasswordBtn').prop('disabled', false).html('Send Reset Code');
                setTimeout(function () {
                    window.location.href = response.url;
                }, 2000);

            } else {
                $('.is-invalid').removeClass('is-invalid');
                $('.invalid-feedback').text('');
                if (response.errors) {
                    $.each(response.errors, function (field, msg) {
                        toastr.error(msg);
                        $('#' + field).addClass('is-invalid');
                        $('#' + field + 'Error').text(msg.replaceAll('_', ' '));
                    })
                }
                $('#forgotPasswordBtn').prop('disabled', false).html('Send Reset Code');
            }
        }
    });
})

$('#verifyOtpForm').on('submit', function (e) {
    e.preventDefault();
    const formData = new FormData(this);
    $('.is-invalid').removeClass('is-invalid');
    $('.invalid-feedback').empty();
    $('#verifyOtpBtn').prop('disabled', true).html(
        '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Verifying...'
    );

    $.ajax({
        url: App.getSiteurl() + 'verifyotp',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                toastr.success(response.message);
                $('#verifyOtpForm')[0].reset();
                $('#verifyOtpBtn').prop('disabled', false).html('Verify OTP');
                setTimeout(function () {
                    window.location.href = response.url;
                }, 2000);

            } else {
                $('.is-invalid').removeClass('is-invalid');
                $('.invalid-feedback').text('');
                if (response.errors) {
                    $.each(response.errors, function (field, msg) {
                        toastr.error(msg);
                        $('#' + field).addClass('is-invalid');
                        $('#' + field + 'Error').text(msg.replaceAll('_', ' '));
                    })
                }
                $('#verifyOtpBtn').prop('disabled', false).html('Verify OTP');
            }
        }
    });
})

$('#resendOtpBtn').on('click', function (e) {
    e.preventDefault();
    $('#resendOtpBtn').prop('disabled', true).html(
        '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Sending...'
    );
    $.post(App.getSiteurl() + 'resendotp', $(this).serialize(), function (res) {
        if (res.success) {
            toastr.success(res.message);
        } else {
            toastr.error(res.message);
        }
        $('#resendOtpBtn').prop('disabled', false).text('Resend OTP');
    });
})

$('#resetPwdForm').on('submit', function (e) {
    e.preventDefault();
    const formData = new FormData(this);
    $('.is-invalid').removeClass('is-invalid');
    $('.invalid-feedback').empty();
    $('#resetOtpBtn').prop('disabled', true).html(
        '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Resetting...'
    );

    $.ajax({
        url: App.getSiteurl() + 'reset-password',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                toastr.success(response.message);
                $('#resetPwdForm')[0].reset();
                $('#resetOtpBtn').prop('disabled', false).html('Reset Password');
                setTimeout(function () {
                    window.location.href = response.url;
                }, 2000);

            } else {
                $('.is-invalid').removeClass('is-invalid');
                $('.invalid-feedback').text('');
                if (response.errors) {
                    $.each(response.errors, function (field, msg) {
                        toastr.error(msg);
                        $('#' + field).addClass('is-invalid');
                        $('#' + field + 'Error').text(msg.replaceAll('_', ' '));
                    })
                }
                $('#resetOtpBtn').prop('disabled', false).html('Reset Password');
            }
        }
    });
})
