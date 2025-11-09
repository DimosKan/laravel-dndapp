
<!doctype html>
<html lang="en">
<head>
    @php
    use App\Models\Campaign;
    use App\Http\Controllers\AuthController;
    use App\Http\Controllers\CampaignController;
    $campaignId = request()->route('campaignId');
    $authController = app(AuthController::class);
    $campaignController = app(CampaignController::class);
    $isOwner = $authController->isOwner($campaignId);
    $isMod = $authController->isMod($campaignId);
    $campaignName = $campaignController->getCampaignTitle($campaignId);
    @endphp
    <title>{{ $campaignName }}</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <title>Image Uploader</title>
    @vite(['resources/js/imageUploadFormFunctions.js'])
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
                    <div id="message"></div>

                    <form id="imageUploadForm">
                        @csrf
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
</body>
</html>
