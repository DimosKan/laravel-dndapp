<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        @vite(['resources/js/characterSheetTableFunctions.js'])
        @vite(['resources/css/characterSheetTableStyle.css'])
        @php
        use App\Models\Campaign;
        use App\Http\Controllers\AuthController;
        $campaignId = App::make('campaignId');
        $campaign = Campaign::findOrFail($campaignId);
        $authController = app(AuthController::class);
        $isOwner = $authController->isOwner($campaignId);
        $isMod = $authController->isMod($campaignId);
        @endphp
        <title>{{ $campaign->CampaignName }}</title>
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
        <meta name="csrf-token" content="{{ csrf_token() }}">
    </head>

    <body>
        @include('navbar')
        @include('menu')

        <div class="container mt-4">
            <h1 class="text-center">Character Sheets</h1>
            <div class="d-flex justify-content-end mb-3">
                <button id = 'characterSheetPageButton' class="btn btn-primary createnewcharsheet">Create New
                    Character</button>
            </div>
            <div id="customModal" class="custom-modal-overlay">
                <div class="custom-modal">
                    <h5 class="text-center mb-3">Enter Character Title</h5>
                    <input type="text" id="characterTitleInput" class="form-control mb-3" placeholder="Enter title...">
                    <div class="text-center">
                        <button id="createCharacterBtn" class="btn btn-primary">Create</button>
                        <button id="cancelCharacterBtn" class="btn btn-secondary">Cancel</button>
                    </div>
                </div>
            </div>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="characterTableBody">
                </tbody>
            </table>
        </div>
    </body>

</html>
