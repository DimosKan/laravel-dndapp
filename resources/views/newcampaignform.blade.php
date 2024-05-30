<form method="POST" action="{{ route('addCampaign') }}">
    @csrf
    <div class="form-group">
        <label for="campaign_name">Campaign Name:</label>
        <input type="text" class="form-control" id="campaign_name" name="CampaignName" required>
    </div>
    <button type="submit" class="btn btn-primary">Submit</button>
</form>