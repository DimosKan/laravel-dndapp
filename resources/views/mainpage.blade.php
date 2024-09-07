<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
    use App\Models\Campaign;
    $campaignId = request()->route('campaignId');
    $campaign = Campaign::findOrFail($campaignId);
    @endphp
    <title>{{ $campaign->CampaignName }}</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=MedievalSharp">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
$(document).ready(async function() {
    const url = window.location.pathname;
    const campaignId = url.split('/').pop();

    function fetchOwnerStatus(campaignId) {
        return $.ajax({
            url: `/${campaignId}/isOwner`,
            type: 'GET'
        }).then(response => {
            console.log('response isOwner ' + response);
            window.isOwner = (response == 1);
        }).catch(xhr => {
            console.error('Error checking ownership:', xhr);
        });
    }

    function fetchModStatus(campaignId) {
        return $.ajax({
            url: `/${campaignId}/isMod`,
            type: 'GET'
        }).then(response => {
            console.log('response isMod ' + response);
            window.isMod = (response == 1);
        }).catch(xhr => {
            console.error('Error checking moderator status:', xhr);
        });
    }

    function hideElements() {
        $('#myTabContent').hide();
        $('#nameGenerator-tab').hide();
        $('#cityGenerator-tab').hide();
        $('#myTab').hide();
        $('#characterForm').hide();
        $("#birthdaytime").prop("readonly", true);
        $('#hpcolumn').hide();
        $('#deletecolumn').hide();
        $('#hpadjuster').hide();
    }

    await Promise.all([fetchOwnerStatus(campaignId), fetchModStatus(campaignId)]);

    if (window.isMod == 0 && window.isOwner == 0) { 
        hideElements();
    }
});
    </script>
    <style>
        .container-fluid {
            padding-right: 0;
            padding-left: 0;
        }
        .row {
            margin-right: 0;
            margin-left: 0;
        }
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        th, td {
            white-space: nowrap;
        }
        h1{
            color: #232323;
        }
        .tab-content {
            margin-top: 15px;
        }
    </style>
</head>
<body>
    @include('navbar')
    @include('menu')
    <div class="container-fluid">
        <div class="row">
            <!-- First Column: AI Name Generator and City Generator -->
            <div class="col-lg-3">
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
                <div id='diceroller-onlinelist-container'>
                    <div id='diceroller'>@include('diceroller')</div>
                    <div id='onlinelist'>@include('onlinelist')</div>
                </div>
            </div>

            <!-- Second Column: Time and Character Grid -->
            <div class="col-lg-6">
                @include('time')
                @include('chargrid')
            </div>

            <!-- Third Column: Initiative Table -->
            <div class="col-lg-3">
                @include('initiatetable')
            </div>
        </div>
    </div>
</body>
</html>
