<div>
    @php
        $campaignId = App::make('campaignId');
    @endphp
    @vite(['resources/js/timeFunctions.js'])
    <form id="time-form">
        @csrf 
        <label for="timeModule" style="color:white;">World Time</label>
        <input type="datetime-local" id="timeModule" name="timeModule" value="">
    </form>
</div>
<style>
    #time-form{
    display: flex;
    justify-content: center; 
    flex-wrap: wrap;
    margin: 0 auto; 
    }
</style>