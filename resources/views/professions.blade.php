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
</head>
@include('navbar');
@include('menu')
@include('profcontent')