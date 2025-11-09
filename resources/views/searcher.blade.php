<!DOCTYPE html>
<html lang="en">
<head>
    @php
    use App\Models\Campaign;
    use App\Http\Controllers\AuthController;
    $campaignId = App::make('campaignId');
    $campaign = Campaign::findOrFail($campaignId);
    $authController = app(AuthController::class);
    $isOwner = $authController->isOwner($campaignId);
    $isMod = $authController->isMod($campaignId);
    @endphp
    <title>DnD5e Searcher</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    @include('navbar')
    @include('menu')
    <div class="container mt-5">
        <h1 class="text-center">DnD5e Searcher</h1>
        <div class="form-group">
            <input type="text" id="search" class="form-control" placeholder="Search..." autocomplete="off">
        </div>
        <div id="autocomplete-suggestions" class="autocomplete-suggestions"></div>
        <div class="form-group">
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="type" value="class" id="class">
                <label class="form-check-label" for="class">Class</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="type" value="monster" id="monster">
                <label class="form-check-label" for="monster">Monster</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="type" value="spells" id="spells" checked>
                <label class="form-check-label" for="spells">Spells</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="type" value="equipment" id="equipment" checked>
                <label class="form-check-label" for="items">Equipment</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="type" value="magic-items" id="magic-items" checked>
                <label class="form-check-label" for="magic-items">Magic Items</label>
            </div>
        </div>
        <div id="results-container" class="results-container"></div>
    </div>

</body>
@vite(['resources/css/searcherStyle.css'])
@vite(['resources/js/searchbarFunctions.js'])
</html>
