<script>

    (function ($) {
        "use strict";

        var tsize = "";
        var tsizeText = "";
        var tcolor = "";
        var tcolorText = "";


        $(document).ready(function () {

            /*if($('.size-name option').length > 0) {
                getSize1();
            }

            if($('.color-name option').length > 0) {
                getColor1();
                $('.color-name').each(function(){
                    $(this).css('background-color',$(this).val());
                });
            }*/

            // Check Clicks :)
            $(".checkclicks").on("change", function () {
                if (this.checked) {
                    $('.tsize').prop('required', true);
                    $(this).parent().parent().parent().parent().next().removeClass('showbox');
                } else {
                    $('.tsize').prop('required', false);
                    $(this).parent().parent().parent().parent().next().addClass('showbox');
                }
            });
            // Check Clicks Ends :)

            // Check Clickc :)
            $(".checkclickc").on("change", function () {
                if (this.checked) {
                    $('.tcolor').prop('required', true);
                    $(this).parent().parent().parent().parent().next().removeClass('showbox');
                } else {
                    $('.tcolor').prop('required', false);
                    $(this).parent().parent().parent().parent().next().addClass('showbox');
                }
            });
            // Check Clickc Ends :)


            // Product Measure :)

            $("#product_measure").on("change", function () {
                var val = $(this).val();
                $('#measurement').val(val);
                if (val == "Custom") {
                    $('#measurement').val('');
                    $('#measure').show();
                } else {
                    $('#measure').hide();
                }
            });

            // Product Measure Ends :)

        });

        // TAGIT

        $("#metatags").tagit({
            fieldName: "meta_tag[]",
            allowSpaces: true
        });

        $("#tags").tagit({
            fieldName: "tags[]",
            allowSpaces: true
        });
        // TAGIT ENDS


        // Remove 'No search result' message from tags and metatags
        $('#metatags').click(function () {
            $('.ui-helper-hidden-accessible').remove();
        });

        $('#tags').click(function () {
            $('.ui-helper-hidden-accessible').remove();
        });
        // Remove 'No search result' message


        // Remove White Space


        function isEmpty(el) {
            return !$.trim(el.html())
        }


        // Remove White Space Ends

        // Size Section

        /*$("#size-btn").on('click', function(){

            $("#size-section").append(''+
                                    '<div class="size-area">'+
                                        '<span class="remove size-remove"><i class="fas fa-times"></i></span>'+
                                            '<div  class="row">'+
                                                '<div class="col-md-3 col-sm-6">'+
                                                    '<label>'+
                                                    '{{ __("Size Name") }} :'+
                                                    '<span>{{ __("(eg. S,M,L,XL,3XL,4XL)") }}</span>'+
                                                '</label>'+
                                                `<select name="size[]" class="input-field size-name">${tsizeText}</select>`+
                                            '</div>'+
                                            '<div class="col-md-3 col-sm-6">'+
                                                '<label>'+
                                                '{{ __("Size Qty") }} :'+
                                                '<span>{{ __("(Quantity of this size)") }}</span>'+
                                                '</label>'+
                                                '<input type="number" name="size_qty[]" required class="input-field" placeholder="{{ __("Size Qty") }}" value="1" min="1">'+
                                            '</div>'+
                                            '<div class="col-md-3 col-sm-6">'+
                                                '<label>'+
                                                '{{ __("Size Price") }} :'+
                                                '<span>{{ __("(Added with base price)") }}</span>'+
                                                '</label>'+
                                                '<input type="number" name="size_price[]" required class="input-field" placeholder="{{ __("Size Price") }}" value="0" min="0">'+
                                            '</div>'+
                                            '<div class="col-md-3 col-sm-6">'+
                                                '<label>'+
                                                '{{ __("Size Color") }} :'+
                                                '<span>'+
                                                '{{ __("(Select color of this size)") }}'+
                                                '</span>'+
                                                '</label>'+
                                                `<select name="color[]" class="input-field color-name" style="background-color:${tcolor[0]}">${tcolorText}</select>`+
                                            '</div>'+
                                        '</div>'+
                                    '</div>'
                                +'');


    });

    $(document).on('click','.size-remove', function(){

        $(this.parentNode).remove();
        if (isEmpty($('#size-section'))) {

        $("#size-section").append(''+
                                '<div class="size-area">'+
                                    '<span class="remove size-remove"><i class="fas fa-times"></i></span>'+
                                        '<div  class="row">'+
                                            '<div class="col-md-3 col-sm-6">'+
                                                '<label>'+
                                                '{{ __("Size Name") }} :'+
                                                    '<span>{{ __("(eg. S,M,L,XL,3XL,4XL)") }}</span>'+
                                                '</label>'+
                                                `<select name="size[]" class="input-field size-name">${tsizeText}</select>`+
                                            '</div>'+
                                            '<div class="col-md-3 col-sm-6">'+
                                                '<label>'+
                                                '{{ __("Size Qty") }} :'+
                                                '<span>{{ __("(Quantity of this size)") }}</span>'+
                                                '</label>'+
                                                '<input type="number" name="size_qty[]" required class="input-field" placeholder="{{ __("Size Qty") }}" value="1" min="1">'+
                                            '</div>'+
                                            '<div class="col-md-3 col-sm-6">'+
                                                '<label>'+
                                                '{{ __("Size Price") }} :'+
                                                '<span>{{ __("(Added with base price)") }}</span>'+
                                                '</label>'+
                                                '<input type="number" name="size_price[]" required class="input-field" placeholder="{{ __("Size Price") }}" value="0" min="0">'+
                                            '</div>'+
                                            '<div class="col-md-3 col-sm-6">'+
                                                '<label>'+
                                                '{{ __("Size Color") }} :'+
                                                '<span>'+
                                                '{{ __("(Select color of this size)") }}'+
                                                '</span>'+
                                                '</label>'+
                                                `<select name="color[]" class="input-field color-name" style="background-color:${tcolor[0]}">${tcolorText}</select>`+
                                            '</div>'+
                                        '</div>'+
                                    '</div>'
                                +'');


        }


    });*/

        // Size Section Ends


        // Color Section

        /*function getColor(){

            if($('.tcolor').length > 0)
              {
                tcolor = $(".tcolor").map(function() {
                  return $(this).val();
              }).get();
            }
            tcolorText = '';
            tcolor.forEach(getColorText);

        }

        function getColorText(item, index){
            tcolorText += `<option value="${item}" style="background-color:${item}"></option>`;
            $('.color-name').html(tcolorText);
            $('.color-name').css('background-color',tcolor[0]);
        }


        function getColor1(){

        if($('.tcolor').length > 0)
          {
            tcolor = $(".tcolor").map(function() {
              return $(this).val();
          }).get();
        }
        tcolorText = '';
        tcolor.forEach(getColorText1);

        }

        function getColorText1(item, index){
        tcolorText += `<option value="${item}" style="background-color:${item}"></option>`;
        }

        $(document).on('change','.color-name',function(){
            $(this).css('background-color',$(this).val());
        });


        setTimeout(function(){
                $(document).on('change','.tcolor', function(){
                    getColor();
                });
        }, 1000);*/


        /*$("#color-btn").on('click', function(){

            $("#color-section").append(''+
                                    '<div class="color-area">'+
                                        '<span class="remove color-remove"><i class="fas fa-times"></i></span>'+
                                            '<div class="input-group colorpicker-component cp">'+
                                                '<input type="text" name="color_all[]" value="#000000" class="input-field cp tcolor"/>'+
                                                '<span class="input-group-addon"><i></i></span>'+
                                            '</div>'+
                                    '</div>'
                                    +'');
            $('.cp').colorpicker();
            getColor();

        });*/


        /*$(document).on('click','.color-remove', function(){

            $(this.parentNode).remove();
            if (isEmpty($('#color-section'))) {

            $("#color-section").append(''+
                                    '<div class="color-area">'+
                                        '<span class="remove color-remove"><i class="fas fa-times"></i></span>'+
                                            '<div class="input-group colorpicker-component cp">'+
                                                '<input type="text" value="#000000" class="input-field cp tcolor"/>'+
                                                '<span class="input-group-addon"><i></i></span>'+
                                            '</div>'+
                                    '</div>'
                                    +'');
            $('.cp').colorpicker();
            }

            getColor();


        });*/

        // Color Section Ends


        // Tsize Section


        /*function getSize(){

        if($('.tsize').length > 0)
          {
            tsize = $(".tsize").map(function() {
              return $(this).val().replace(/,/g, '');
          }).get();
        }
        tsizeText = '';
        tsize.forEach(getSizeText);

        }

        function getSizeText(item, index){
            tsizeText += `<option value="${item}">${item}</option>`;
            $('.size-name').html(tsizeText);
        }

        function getSize1(){

        if($('.tsize').length > 0)
          {
            tsize = $(".tsize").map(function() {
              return $(this).val().replace(/,/g, '');
          }).get();
        }
        tsizeText = '';
        tsize.forEach(getSizeText1);

        }

        function getSizeText1(item, index){
            tsizeText += `<option value="${item}">${item}</option>`;
        }*/


        /* $(document).on('change','.tsize', function(){
             getSize();
         });

         $("#tsize-btn").on('click', function(){

         $("#tsize-section").append(
                                     '<div class="tsize-area">'+
                                         '<span class="remove tsize-remove"><i class="fas fa-times"></i></span>'+
                                         '<input  type="text" class="input-field tsize" name="size_all[]" placeholder="{{ __("Enter Product Size") }}"  required="">'+
                                '</div>'
                            );

                            getSize();

    });*/


        /*$(document).on('click','.tsize-remove', function(){

        $(this.parentNode).remove();
        if (isEmpty($('#tsize-section'))) {

        $("#tsize-section").append(
                                    '<div class="tsize-area">'+
                                        '<span class="remove tsize-remove"><i class="fas fa-times"></i></span>'+
                                        '<input  type="text" class="input-field tsize" placeholder="{{ __("Enter Product Size") }}"  required="">'+
                                '</div>'
                                );

    }

    getSize();

    });*/

        // Tsize Section Ends


        /*// Feature Section

        $("#feature-btn").on('click', function(){

            $("#feature-section").append(''+
                                    '<div class="feature-area">'+
                                        '<span class="remove feature-remove"><i class="fas fa-times"></i></span>'+
                                            '<div  class="row">'+
                                                '<div class="col-lg-6">'+
                                                    '<input type="text" name="features[]" class="input-field" placeholder="{{ __("Enter Your Keyword") }}">'+
                                            '</div>'+
                                            '<div class="col-lg-6">'+
                                                '<div class="input-group colorpicker-component cp">'+
                                                    '<input type="text" name="colors[]" value="#000000" class="input-field cp"/>'+
                                                    '<span class="input-group-addon"><i></i></span>'+
                                                '</div>'+
                                            '</div>'+
                                        '</div>'+
                                '</div>'
                                +'');
        $('.cp').colorpicker();
    });
        */

        // Feature Section Ends
        /*// Type Check

        $('#type_check').on('change',function(){
            var val = $(this).val();
            if(val == 1) {
            $('.row.file').css('display','flex');
            $('.row.file').find('input[type=file]').prop('required',true);
            $('.row.link').find('textarea').val('').prop('required',false);
            $('.row.link').hide();
            }
            else {
            $('.row.file').hide();
            $('.row.link').css('display','flex');
            $('.row.file').find('input[type=file]').prop('required',false);
            $('.row.link').find('textarea').prop('required',true);
            }

        });

        // Type Check Ends*/


    })(jQuery);


</script>
