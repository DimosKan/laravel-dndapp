
    <head>    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script></head>
    <div class="menu-container">
        <ul class="menu-list">
        <li class="menu-item">
                <a id="campaignIndex" class="menu-link">Campaign</a>
            </li>
            <li class="menu-item">
                <a href="/professions" class="menu-link">Professions</a>
            </li>
            <li class="menu-item">
                <a href="/searchbar" class="menu-link">Search</a>
            </li>
            <li class="menu-item">
                <a class="menu-link" id = 'eventMenuButton'>Events</a>
            </li>
            <li class="menu-item">
                <a class="menu-link" id = 'imagesMenuButton'>Image Manager</a>
            </li>
        </form>
        </ul>
    </div>
<style>
        body {
            /* background-color: #f9f9f9; */
            font-family: "MedievalSharp", sans-serif!important;
            background-image: url("/background.jpg");
            background-repeat: no-repeat;
            background-attachment: fixed;
            
        }

        #diceroller, #onlinelist , #myTab, #cityGenerator-tab, #myTabContent, #character-table, #add-character-form{
            background: rgba(255, 255, 255,  0.7) ; 
            box-shadow: rgba(50, 50, 93, 0.25) 0px 30px 60px -12px inset, rgba(0, 0, 0, 0.3) 0px 18px 36px -18px inset;
            border-radius: 10px
        }
        .grid{
            background: rgba(255, 255, 255,  0.2) ;
        }

        .float{
            position: fixed;
            top: 10px;
            right: 10px;
        }

        .menu-container {
            max-width: 800px;
            margin: auto;
            padding-top: 50px;
            margin-bottom: 20px;
        }

        .menu-list {
            list-style-type: none;
            padding: 0;
            margin: 0;
        }

        .menu-item {
            display: inline-block;
            margin-right: 10px;
        }

        .menu-link {
            text-decoration: none;
            color: #333;
            font-size: 20px;
            transition: color 0.3s;
            padding: 10px 20px;
            background-color: #fff;
            border: 2px solid #333;
            border-radius: 5px;
            transition: background-color 0.3s, border-color 0.3s;
        }

        .menu-link:hover {
            background-color: #4CAF50;
            color: #fff;
            border-color: #4CAF50;
        }
    </style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const urlParts = window.location.pathname.split('/');
        const campaignId = urlParts.includes('campaign') ? urlParts[urlParts.indexOf('campaign') + 1] : null;

        if (campaignId) {
            localStorage.setItem('currentCampaignId', campaignId);
        }

        const storedCampaignId = localStorage.getItem('currentCampaignId');
        const campaignLink = document.getElementById('campaignIndex');

        if (storedCampaignId) {
            campaignLink.href = `/campaign/${storedCampaignId}`;
        } else {
            campaignLink.href = '/mysessionlist';
        }

        const eventtableLink = document.getElementById('eventMenuButton');
        if (storedCampaignId) {
            eventtableLink.href = `/eventtable/${storedCampaignId}`;
        } else {
            eventtableLink.href = '/mysessionlist';
        }

        const imageUploadFormLink = document.getElementById('imagesMenuButton');
        if (storedCampaignId) {
            imageUploadFormLink.href = `/image/${storedCampaignId}/uploadform`;
        } else {
            imageUploadFormLink.href = '/mysessionlist';
        }

    });
</script>
