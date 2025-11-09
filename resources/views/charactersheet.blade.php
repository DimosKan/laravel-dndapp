<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        @php
        use App\Models\Campaign;
        use App\Http\Controllers\AuthController;
        $campaignId = App::make('campaignId');
        $campaign = Campaign::findOrFail($campaignId);
        $authController = app(AuthController::class);
        $isOwner = $authController->isOwner($campaignId);
        $isMod = $authController->isMod($campaignId);
        @endphp
        <title>{{ $campaign->CampaignName }}</title>
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=MedievalSharp">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        @vite(['resources/sass/characterSheetStyle.sass'])
        @vite(['resources/js/characterSheetFunctions.js'])
    </head>

    <body>
        @include('navbar')
        @include('menu')
        <div class="container-fluid">
            <form class="charsheet">
                <header>
                    <section class="charname">
                        <label for="charname">Character Name</label><input id="charname" name="charname" placeholder="Thoradin Fireforge" />
                    </section>
                    <section class="misc">
                        <ul>
                            <li>
                                <label for="class">Class</label><input id="class" name="class" placeholder="Paladin" />
                            </li>
                            <li>
                                <label for="level">Level</label><input id="level" name="level" placeholder="2" />
                            </li>
                            <li>
                                <label for="background">Background</label><input id="bg" name="background" placeholder="Acolyte" />
                            </li>
                            <li>
                                <label for="playername">Player Name</label><input id="playername" name="playername" placeholder="Player McPlayerface">
                            </li>
                            <li>
                                <label for="race">Race</label><input name="race" id="race" placeholder="Half-elf" />
                            </li>
                            <li>
                                <label for="alignment">Alignment</label><input name="alignment" id="alignment" placeholder="Lawful Good" />
                            </li>
                            <li>
                                <label for="experiencepoints">Experience Points</label><input name="experiencepoints" id="experiencepoints" placeholder="3240" />
                            </li>
                        </ul>
                    </section>
                </header>
                <main>
                    <section>
                        <section class="attributes">
                            <div class="scores">
                                <ul>
                                    <li>
                                        <div class="score">
                                            <label for="Strengthscore">Strength</label><input name="Strengthscore" id="str" placeholder="10" class="stat" />
                                        </div>
                                        <div class="modifier">
                                            <input name="Strengthmod" placeholder="+0" class="statmod" />
                                        </div>
                                    </li>
                                    <li>
                                        <div class="score">
                                            <label for="Dexterityscore">Dexterity</label><input name="Dexterityscore" id="dex" placeholder="10" class="stat" />
                                        </div>
                                        <div class="modifier">
                                            <input name="Dexteritymod" placeholder="+0" class=statmod />
                                        </div>
                                    </li>
                                    <li>
                                        <div class="score">
                                            <label for="Constitutionscore">Constitution</label><input name="Constitutionscore" id="con" placeholder="10" class="stat" />
                                        </div>
                                        <div class="modifier">
                                            <input name="Constitutionmod" placeholder="+0" class="statmod" />
                                        </div>
                                    </li>
                                    <li>
                                        <div class="score">
                                            <label for="Wisdomscore">Wisdom</label><input name="Wisdomscore" placeholder="10" id="wis" class="stat" />
                                        </div>
                                        <div class="modifier">
                                            <input name="Wisdommod" placeholder="+0" />
                                        </div>
                                    </li>
                                    <li>
                                        <div class="score">
                                            <label for="Intelligencescore">Intelligence</label><input name="Intelligencescore" id="int" placeholder="10" class="stat" />
                                        </div>
                                        <div class="modifier">
                                            <input name="Intelligencemod" placeholder="+0" class="statmod" />
                                        </div>
                                    </li>
                                    <li>
                                        <div class="score">
                                            <label for="Charismascore">Charisma</label><input name="Charismascore" id="cha" placeholder="10" class="stat" />
                                        </div>
                                        <div class="modifier">
                                            <input name="Charismamod" placeholder="+0" class="statmod" />
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            <div class="attr-applications">
                                <div class="inspiration box">
                                    <div class="label-container">
                                        <label for="inspiration">Inspiration</label>
                                    </div>
                                    <input name="inspiration" id="inspiration" type="checkbox" />
                                </div>
                                <div class="proficiencybonus box">
                                    <div class="label-container">
                                        <label for="proficiencybonus">Proficiency Bonus</label>
                                    </div>
                                    <input id="profbonus" name="proficiencybonus" placeholder="+2" />
                                </div>
                                <div id="savingthrows" class="saves list-section box">
                                    <ul>
                                        <li>
                                            <label for="Strength-save">Strength</label><input name="Strength-save" class="str" placeholder="+0" type="text" /><input name="Strength-save-prof" type="checkbox" />
                                        </li>
                                        <li>
                                            <label for="Dexterity-save">Dexterity</label><input name="Dexterity-save" class="dex" placeholder="+0" type="text" /><input name="Dexterity-save-prof" type="checkbox" />
                                        </li>
                                        <li>
                                            <label for="Constitution-save">Constitution</label><input name="Constitution-save" class="con" placeholder="+0" type="text" /><input name="Constitution-save-prof" type="checkbox" />
                                        </li>
                                        <li>
                                            <label for="Wisdom-save">Wisdom</label><input name="Wisdom-save" placeholder="+0" class="wis" type="text" /><input name="Wisdom-save-prof" type="checkbox" />
                                        </li>
                                        <li>
                                            <label for="Intelligence-save">Intelligence</label><input name="Intelligence-save" class="int" placeholder="+0" type="text" /><input name="Intelligence-save-prof" type="checkbox" />
                                        </li>
                                        <li>
                                            <label for="Charisma-save">Charisma</label><input name="Charisma-save" placeholder="+0" class="cha" type="text" /><input name="Charisma-save-prof" type="checkbox" />
                                        </li>
                                    </ul>
                                    <div class="label">
                                        Saving Throws
                                    </div>
                                </div>
                                <div id="skills" class="skills list-section box">
                                    <ul>
                                        <li>
                                            <label for="Acrobatics">Acrobatics <span class="skill">(Dex)</span></label><input class="dex" name="Acrobatics" placeholder="+0" type="text" /><input name="Acrobatics-prof" type="checkbox" />
                                        </li>
                                        <li>
                                            <label for="Animal Handling">Animal Handling <span class="skill">(Wis)</span></label><input class="wis" name="Animal Handling" placeholder="+0" type="text" /><input name="Animal Handling-prof" type="checkbox" />
                                        </li>
                                        <li>
                                            <label for="Arcana">Arcana <span class="skill">(Int)</span></label><input name="Arcana" class="int" placeholder="+0" type="text" /><input name="Arcana-prof" type="checkbox" />
                                        </li>
                                        <li>
                                            <label for="Athletics">Athletics <span class="skill">(Str)</span></label><input name="Athletics" class="str" placeholder="+0" type="text" /><input name="Athletics-prof" type="checkbox" />
                                        </li>
                                        <li>
                                            <label for="Deception">Deception <span class="skill">(Cha)</span></label><input name="Deception" class="cha" placeholder="+0" type="text" /><input name="Deception-prof" type="checkbox" />
                                        </li>
                                        <li>
                                            <label for="History">History <span class="skill">(Int)</span></label><input name="History" class="int" placeholder="+0" type="text" /><input name="History-prof" type="checkbox" />
                                        </li>
                                        <li>
                                            <label for="Insight">Insight <span class="skill">(Wis)</span></label><input name="Insight" class="wis" placeholder="+0" type="text" /><input name="Insight-prof" type="checkbox" />
                                        </li>
                                        <li>
                                            <label for="Intimidation">Intimidation <span class="skill">(Cha)</span></label><input name="Intimidation" class="cha" placeholder="+0" type="text" /><input name="Intimidation-prof" type="checkbox" />
                                        </li>
                                        <li>
                                            <label for="Investigation">Investigation <span class="skill">(Int)</span></label><input name="Investigation" class="int" placeholder="+0" type="text" /><input name="Investigation-prof" type="checkbox" />
                                        </li>
                                        <li>
                                            <label for="Medicine">Medicine <span class="skill">(Wis)</span></label><input name="Medicine" placeholder="+0" class="wis" type="text" /><input name="Medicine-prof" type="checkbox" />
                                        </li>
                                        <li>
                                            <label for="Nature">Nature <span class="skill">(Int)</span></label><input name="Nature" placeholder="+0" class="int" type="text" /><input name="Nature-prof" type="checkbox" />
                                        </li>
                                        <li>
                                            <label for="Perception">Perception <span class="skill">(Wis)</span></label><input name="Perception" class="wis" placeholder="+0" type="text" /><input name="Perception-prof" type="checkbox" />
                                        </li>
                                        <li>
                                            <label for="Performance">Performance <span class="skill">(Cha)</span></label><input name="Performance" class="cha" placeholder="+0" type="text" /><input name="Performance-prof" type="checkbox" />
                                        </li>
                                        <li>
                                            <label for="Persuasion">Persuasion <span class="skill">(Cha)</span></label><input name="Persuasion" class="cha" placeholder="+0" type="text" /><input name="Persuasion-prof" type="checkbox" />
                                        </li>
                                        <li>
                                            <label for="Religion">Religion <span class="skill">(Int)</span></label><input name="Religion" class="int" placeholder="+0" type="text" /><input name="Religion-prof" type="checkbox" />
                                        </li>
                                        <li>
                                            <label for="Sleight of Hand">Sleight of Hand <span class="skill">(Dex)</span></label><input name="Sleight of Hand" class="dex" placeholder="+0" type="text" /><input name="Sleight of Hand-prof" type="checkbox" />
                                        </li>
                                        <li>
                                            <label for="Stealth">Stealth <span class="skill">(Dex)</span></label><input name="Stealth" class="dex" placeholder="+0" type="text" /><input name="Stealth-prof" type="checkbox" />
                                        </li>
                                        <li>
                                            <label for="Survival">Survival <span class="skill">(Wis)</span></label><input name="Survival" class="wis" placeholder="+0" type="text" /><input name="Survival-prof" type="checkbox" />
                                        </li>
                                    </ul>
                                    <div class="label">
                                        Skills
                                    </div>
                                </div>
                            </div>
                        </section>
                        <div class="passive-perception box">
                            <div class="label-container">
                                <label for="passiveperception">Passive Wisdom (Perception)</label>
                            </div>
                            <input name="passiveperception" placeholder="10" />
                        </div>
                        <div class="otherprofs box textblock">
                            <label for="otherprofs">Other Proficiencies and Languages</label><textarea id="proficienciesnlanguages" name="otherprofs"></textarea>
                        </div>
                    </section>
                    <section>
                        <section class="combat">
                            <div class="armorclass">
                                <div>
                                    <label for="ac">Armor Class</label><input id="ac" name="ac" placeholder="10" type="text" />
                                </div>
                            </div>
                            <div class="initiative">
                                <div>
                                    <label for="initiative">Initiative</label><input name="initiative" placeholder="+0" type="text" />
                                </div>
                            </div>
                            <div class="speed">
                                <div>
                                    <label for="speed">Speed</label><input id="speed" name="speed" placeholder="30" type="text" />
                                </div>
                            </div>
                            <div class="hp">
                                <div class="regular">
                                    <div class="max">
                                        <label for="maxhp">Hit Point Maximum</label><input id="hpmaximum" name="maxhp" placeholder="10" type="text" />
                                    </div>
                                    <div class="current">
                                        <label for="currenthp">Current Hit Points</label><input id="currenthitpoints" name="currenthp" type="text" />
                                    </div>
                                </div>
                                <div class="temporary">
                                    <label for="temphp">Temporary Hit Points</label><input id="temporaryhp" name="temphp" type="text" />
                                </div>
                            </div>
                            <div class="hitdice">
                                <div>
                                    <div class="total">
                                        <label onclick="totalhd_clicked()" for="totalhd">Total</label><input id="totalhd" name="totalhd" placeholder="2d10" type="text" />
                                    </div>
                                    <div class="remaining">
                                        <label for="remaininghd">Hit Dice</label><input id="remaininghd" name="remaininghd" type="text" />
                                    </div>
                                </div>
                            </div>
                            <div class="deathsaves">
                                <div>
                                    <div class="label">
                                        <label>Death Saves</label>
                                    </div>
                                    <div class="marks">
                                        <div id="deathsaves" class="deathsuccesses">
                                            <label>Successes</label>
                                            <div id="suc" class="bubbles">
                                                <input name="deathsuccess1" type="checkbox" />
                                                <input name="deathsuccess2" type="checkbox" />
                                                <input name="deathsuccess3" type="checkbox" />
                                            </div>
                                        </div>
                                        <div class="deathfails">
                                            <label>Failures</label>
                                            <div id="fail" class="bubbles">
                                                <input name="deathfail1" type="checkbox" />
                                                <input name="deathfail2" type="checkbox" />
                                                <input name="deathfail3" type="checkbox" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="attacksandspellcasting">
                            <div>
                                <label>Attacks & Spellcasting</label>
                                <table>
                                    <thead>
                                        <tr>
                                            <th>
                                                Name
                                            </th>
                                            <th>
                                                Atk Bonus
                                            </th>
                                            <th>
                                                Damage/Type
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <input id="name1" name="atkname1" type="text" />
                                            </td>
                                            <td>
                                                <input id="atkbonus1" name="atkbonus1" type="text" />
                                            </td>
                                            <td>
                                                <input id="damagetype1" name="atkdamage1" type="text" />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <input id="name2" name="atkname2" type="text" />
                                            </td>
                                            <td>
                                                <input id="atkbonus2" name="atkbonus2" type="text" />
                                            </td>
                                            <td>
                                                <input id="damagetype2" name="atkdamage2" type="text" />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <input id="name3" name="atkname3" type="text" />
                                            </td>
                                            <td>
                                                <input id="atkbonus3" name="atkbonus3" type="text" />
                                            </td>
                                            <td>
                                                <input id="damagetype3" name="atkdamage3" type="text" />
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <textarea id="attackworkspacenotes"></textarea>
                            </div>
                        </section>
                        <section class="equipment">
                            <div>
                                <label>Equipment</label>
                                <div class="money">
                                    <ul>
                                        <li>
                                            <label for="cp">cp</label><input id="cp" name="cp" />
                                        </li>
                                        <li>
                                            <label for="sp">sp</label><input id="sp" name="sp" />
                                        </li>
                                        <li>
                                            <label for="ep">ep</label><input id="ep" name="ep" />
                                        </li>
                                        <li>
                                            <label for="gp">gp</label><input id="gp" name="gp" />
                                        </li>
                                        <li>
                                            <label for="pp">pp</label><input id="pp" name="pp" />
                                        </li>
                                    </ul>
                                </div>
                                <textarea id="equipment" placeholder="Equipment list here"></textarea>
                            </div>
                        </section>
                    </section>
                    <section>
                        <section class="flavor">
                            <div class="personality">
                                <label for="personality">Personality</label><textarea id="personality" name="personality"></textarea>
                            </div>
                            <div class="ideals">
                                <label for="ideals">Ideals</label><textarea id="ideals" name="ideals"></textarea>
                            </div>
                            <div class="bonds">
                                <label for="bonds">Bonds</label><textarea id="bonds" name="bonds"></textarea>
                            </div>
                            <div class="flaws">
                                <label for="flaws">Flaws</label><textarea id="flaws" name="flaws"></textarea>
                            </div>
                        </section>
                        <section class="features">
                            <div>
                                <label for="features">Features & Traits</label><textarea id="featuresandtraits" name="features"></textarea>
                            </div>
                        </section>
                    </section>
                </main>
            </form>
        </div>
    </body>
</html>