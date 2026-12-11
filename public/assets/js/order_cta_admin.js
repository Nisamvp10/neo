$(function () {
    const fileInput = $('#ctaImageInput');
    const previewWrap = $('#ctaPreviewWrap');
    const previewImg = $('#ctaPreviewImg');
    const imgModal = $('#imageModal');
    const gallery = $('#imageGallery');

    function updateCsrfField(csrf) {
        if (!csrf || !csrf.token || !csrf.hash) return;
        $('input[name="' + csrf.token + '"]').val(csrf.hash);
    }

    $('#ctaUploadBtn').on('click', function () {
        fileInput.click();
    });

    $('#ctaGalleryBtn').on('click', function () {
        imgModal.removeClass('hidden').addClass('flex');
        gallery.html('<p class="text-gray-500 col-span-full text-center">Loading images...</p>');
        $.getJSON(App.getSiteurl() + 'admin/slider/getUploadedImages', { folder: 'order_cta' }, function (images) {
            if (!images || images.length === 0) {
                gallery.html('<p class="text-gray-500 col-span-full text-center">No uploaded images yet. Click "Upload Image" instead.</p>');
                return;
            }
            gallery.empty();
            images.forEach(function (src) {
                const wrap = $('<div class="cursor-pointer border rounded p-1 hover:ring-2 hover:ring-blue-500 transition">');
                const img = $('<img>').attr('src', src).addClass('w-full h-24 object-cover rounded');
                wrap.append(img);
                wrap.on('click', function () {
                    $('#cta_selected_image').val(src);
                    $('#cta_clear_image').val('0');
                    fileInput.val('');
                    previewImg.attr('src', src);
                    previewWrap.removeClass('hidden');
                    $('#ctaClearImgBtn').removeClass('hidden');
                    imgModal.addClass('hidden').removeClass('flex');
                });
                gallery.append(wrap);
            });
        });
    });

    fileInput.on('change', function () {
        const file = this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function (e) {
            previewImg.attr('src', e.target.result);
            previewWrap.removeClass('hidden');
            $('#ctaClearImgBtn').removeClass('hidden');
            $('#cta_selected_image').val('');
            $('#cta_clear_image').val('0');
        };
        reader.readAsDataURL(file);
    });

    $('#ctaClearImgBtn').on('click', function () {
        fileInput.val('');
        $('#cta_selected_image').val('');
        $('#cta_clear_image').val('1');
        previewImg.attr('src', '');
        previewWrap.addClass('hidden');
        $(this).addClass('hidden');
    });

    $('#orderCtaForm').on('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').empty();
        $('#ctaSaveBtn').prop('disabled', true).text('Saving...');

        $.ajax({
            url: App.getSiteurl() + 'admin/order-cta/save',
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function (res) {
                if (res.csrf) updateCsrfField(res.csrf);
                if (res.success) {
                    toastr.success(res.message);
                    if (res.image_url) {
                        previewImg.attr('src', res.image_url);
                        previewWrap.removeClass('hidden');
                    }
                    if (res.image !== undefined) {
                        $('#cta_selected_image').val(res.image);
                        $('#cta_clear_image').val('0');
                    }
                } else if (res.errors) {
                    $.each(res.errors, function (field, msg) {
                        $('#cta_' + field).addClass('is-invalid');
                        $('#' + field + '_error').text(msg).show();
                    });
                } else {
                    toastr.error(res.message || 'Unable to save.');
                }
            },
            error: function () {
                toastr.error('Network error while saving.');
            },
            complete: function () {
                $('#ctaSaveBtn').prop('disabled', false).html('<i class="bi bi-save me-1"></i> Save Changes');
            }
        });
    });
});
