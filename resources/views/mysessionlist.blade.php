<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Campaigns</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
@include('menu')
    <div class="container">
        <div class="card">
            <div class="card-header">Your Campaigns</div>
            <div class="card-body">
                <table id="campaignsTable" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Select</th>
                            <th>Campaign Name</th>
                            <th>Owner</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Campaigns will be loaded dynamically here -->
                    </tbody>
                </table>
                <button type="button" class="btn btn-primary mb-3" onclick="window.location='/createnewcampaign'">Create New Campaign</button>
            </div>
        </div>

        <!-- Invitation Form -->
        <div class="card mt-4">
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

        <!-- Invitations Received Table -->
        <div class="card mt-4">
            <div class="card-header">Invitations Received</div>
            <div class="card-body">
                <table id="invitationsReceived" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Message</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Invitations received will be loaded dynamically here -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function() {
            // Function to fetch campaigns and populate campaigns table
            function fetchCampaigns() {
                $.ajax({
                    url: "{{ route('campaigns.show') }}",
                    method: 'GET',
                    success: function(response) {
                        $('#campaignsTable tbody').empty();

                        // Iterate through campaigns and append rows to table
                        $.each(response.campaigns, function(index, campaign) {
                            $('#campaignsTable tbody').append(`
                                <tr>
                                    <td><input type="radio" name="campaignId" value="${campaign.id}"></td>
                                    <td>${campaign.CampaignName}</td>
                                    <td>${campaign.CampaignOwner}</td>
                                    <td>
                                        <button class="btn btn-primary mb-3" onclick="joinCampaign(${campaign.id})">Join</button>
                                        ${campaign.isOwner ? '<button class="btn btn-danger mb-3" onclick="deleteCampaign(' + campaign.id + ')">Delete Campaign</button>' : '<button class="btn btn-danger mb-3" onclick="deleteUserCampaign(' + campaign.id + ')">Leave Campaign</button>'}
                                    </td>
                                </tr>
                            `);
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            }

            // Call fetchCampaigns initially
            fetchCampaigns();

            // AJAX for sending invitation
            $('#invitationForm').submit(function(e) {
                e.preventDefault();
                var email = $('#email').val();
                var campaignId = $('input[name="campaignId"]:checked').val();

                if (!campaignId) {
                    alert("You must select a campaign to invite someone to.");
                    return;
                }
                
                $.ajax({
                    url: '{{ route('invitations.send') }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        email: email,
                        campaignId: campaignId
                    },
                    success: function(response) {
                        alert("User invited.");
                    },
                    error: function(xhr, status, error) {
                        alert(xhr.responseJSON.error);
                    }
                });
            });

            // Function to fetch invitations received and populate table
            function fetchInvitationsReceived() {
                $.ajax({
                    url: '{{ route('invitations.check') }}',
                    method: 'GET',
                    success: function(response) {
                        $('#invitationsReceived tbody').empty();

                        $.each(response.invitations, function(index, invitation) {
                            var message = `User ${invitation.senderId} invited you to join ${invitation.campaignName} at ${invitation.createdAt}`;
                            var action = '<button class="btn btn-success" onclick="respondInvitation(' + invitation.id + ', \'join\')">Join</button> <button class="btn btn-danger" onclick="respondInvitation(' + invitation.id + ', \'delete\')">Delete</button>';
                            $('#invitationsReceived tbody').append(`
                                <tr>
                                    <td>${message}</td>
                                    <td>${action}</td>
                                </tr>
                            `);
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            }

            fetchInvitationsReceived();
            setInterval(fetchInvitationsReceived, 180000);
        });

        function joinCampaign(campaignId) {
            $.ajax({
                url: `/campaign/${campaignId}`,
                method: 'GET',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    alert(response.message);
                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });
        }

        function Campaign(campaignId) {
            $.ajax({
                url: `/campaigns/${campaignId}`,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    fetchCampaigns();
                    alert(response.message);
                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });
        }

        function deleteUserCampaign(campaignId) {
            $.ajax({
                url: `/user/campaigns/leave/${campaignId}`,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    fetchCampaigns();
                    alert(response.message);
                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });
        }

        function respondInvitation(invitationId, action) {
            $.ajax({
                url: `/invitations/respond/${invitationId}`,
                method: 'POST',
                data: { action: action, _token: '{{ csrf_token() }}' },
                success: function(response) {
                    fetchInvitationsReceived();
                    alert(response.message);
                },
                error: function(xhr, status, error) {
                    console.error(error);
                    fetchInvitationsReceived();
                }
            });
        }
    </script>
</body>
</html>
