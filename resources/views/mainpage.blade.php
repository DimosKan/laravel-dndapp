<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Battle helper</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=MedievalSharp">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        $(document).ready(function() {
            const url = window.location.pathname;
            const campaignId = url.split('/').pop();
            
            function fetchOwnerStatus(campaignId) {
                $.ajax({
                    url: `/${campaignId}/isOwner`,
                    type: 'GET',
                    success: function(response) {
                        window.isOwner = (response == 1);
                    },
                    error: function(xhr) {
                        console.error('Error checking ownership:', xhr);
                    }
                });
            }
            
            function fetchModStatus(campaignId) {
                $.ajax({
                    url: `/${campaignId}/isMod`,
                    type: 'GET',
                    success: function(response) {
                        window.isMod = (response == 1);
                    },
                    error: function(xhr) {
                        console.error('Error checking moderator status:', xhr);
                    }
                });
            }

            function hideElements(){

                if (window.isMod == 0 && window.isOwner == 0){ 
                $('#myTabContent').hide();
                $('#nameGenerator-tab').hide();
                $('#cityGenerator-tab').hide();
                $('#myTab').hide();
                $('#characterForm').hide();
                $("#birthdaytime").prop("readonly", true);
                $('#hpcolumn').hide();
                $('#deletecolumn').hide();
                }
            }
            
            fetchOwnerStatus(campaignId);
            fetchModStatus(campaignId);
            hideElements()
        });
    </script>
</head>
<body>
    @include('navbar')
    @include('menu')
    <!--@include ('searcher' )-->
    <div class="container-fluid">
        <div class="row">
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
                            <div class="col-lg-11">
                                @include('ainamegenerator')
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="cityGenerator" role="tabpanel" aria-labelledby="cityGenerator-tab">
                        <div class="row">
                            <div class="col-lg-11">
                                @include('aicitygenerator')
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-11" id="diceroller-container">
                    @include('diceroller')
                    @include('onlinelist')
                </div>
            </div>
            <div>
                @include('time')
                @include('chargrid')
            </div>
            <div class="col-lg-3">
                @include('initiatetable')
                
            </div>
        </div>
    </div>
</body>
</html>
