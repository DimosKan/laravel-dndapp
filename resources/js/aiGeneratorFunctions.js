import $ from 'jquery'
import { ajaxRequest , campaignId } from './lib.js'


$('#cityform').submit(async function (event) {
    event.preventDefault();
    var type = $('#type').val();
    var location = $('#location').val();

    $('#resultCityGenerator').html('<div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>');
    let generatorResponse = await ajaxRequest(`/generate-city/${campaignId}`, 'POST', { 
        type: type, 
        location: location 
    })
    $('#resultCityGenerator').html(generatorResponse.name);
});

$('#nameForm').submit(async function (event) {
    event.preventDefault();
    var race = $('#race').val();
    var gender = $('#gender').val();

    $('#resultNpcGenerator').html('<div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>');
    let generatorResponse = await ajaxRequest(`/generate-name/${campaignId}`, 'POST', {                     
        race: race,
        gender: gender
    })
    $('#resultNpcGenerator').text(generatorResponse.name);
});