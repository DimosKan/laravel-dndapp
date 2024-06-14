
    <div class="menu-container">
        <ul class="menu-list">
            <li class="menu-item">
                <a href="/" class="menu-link">Combat Helper</a>
            </li>
            <li class="menu-item">
                <a href="/professions" class="menu-link">Professions</a>
            </li>
            <li class="menu-item">
                <a href="/mysessionlist" class="menu-link">My Sessions</a>
            </li>
            <li class="menu-item">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-button menu-link float">Logout</button>
                </form>
            </li>
        </form>
        </ul>
    </div>
<style>
        body {
            /* background-color: #f9f9f9; */
            font-family: "MedievalSharp", sans-serif;
            background-image: url("/background.jpg");
            background-repeat: no-repeat;
            background-attachment: fixed;
            
        }

        #diceroller, #myTab, #cityGenerator-tab, #myTabContent, #character-table, #add-character-form{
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
