import $ from 'jquery';
import {ajaxRequest, fetchOwnerStatus, fetchModStatus } from './lib.js';

const url = window.location.pathname;
const campaignId = url.split('/').slice(-2, -1)[0];


$(document).on('click', '.deleteImgButton', function() {
    let imageUrl = $(this).data('id');
    deleteImage(imageUrl);
});

$('.pictureName').on('dblclick', function() {
    editAlias(this, '${imageUrl}');
});

$('#submitBtn').click(async function (e) {
    e.preventDefault();

    const formData = new FormData();
    const imageInput = $('#image')[0];
    const image = imageInput.files[0];

    if (!image) {
        $('#message').html('<div class="alert alert-warning">Please select an image to upload.</div>');
        return;
    }

    formData.append('image', image); 
    formData.append('originalFilename', image.name);


    try {
        let result = await $.ajax({
            url: `/image/${campaignId}/uploadImage`,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            enctype: 'multipart/form-data',
        });

        if (result.success) {
            $('#message').html(`<div class="alert alert-success">${result.message}</div>`);
            fetchAndDisplayImages(campaignId);
        } else {
            $('#message').html(`<div class="alert alert-danger">${result.message || 'An error occurred.'}</div>`);
        }
    } catch (error) {
        console.error('Upload error:', error.responseText);
        $('#message').html('<div class="alert alert-danger">An unexpected error occurred.</div>');
    }
});

async function deleteImage(imageUrl) {
    imageUrl = imageUrl.split("/").pop();
    await ajaxRequest(`/image/${campaignId}/deleteImage`, 'POST', { imageUrl: imageUrl }).then(fetchAndDisplayImages(campaignId));
    
}

async function fetchAndDisplayImages(campaignId) {
    const gallery = $('#imageGallery');
    gallery.empty();
    let images = await ajaxRequest(`/images/${campaignId}`, 'GET');
    images.forEach(image => {
        const imgElement = $('<div>');
        imgElement.className = 'col-md-3';
        
        const imageUrl = `/storage/${image.storagelocation}`;

        const $imgElement = $('<div>').addClass('col-md-3').html(`
            <div class="card mb-3">
                <img src="${imageUrl}" class="card-img-top" alt="${image.alias}">
                <div class="card-body text-center">
                    <p class="card-text pictureName">${image.alias}</p>
                    <button data-id="${imageUrl}" class="btn btn-warning ms-auto deleteImgButton">Delete</button>
                </div>
            </div>
        `);
        
        $('#imageGallery').append($imgElement);
    });



}


$(document).on('dblclick', '.pictureName', function () {
    const $element = $(this);
    const originalAlias = $element.text().trim();
    const imageUrl = $element.closest('.card').find('.deleteImgButton').data('id');

    const $input = $('<input>')
        .attr('type', 'text')
        .addClass('editAliasInput')
        .val(originalAlias)
        .data('original-value', originalAlias);

    $element.html('').append($input);
    $input.focus();

    $input.on('blur', function () {
        updateAlias($(this), imageUrl);
    });

    $input.on('keydown', function (event) {
        if (event.key === 'Enter') {
            updateAlias($(this), imageUrl);
        }
    });
});

async function updateAlias($input, imageUrl) {
    const newAlias = $input.val().trim();
    const originalAlias = $input.data('original-value');

    if (!newAlias) {
        $input.parent().text(originalAlias);
        return;
    }

    if (newAlias !== originalAlias) {
        let response = await ajaxRequest(`/image/${campaignId}/renameImage`, 'POST', {
            imageUrl: imageUrl,
            newName: newAlias
        });

        if (response.success) {
            $input.parent().text(newAlias);
        } else {
            $input.parent().text(originalAlias);
        }
    } else {
        $input.parent().text(originalAlias);
    }
}


fetchAndDisplayImages(campaignId);