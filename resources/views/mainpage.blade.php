@include('menu')
<!--@include ('searcher' )-->

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-3">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="nameGenerator-tab" data-toggle="tab" href="#nameGenerator" role="tab" aria-controls="nameGenerator" aria-selected="true">AI Name Generator</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="cityGenerator-tab" data-toggle="tab" href="#cityGenerator" role="tab" aria-controls="cityGenerator" aria-selected="false">AI City Generator</a>
                </li>
            </ul>
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active" id="nameGenerator" role="tabpanel" aria-labelledby="nameGenerator-tab">
                    <div class="row">
                        <div class="col-lg-11">
                            @include('ainamegenerator')
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="cityGenerator" role="tabpanel" aria-labelledby="cityGenerator-tab">
                    <div class="row">
                        <div class="col-lg-11">
                            @include('aicitygenerator')
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3">
            @include('diceroller')
            
            @include('time')
        </div>
        <div class="col-lg-3">
            @include('initiatetable')
        </div>
    </div>

    </div>
</div>
@include('footer')
