<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=MedievalSharp">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
@include('navbar')
@include('menu')
    <div class="container-fluid">
        
        <div class="row">
            <div class="col-lg-3">
                @if($isOwner || $isMod)
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="nameGenerator-tab" data-toggle="tab" href="#nameGenerator" role="tab" aria-controls="nameGenerator" aria-selected="true">AI Name Generator</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="cityGenerator-tab" data-toggle="tab" href="#cityGenerator" role="tab" aria-controls="cityGenerator" aria-selected="false">AI City Generator</a>
                    </li>
                </ul>
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="nameGenerator" role="tabpanel" aria-labelledby="nameGenerator-tab">
                        <div class="row">
                            <div class="col-lg-12">
                                @include('ainamegenerator')
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="cityGenerator" role="tabpanel" aria-labelledby="cityGenerator-tab">
                        <div class="row">
                            <div class="col-lg-12">
                                @include('aicitygenerator')
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                <div id='diceroller-onlinelist-container'>
                    <div id='diceroller'>@include('diceroller')</div>
                    <div id='onlinelist'>@include('onlinelist')</div>
                </div>
            </div>

            <div class="col-lg-5">
                @include('time')
                @include('chargrid')
                @if($isOwner || $isMod)
                    <div id = "eventPicker">
                    @include ('eventPicker')
                    </div>
                    <div id = "imagepicker">
                    @include ('imageCarousel')
                    </div>
                @endif
            </div>
            <div class="col-lg-4">
                @include('initiatetable')
            </div>
        </div>
    </div>
</body>
</html>
