
<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Image Uploader</title>
</head>
<body>
@include('navbar');
@include('menu')
<div class="container">
    <div class="row mt-3">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="title" style="float:left;">
                        <h2 class="text-left">Add New Record</h2>
                    </div>
                </div>
                <div class="card-body">
                    <div id="message"></div> <!-- For showing success or error message -->
                    
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form id="imageUploadForm">
                        @csrf
                        <!-- Hidden field to store campaignId -->
                        <input type="hidden" name="campaignId" id="campaignId">

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="mb-1">Image</label>
                                    <input type="file" name="image" class="form-control" id="image">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary" id="submitBtn">Submit</button>
                        </div>
                    </form>
                    
                </div>
            </div>
            <div class="mt-4">
                    <h4>Uploaded Images</h4>
                    <div id="imageGallery" class="row"></div>
                </div>
        </div>
    </div>
</div>

<script>
    const url = window.location.pathname;
    const campaignId = url.split('/').slice(-2, -1)[0];
    document.getElementById('campaignId').value = campaignId;

    document.getElementById('imageUploadForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const form = document.getElementById('imageUploadForm');
        const formData = new FormData(form);
        const image = document.getElementById('image').files[0];
        const concatImageName = image.name.split('.').pop();
        if (image) {
            formData.append('image', concatImageName);
            formData.append('originalFilename', image.name);
        }

        formData.append('campaignId', campaignId);
        fetch(`/image/${campaignId}/uploadImage`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value 
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('message').innerHTML = `<div class="alert alert-success">${data.message}</div>`;
            } else {
                document.getElementById('message').innerHTML = `<div class="alert alert-danger">${data.message || 'An error occurred.'}</div>`;
            }
        })
        .catch(error => {
            document.getElementById('message').innerHTML = `<div class="alert alert-danger">An error occurred: ${error}</div>`;
        });
    });

    function fetchAndDisplayImages(campaignId) {
    fetch(`/images/${campaignId}`)
        .then(response => response.json())
        .then(images => {
            console.log(images);
            const gallery = document.getElementById('imageGallery');
            gallery.innerHTML = ''; 

            images.forEach(image => {
                const imgElement = document.createElement('div');
                imgElement.className = 'col-md-3';
                
                // Dynamically build the image URL using JS, assuming image.storagelocation contains the correct path
                const imageUrl = `/storage/${image.storagelocation}`;

                imgElement.innerHTML = `
                    <div class="card mb-3">
                        <img src="${imageUrl}" class="card-img-top" alt="${image.alias}">
                        <div class="card-body text-center">
                            <p class="card-text">${image.alias}</p>
                        </div>
                    </div>
                `;
                gallery.appendChild(imgElement);
            });
        })
        .catch(error => {
            console.error('Error fetching images:', error);
        });
}

fetchAndDisplayImages(campaignId);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
