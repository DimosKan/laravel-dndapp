<div class="mt-4">
    <h4>Uploaded Images</h4>
    <div id="imageGalleryCarousel" class="carousel slide">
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
<!-- Custom CSS for vertical layout, hiding non-active items, and styling -->
<style>
    .carousel-item {
        display: none;
        transition: transform 0.5s ease; /* Smooth transition */
        text-align: center;
    }

    .carousel-item.active {
        display: block; /* Only display the active item */
    }

    .card {
        margin: 10px auto;
        width: 50%;
        border: 2px solid transparent; /* Default border */
        transition: border-color 0.3s ease;
    }

    .card-img-top {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    /* Highlight selected image */
    .card.selected {
        border-color: #007bff;
        box-shadow: 0 0 10px rgba(0, 123, 255, 0.5);
    }
</style>

<script>
    function fetchAndDisplayImages(campaignId) {
        fetch(`/images/${campaignId}`)
            .then(response => response.json())
            .then(images => {
                console.log(images);
                const gallery = document.getElementById('imageGallery');
                gallery.innerHTML = ''; 

                // Loop over images and add each one as a separate carousel item
                images.forEach((image, index) => {
                    const isActive = index === 0 ? 'active' : '';
                    const imageUrl = `/storage/${image.storagelocation}`;

                    const carouselItem = document.createElement('div');
                    carouselItem.className = `carousel-item ${isActive}`;

                    // Create the card for each image
                    const imgElement = document.createElement('div');
                    imgElement.className = 'card mb-3';
                    imgElement.setAttribute('data-image', image.storagelocation); // Store image ID

                    imgElement.innerHTML = `
                        <img src="${imageUrl}" class="card-img-top" alt="${image.alias}" onclick="selectImage(this, '${image.storagelocation}', '${image.alias}')">
                        <div class="card-body text-center">
                            <p class="card-text">${image.alias}</p>
                        </div>
                    `;

                    carouselItem.appendChild(imgElement);
                    gallery.appendChild(carouselItem);
                });
            })
            .catch(error => {
                console.error('Error fetching images:', error);
            });
    }

    function selectImage(element, storagelocation, alias) {
        console.log(`Selected Image: ${alias} (Path: ${storagelocation})`);

        // Remove 'selected' class from all cards
        const allCards = document.querySelectorAll('.card');
        allCards.forEach(card => {
            card.classList.remove('selected');
        });

        // Add 'selected' class to clicked card
        element.parentElement.classList.add('selected');
    }

    fetchAndDisplayImages(campaignId);
</script>