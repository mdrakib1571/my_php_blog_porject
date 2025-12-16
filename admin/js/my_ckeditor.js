$(document).ready(function(){

    ClassicEditor
            .create( document.querySelector( '#text_body' ) )
            .catch( error => {
                console.error( error );
            } );


});
