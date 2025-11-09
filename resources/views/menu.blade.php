<head>
    @vite(['resources/js/menuFunctions.js'])
    @vite(['resources/css/menuStyle.css'])
</head>
    <div class="menu-container">
        <ul class="menu-list">
        <li class="menu-item">
                <a id="campaignIndex" class="menu-link">Campaign</a>
            </li>
            <li class="menu-item">
                <a class="menu-link" id = 'professionAlgorithm' >Professions</a>
            </li>
            <li class="menu-item">
                <a class="menu-link" id = 'searcher'>Search</a>
            </li>
            @if($isOwner || $isMod)
            <li class="menu-item">
                <a class="menu-link" id = 'eventMenuButton'>Events</a>
            </li>
            <li class="menu-item">
                <a class="menu-link" id = 'imagesMenuButton'>Image Manager</a>
            </li>
            @endif
            <li class="menu-item">
                <a class="menu-link" id = 'characterSheetButton'>Character Sheet</a>
            </li>
        </ul>
    </div>

