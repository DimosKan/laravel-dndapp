import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    optimizeDeps: {
        exclude: ['jquery']
    },
    plugins: [
        laravel({
            input: [
                //Styles
                'resources/sass/characterSheetStyle.sass', 
                'resources/css/searcherStyle.css', 
                'resources/css/menuStyle.css',
                'resources/css/initTableStyle.css',
                'resources/css/imageCarouselStyle.css',
                'resources/css/eventTableStyle.css',
                'resources/css/diceRollsTableStyle.css',
                'resources/css/campaignsTableStyle.css',
                'resources/css/characterSheetTableStyle.css',
                'resources/css/aiGeneratorStyle.css',
                'resources/css/characterGridStyle.css',

                //Scripts
                'resources/js/characterSheetFunctions.js',
                'resources/js/timeFunctions.js',
                'resources/js/searchbarFunctions.js',
                'resources/js/professionsOutputFunctions.js',
                'resources/js/onlinelistFunctions.js',
                'resources/js/invitationFunctions.js',
                'resources/js/campaignTableFunctions.js',
                'resources/js/menuFunctions.js',
                'resources/js/initTableFunctions.js',
                'resources/js/roundCounterFunctions.js',
                'resources/js/initCharacterInserterFunctions.js',
                'resources/js/initTableMonsterSearcherFunctions.js',
                'resources/js/imageUploadFormFunctions.js',
                'resources/js/imageCarouselFunctions.js',
                'resources/js/eventTableFunctions.js',
                'resources/js/eventPickerFunctions.js',
                'resources/js/diceRollsTableFunctions.js',
                'resources/js/characterSheetTableFunctions.js',
                'resources/js/aiGeneratorFunctions.js',
                'resources/js/characterGridFunctions.js'

                

                
            ],
            refresh: true,
        }),
    ],
    
    server: {
        host: 'dazzling-wescoff.148-251-8-46.plesk.page',
        https: false,
        port: 5173,
        watch: {
            usePolling: true,
        },
    },
});
