<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Campaigns</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            font-family: "MedievalSharp", sans-serif;
            background-image: url("/background.jpg");
            background-repeat: no-repeat;
            background-attachment: fixed;
        }
        .selected-row {
            background-color: #d1e7dd !important;
        }
        #marginer {
            margin-bottom: 73px;
        }
    </style>
</head>
<body>
    @include('navbar');
    <div class="container mt-5">
        <div id="messageContainer"></div> <!-- Message container for displaying Bootstrap messages -->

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
                        <!-- Campaigns will be loaded dynamically here -->
                    </tbody>
                </table>
                <button type="button" class="btn btn-primary" onclick="window.location='/createnewcampaign'">Create New Campaign</button>
            </div>
        </div>

        <div class="row">
            <!-- Invitation Form -->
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

            <!-- Invitations Received Table -->
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">Invitations Received</div>
                    <div class="card-body">
                        <div id="messageContainerInvitations"></div> <!-- Message container for invitations -->
                        <table id="invitationsReceived" class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Message</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Invitations will be loaded dynamically here -->
                            </tbody>
                        </table>
                        <div id="marginer"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    <script>
            let selectedCampaignId = null;

            function displayMessage(type, message, containerId) {
                const messageHtml = `
                    <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                        ${message}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                `;
                $(`#${containerId}`).html(messageHtml);
            }

            function fetchCampaigns() {
                $.ajax({
                    url: "/campaigns/show",
                    method: 'GET',
                    success: function(response) {
                        $('#campaignsTable tbody').empty();
                        $.each(response.campaign, function(index, campaign) {
                            $('#campaignsTable tbody').append(`
                                <tr data-campaign-id="${campaign.id}">
                                    <td>${campaign.CampaignName}</td>
                                    <td>${campaign.CampaignOwner}</td>
                                    <td>
                                        <a class="btn btn-primary mb-3" href="/campaign/${campaign.id}">Join</a>
                                        ${campaign.isOwner ? '<button class="btn btn-danger mb-3" onclick="deleteCampaign(' + campaign.id + ')">Delete Campaign</button>' : '<button class="btn btn-danger mb-3" ondblclick="deleteUserCampaign(' + campaign.id + ')">Leave Campaign</button>'}
                                    </td>
                                </tr>
                            `);
                        });

                        $('#campaignsTable tbody tr').dblclick(function() {
                            const campaignId = $(this).data('campaign-id');
                            if (selectedCampaignId === campaignId) {
                                $(this).removeClass('selected-row');
                                selectedCampaignId = null;
                            } else {
                                $('#campaignsTable tbody tr').removeClass('selected-row');
                                $(this).addClass('selected-row');
                                selectedCampaignId = campaignId;
                            }
                        });
                    },
                    error: function(xhr, status, error) {
                        displayMessage('danger', 'Failed to fetch campaigns.', 'messageContainer');
                        console.error(error);
                    }
                });
            }

            fetchCampaigns();

            $('#invitationForm').submit(function(e) {
                e.preventDefault();
                const email = $('#email').val();
                const campaignId = selectedCampaignId;

                if (!campaignId) {
                    displayMessage('warning', 'You must select a campaign to invite someone to.', 'messageContainer');
                    return;
                }

                $.ajax({
                    url: '/invitations/send',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        email: email,
                        campaignId: campaignId
                    },
                    success: function(response) {
                        displayMessage('success', 'User invited successfully.', 'messageContainer');
                    },
                    error: function(xhr, status, error) {
                        displayMessage('danger', xhr.responseJSON.error, 'messageContainer');
                    }
                });
            });

            function fetchInvitationsReceived() {
                $.ajax({
                    url: '/invitations/check',
                    method: 'GET',
                    success: function(response) {
                        $('#invitationsReceived tbody').empty();
                        $.each(response.invitations, function(index, invitation) {
                           const dateInvited = invitation.created_at
                           const date = dateInvited.split('T')[0];
                           const time = dateInvited.split('T')[1].split('.')[0];
                            console.log(invitation)
                            const message = `User ${invitation.campaign.CampaignOwner} invited you to join ${invitation.campaign.CampaignName} at ${date} and ${time}`;
                            const action = '<button class="btn btn-success" onclick="respondInvitation(' + invitation.id + ', \'join\')">Join</button> <button class="btn btn-danger" onclick="respondInvitation(' + invitation.id + ', \'delete\')">Delete</button>';
                            $('#invitationsReceived tbody').append(`
                                <tr>
                                    <td>${message}</td>
                                    <td>${action}</td>
                                </tr>
                            `);
                        });
                    },
                    error: function(xhr, status, error) {
                        displayMessage('danger', 'Failed to fetch invitations.', 'messageContainerInvitations');
                        console.error(error);
                    }
                });
            }

            fetchInvitationsReceived();
            setInterval(fetchInvitationsReceived, 5000);

        function deleteCampaign(campaignId) {
            $.ajax({
                url: `/campaign/${campaignId}`,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    $('#invitationsReceived tbody').empty();
                    fetchCampaigns();
                    displayMessage('success', 'Campaign deleted successfully.', 'messageContainer');
                },
                error: function(xhr, status, error) {
                    displayMessage('danger', 'Failed to delete campaign.', 'messageContainer');
                    console.error(error);
                }
            });
        }

        function deleteUserCampaign(campaignId) {
            $.ajax({
                url: `/user/campaign/leave/${campaignId}`,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    $('#invitationsReceived tbody').empty();
                    fetchCampaigns();
                    displayMessage('success', 'Left campaign successfully.', 'messageContainer');
                },
                error: function(xhr, status, error) {
                    displayMessage('danger', 'Failed to leave campaign.', 'messageContainer');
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
                    $('#invitationsReceived tbody').empty();
                    fetchCampaigns();
                    displayMessage('success', 'Invitation response recorded.', 'messageContainerInvitations');
                },
                error: function(xhr, status, error) {
                    displayMessage('danger', 'Failed to respond to invitation.', 'messageContainerInvitations');
                    console.error(error);
                    fetchInvitationsReceived();
                }
            });
        }
    </script>
</body>
</html>
