(function($) {
		"use strict";
		
	$(document).ready(function() {


// Drop Down Section

    $('.dropdown-toggle-1').on('click', function(){
       $(this).parent().siblings().find('.dropdown-menu').hide();
       $(this).next('.dropdown-menu').toggle(); 
    });

  $(document).on('click', function(e) 
  {
      var container = $(".dropdown-toggle-1");

      // if the target of the click isn't the container nor a descendant of the container
      if (!container.is(e.target) && container.has(e.target).length === 0) 
      {
          container.next('.dropdown-menu').hide();
      }
  });

  });

// Drop Down Section Ends 

		// Side Bar Area Js
		$('#sidebarCollapse').on('click', function() {
			$('#sidebar').toggleClass('active');
		});
		Waves.init();
		Waves.attach('.wave-effect', ['waves-button']);
		Waves.attach('.wave-effect-float', ['waves-button', 'waves-float']);
		$('.slimescroll-id').slimScroll({
			height: 'auto'
		});
		$("#sidebar a").each(function() {
		  var pageUrl = window.location.href.split(/[?#]/)[0];
			if (this.href == pageUrl) {
				$(this).addClass("active");
				$(this).parent().addClass("active"); // add active to li of the current link
				$(this).parent().parent().prev().addClass("active"); // add active class to an anchor
				$(this).parent().parent().prev().click(); // click the item to make it drop
			}
		});

    // Side Bar Area Js Ends

    // Nice Select Active js
    $('.order-details .order-item-status').niceSelect();
	// $('.order-details .vendor-order-item-status').niceSelect();
    //  Nice Select Ends 
})(jQuery);

$(document).ready(function() {
    // $('.order-details .order-item-status').select2(
	// // 	{
    // //     dropdownCssClass: "order-details"
	// //  }	
	//  );

    
	$(".all-orders .btn-area").find(".col-sm-4").removeClass("col-sm-4");
	$(".main-categories .btn-area").find(".col-sm-4").removeClass("col-sm-4");
	$(".sub-categories .btn-area").find(".col-sm-4").removeClass("col-sm-4");
	$(".child-categories .btn-area").find(".col-sm-4").removeClass("col-sm-4");
	$(".all-products .btn-area").find(".col-sm-4").removeClass("col-sm-4");
	$(".reviews .btn-area").find(".col-sm-4").removeClass("col-sm-4");
	$(".customers .btn-area").find(".col-sm-4").removeClass("col-sm-4");
	$(".content-area .btn-area").find(".col-sm-4").removeClass("col-sm-4");
	$(".vendor-details #example2").parent().css({
		"overflow-x": "auto",
		"overflow-y": "hidden"
	});
	$("#geniustable_head").detach().insertBefore($("#geniustable"));
	$("#geniusformdata .row").find(".col-sm-4").removeClass("col-sm-4");
    $("#example2.products-ordered").parent().addClass("products-ordered-wrapper");

	$(".content-area.add-products .product-name-part .checkbox-wrapper").addClass("custom-control custom-checkbox");
	$(".content-area.add-products .product-name-part .checkbox-wrapper input[type='checkbox']").addClass("custom-control-input");
	$(".content-area.add-products .product-name-part .checkbox-wrapper label").addClass("custom-control-label");

	$(".content-area.add-products .product-name-part ul.list li").addClass("custom-control custom-checkbox");
	$(".content-area.add-products .product-name-part ul.list li input[type='checkbox']").addClass("custom-control-input");
	$(".content-area.add-products .product-name-part ul.list li label").addClass("custom-control-label");
	
	
	


	// Vendor edit product

    $(".product-name-part .price-container span.price-curr").empty();
	$(".option-row .col-2").addClass("only-plus");
	$(".only-plus").empty().removeClass("col-2");
	$(".product-name-part .option-row").find(".col-lg-5").removeClass("col-lg-5").addClass("col-md-6 col-sm-12");
	$(".product-name-part .option-row").find(".col-lg-7").removeClass("col-lg-7").addClass("col-md-6 col-sm-12")
	$(".product-name-part .option-row").css("justify-content", "space-between");
	$(".only-plus").siblings().addClass("price-container-wrapper").removeClass("col-10");
    $(".only-plus").parent(".row").addClass("justify-content-end");

});

// Order Add Product

$(document).ready(function () {

   $(".order-details-submit-wrapper .addProductSubmit-btn").click(function () {
	setTimeout ( function () {
		if($(".order-details-add-praduct").height() > 380) {
			
			 $(".order-details-submit-wrapper .addProductSubmit-btn").parent().hide();
		  } else {
			
			 $(".order-details-submit-wrapper .addProductSubmit-btn").parent().show();
		  }
	} , 450);
	 
   });

   

});


$(document).ready(function () { 
  if ($(".vendor-verificaion-choose-file-button").is(":visible")) {
     $(".vendor-verificaion-choose-file-button").click(function () {
	   $(this).siblings('.file-input-type').click();
	   });

	   $(".file-input-type").change(function() {
		if (this.files && this.files.length > 0) {
		  $(this).siblings('.content-area.vendor-verification .attachment-remove').removeClass('d-none');
		} else {
			$(this).siblings('.content-area.vendor-verification .attachment-remove').addClass('d-none');
		}
	  });  
  }
 
  $(".attachment-btn-wrapper").change(function () {
	if($(this).height() > 60){
		$(this).css("margin-bottom","unset");
	}else{
		$(this).css("margin-bottom", 18);
	}
  })
  });


// NicEdit WYSIWYG editor characters count limit

$(document).ready(function () {
    var len = 3000;    
	$(".nicEdit-main").keydown(function () {
		if($(this).html().length>len){
			var string = $(this).html();
			$(this).html(string.substring(0, len));
			placeCaretAtEnd($(this).get(0));
		}
	});

});

// datatable show enityre select

 $(document).ready(function () { 
	$('select[name="geniustable_length"]').niceSelect();
	$('.nice-select.custom-select-sm.form-control.form-control-sm').click(function () {
		
		$(this).attr('id', function(_, id) {
			return id === 'open' ? '' : 'open';
		  });
		
	});

	$(document).on("mousedown", function(event) {		
        if( !$(event.target).is(".nice-select.custom-select-sm.form-control.form-control-sm#open") && !$(event.target).is(".nice-select.custom-select-sm.form-control.form-control-sm#open span.current") && !$(event.target).is(".nice-select.custom-select-sm.form-control.form-control-sm#open ul.list") && !$(event.target).is(".nice-select.custom-select-sm.form-control.form-control-sm#open ul.list li")) {
            $('.nice-select.custom-select-sm.form-control.form-control-sm#open').click()
        }
    })


    // $('.edit-banner #edit_banner_select_position').select2();

    // $('.edit-banner #create_banner_select_position').select2();

	
 });

$('.btn.btn-secondary.custom-seconday-btn').click(function () {
	$('.modal').hasClass('show').addClass("hambal")
});


// Other pages icon inside image block 

$(document).ready(function () {
	$('.edit-page.add-page #image-upload').on('change', function() {
		if ($('.edit-page.add-page #image-preview').css('background-image') !== '') {
			$(this).siblings('.upload-icon').remove();
		}
	  });
});

$(document).ready(function () {
	$('.edit-page.edit-click #image-upload').on('change', function() {
		if ($('.edit-page.edit-click #image-preview').css('background-image') !== '') {
			$(this).siblings('.upload-icon').remove();
		}
	  });
});


$(window).on('load', function() {
	if ($('.edit-banner.edit #image-preview').css('background-image') !== '') {
		$('.edit-banner.edit #image-upload').siblings('.edit-banner-upload-image-icon-text-wrapper').remove();
	}
  });

$(document).ready(function () {	  
  $('.edit-banner #image-upload').on('change', function () {
    if ($('.edit-banner #image-preview').css('background-image') !== '') {
		$(this).siblings('.edit-banner-upload-image-icon-text-wrapper').remove();
	}
  });
});


// contact page phone input validation

const phoneInput = $('#contact-page-phone');


phoneInput.on('input', function(event) {
  const inputVal = this.value;
  // Allow only plus sign (+) for first character
  if (inputVal.length === 1 && inputVal[0] !== '+') {
    this.value = '+'+inputVal[0];
    return;
  }
  // Allow only digits (0-9) for subsequent characters
  else if (inputVal.length > 1 && (inputVal[0] !== '+' || inputVal.substring(1).match(/[^0-9]/))) {
    this.value = inputVal.substring(0, 1) + inputVal.substring(1).replace(/[^0-9]/g, '');
  }
  // Limit to 11 characters
  else if (inputVal.length >= 11) {
    this.value = inputVal.substring(0, 12);
  }
});


// $(document).ready(function() {
// 	// When the input value changes...
// 	$('.cr-prd-num').on('change', function() {
// 		var inputValue = $(this).val();
// 		if (!isNaN(inputValue)) {
// 			$(this).val(parseFloat(inputValue));
// 		} else {
// 			// If the input value is not numeric, reset the input value to an empty string
// 			$(this).val('');
// 		}
// 	});
// });


$(document).ready(function () {
	$('#upload-doc').click(function() {
		$('#doc-input').trigger('click');
	});

	$('#doc-input').change(function() {
		$('#vendor-upload-doc-form').submit();
	});
});


$(document).ready(function () {
	$('#upload-doc-agreement').click(function() {
		$('#doc-input-agreement').trigger('click');
	});

	$('#doc-input-agreement').change(function() {
		$('#vendor-upload-doc-agreement-form').submit();
	});
});