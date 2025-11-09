<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Herbalism Profession Algorithm</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>
<div class="container mt-5">
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="violin-tab" data-toggle="tab" href="#violin" role="tab" aria-controls="violin" aria-selected="true">Violin Performance</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="herbalism-tab" data-toggle="tab" href="#herbalism" role="tab" aria-controls="herbalism" aria-selected="false">Herbalism Gathering</a>
        </li>
    </ul>
    <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade show active" id="violin" role="tabpanel" aria-labelledby="violin-tab">
            <div class="container mt-4">
                <h1 class="mb-4">Violin Performance</h1>
                <div class="row">
                    <div class="col-md-6">
                        <form>
                            <div class="form-group">
                                <label for="minutes">Minutes Played:</label>
                                <input type="number" class="form-control" id="minutes" name="minutes" min="1" required>
                            </div>
                            <div class="form-group">
                                <select name="cars" id="measure" class="form-control">
                                    <option value="hours">Hours</option>
                                    <option value="minutes">Minutes</option>
                                </select>
                            </div>
                            <button type="button" class="btn btn-primary" id = "instrumentSubmit">Submit</button>
                        </form>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div id="violinOutput"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="herbalism" role="tabpanel" aria-labelledby="herbalism-tab">
            <div class="container mt-4">
                <h1 class="mb-4">Herbalism Gathering</h1>
                <div class="row">
                    <div class="col-md-6">
                        <form>
                            <div class="form-group">
                                <label for="hours">Number of Hours:</label>
                                <input type="number" class="form-control" id="hours" name="hours" min="1" required>
                            </div>
                            <div class="form-group">
                                <label for="mode">Mode:</label>
                                <select class="form-control" id="mode" name="mode">
                                    <option value="specific">Specific</option>
                                    <option value="non-specific">Non-specific</option>
                                </select>
                            </div>
                            <div class="form-group form-check" id="rareContainer">
                                <input type="checkbox" class="form-check-input" id="rareCheckbox">
                                <label class="form-check-label" for="rareCheckbox">Rare</label>
                            </div>
                            <button type="button" id = "herbalismSubmit" class="btn btn-primary">Submit</button>
                        </form>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div id="herbalismOutput"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
@vite(['resources/js/professionsOutputFunctions.js'])
</body>
</html>