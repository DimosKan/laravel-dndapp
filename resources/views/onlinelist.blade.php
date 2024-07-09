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
                        let buttonHtml = '';

                        if (window.isOwner) {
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
                                ${buttonHtml} ${member.user.name}
                            </li>
                        `;
                        membersList.append(listItem);
                    });

                    // Attach event listeners to buttons
                    $('.promote-btn').on('dblclick', function() {
                        const userId = $(this).data('user-id');
                        const action = $(this).data('action');
                        promoteDemoteMember(userId, action);
                    });
                },
                error: function(error) {
                    console.error('Error fetching members:', error);
                }
            });
        }

        function promoteDemoteMember(userId, action) {
            $.ajax({
                url: `/campaign/${campaignId}/${action}/${userId}`,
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
