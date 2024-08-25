<div class="container">
    <h1>Campaign Members</h1>
    <ul id="members-list" class="list-group">
        <!-- Members will be appended here -->
    </ul>
</div>

<script>
   $(document).ready(function() {
    const url = window.location.pathname;
    const campaignId = url.split('/').pop();

    function fetchMembers() {
        $.ajax({
            url: `/campaign/${campaignId}/members`,
            method: 'GET',
            success: function(response) {
                const membersList = $('#members-list');
                membersList.empty();

                response.forEach(member => {
                    const onlineClass = member.is_online ? 'text-success' : '';

                    $.ajax({
                        url: `/campaign/${campaignId}/checkOwnership/${member.userId}`,
                        method: 'GET',
                        success: function(ownershipResponse) {
                            let buttonHtml = '';

                            if (ownershipResponse.isOwner) {
                                const action = member.isMod ? 'Demote' : 'Promote';
                                const btnClass = member.isMod ? 'btn-danger' : 'btn-success';
                                const route = member.isMod ? 'demote' : 'promote';

                                buttonHtml = `
                                    <button class="btn ${btnClass} btn-sm promote-btn" data-user-id="${member.userId}" data-action="${route}">
                                        ${action}
                                    </button>
                                `;
                            }

                            const listItem = `
                                <li class="list-group-item ${onlineClass}">
                                    ${member.user.name} ${buttonHtml}
                                </li>
                            `;
                            membersList.append(listItem);

                            $('.promote-btn').on('dblclick', function() {
                                const userId = $(this).data('user-id');
                                const action = $(this).data('action');
                                promoteDemoteMember(userId, action);
                                membersList.empty();
                            });
                        },
                        error: function(error) {
                            console.error('Error checking ownership:', error);
                        }
                    });
                });
            },
            error: function(error) {
                console.error('Error fetching members:', error);
            }
        });
    }

    function promoteDemoteMember(userId, action) {
        id = campaignId;
        $.ajax({
            url: `/campaign/${id}/${action}/${userId}`,
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                fetchMembers();
            },
            error: function(error) {
                console.error(`Error performing ${action}:`, error);
            }
        });
        membersList.empty();
    }

    function trackUser() {
        $.ajax({
            url: `/campaign/${campaignId}/track`,
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
            },
            error: function(error) {
                console.error('Error tracking user:', error);
            }
        });
    }

    trackUser();
    fetchMembers();

    setInterval(() => {
        trackUser();
        fetchMembers();
    }, 60000);
});
</script>
