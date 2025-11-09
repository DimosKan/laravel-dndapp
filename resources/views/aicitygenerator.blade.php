 <div class="container mt-5">
    @vite(['resources/css/aiGeneratorStyle.css'])
    @vite(['resources/js/aiGeneratorFunctions.js'])
        <h1 class="mb-4">City desc Generator</h1>
        <form id="cityform">
            @csrf
            <div class="form-group">
                <label for="type">Select type:</label>
                <select class="form-control" name="type" id="type">
                    <option value="thorp">thorp</option>
                    <option value="hamlet">hamlet</option>
                    <option value="village">village</option>
                    <option value="small town">small town</option>
                    <option value="large town">large town</option>
                    <option value="small city">small city</option>
                    <option value="large city">large city</option>
                    <option value="metropolis">metropolis</option>
                </select>
            </div>
            <div class="form-group">
                <label for="location">Select Gender:</label>
                <select class="form-control" name="location" id="location">
                    <option value="coastal">coastal</option>
                    <option value="desert">desert</option>
                    <option value="forest">forest</option>
                    <option value="valley">valley</option>
                    <option value="swamp">swamp</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Generate Name</button>
        </form>
        <div id="resultCityGenerator" class="alert alert-info mt-3 justify-content-center align-items-center" role="alert"></div>
    </div>
</body>
</html>
