import $ from 'jquery'
import {ajaxRequest, campaignId } from './lib.js'

ajaxRequest(`/image/${campaignId}/gridBg`, 'GET').then((response)=>{
    if (response.gridBg) {
        $('.grid').css({
            'background-image': `url('/storage/${response.gridBg}')`,
            'background-size': 'cover', 
            'background-position': 'center',
            'background-repeat': 'no-repeat' 
        });
        $('.grid').css('background-image', `url('${response.gridBg}')`);
    }
})

$('#clearBackgroundButton').dblclick(()=>{

    $('.grid').css({
        'background-image': `url('')`,
        'background-size': 'cover', 
        'background-position': 'center',
        'background-repeat': 'no-repeat'
    });
    ajaxRequest(`/image/${campaignId}/changeGridBackground`, 'POST',{storagelocation: null});

})

function fetchAndDisplayImages(campaignId) {
    ajaxRequest(`/images/${campaignId}`, 'GET').then(images => {
        const $gallery = $('#imageGallery');
        $gallery.empty();

        images.forEach((image, index) => {
            const isActive = index === 0 ? 'active' : '';
            const imageUrl = `/storage/${image.storagelocation}`;

            const $carouselItem = $('<div>', { class: `carousel-item ${isActive}` });
            const $imgElement = $(`
                <div class="card mb-3" data-image="${image.storagelocation}">
                    <img src="${imageUrl}" class="card-img-top pictureElement" alt="${image.alias}" data-url="${image.storagelocation}">
                    <div class="card-body text-center">
                        <p class="card-text">${image.alias}</p>
                    </div>
                </div>
            `);

            $carouselItem.append($imgElement);
            $gallery.append($carouselItem);
        });
    });
}


$('#imageGallery').on('dblclick', '.pictureElement', function() {
    let storagelocation = $(this).data('url');
    console.log(storagelocation);

    $('.grid').css({
        'background-image': `url('/storage/${storagelocation}')`,
        'background-size': 'cover', 
        'background-position': 'center',
        'background-repeat': 'no-repeat'
    });

    ajaxRequest(`/image/${campaignId}/changeGridBackground`, 'POST', { storagelocation }).then(() => {
        $('.card').removeClass('selected');
        $(this).closest('.card').addClass('selected');
    });
});


fetchAndDisplayImages(campaignId);