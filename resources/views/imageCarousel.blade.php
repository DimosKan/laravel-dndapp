@vite(['resources/js/imageCarouselFunctions.js']);
@vite(['resources/css/imageCarouselStyle.css']);
<div class="mt-5 imageGalleryCarouselFrame">
    <div class = "row justify-content-between m-auto p-2">
        <div>
            <h4>Uploaded Images</h4>
        </div>
            <div>
        <button id = "clearBackgroundButton" class = "btn btn-warning ms-auto">Clear background</button>
   </div>
    </div>
    <div id="imageGalleryCarousel" class="carousel slide" data-ride="carousel" data-interval="0">
        <div class="carousel-inner" id="imageGallery"></div>
        <!-- Carousel controls -->
        <a class="carousel-control-prev" href="#imageGalleryCarousel" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#imageGalleryCarousel" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
        </a>
    </div>
</div>