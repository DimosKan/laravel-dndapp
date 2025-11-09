<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Campaigns</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    @vite(['resources/css/campaignsTableStyle.css'])
    @vite(['resources/js/invitationFunctions.js'])
    @vite(['resources/js/campaignTableFunctions.js'])
</head>
<body>
    <div class="container mt-5">
        <div id="messageContainer"></div>
        <div class="card mb-4">
            <div class="card-header">My Campaigns</div>
            <div class="card-body">
                <table id="campaignsTable" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Campaign Name</th>
                            <th>Owner</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
                <button type="button" class="btn btn-primary" onclick="window.location='/createnewcampaign'">Create New Campaign</button>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">Send Invitation</div>
                    <div class="card-body">
                        <form id="invitationForm">
                            @csrf
                            <div class="form-group">
                                <label for="email">Email of User to Invite:</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Invite</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">Invitations Received</div>
                    <div class="card-body">
                        <div id="messageContainerInvitations"></div>
                        <table id="invitationsReceived" class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Message</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                        <div id="marginer"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
