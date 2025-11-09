<!DOCTYPE html>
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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    @vite(['resources/js/eventTableFunctions.js']);
    @vite(['resources/css/eventTableStyle.css']);
</head>
<body>
@include('navbar')
@include('menu')
<div class="container mt-5">
    <h2>Campaign Events</h2>
    <table class="table table-bordered" id= "eventTable">
        <thead>
        <tr>
            <th>Event Description</th>
            <th>Hidden</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody id="eventTableBody">
        </tbody>
    </table>

    <div class="mt-4">
        <input type="text" id="eventDescription" class="form-control mb-2" placeholder="Enter Event Description">
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="isHidden">
            <label class="form-check-label" for="isHidden">Hidden</label>
        </div>
        <button class="btn btn-primary mt-2" id="addEventBtn">Add Event</button>
    </div>
</div>

</body>
</html>
