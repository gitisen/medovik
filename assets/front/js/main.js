(function ($) {
	"use strict";

	$(document).ready(function () {
		//**************************** WISHLIST SECTION ****************************************

		$(".dashboard-sidebar-btn").on("click", function () {
			$("#sidebar, .dashboard-overlay").addClass("active");
		});

		$(".dashboard-overlay, .dashbaord-sidebar-close").on(
			"click",
			function () {
				$("#sidebar, .dashboard-overlay").removeClass("active");
			}
		);

		if (window.matchMedia("(max-width: 767px)").matches) {
			// The viewport is less than 768 pixels wide
			$(".navbar-toggler").on("click", function () {
				$(".navbar-toggler").addClass("active");
			});
		}

		$(document).on("click", ".new", function (e) {
			e.preventDefault();

			if ($(this).data("href")) {
				$.get($(this).data("href"), function (data) {
					if (data[0] == 1) {
						toastr.success(data["success"]);
						$("#wishlist-count").html(data[1]);
						$("#wishlist-count1").html(data[1]);
					} else {

					}
				});
			}
		});

		$("#registerformv").on("submit", function (e) {
			var $this = $(this).parent();
			e.preventDefault();
			$this.find("button.submit-btn").prop("disabled", true);
			$this.find(".alert-info").show();
			$this.find(".alert-info p").html($("#processdata").val());
			$.ajax({
				method: "POST",
				url: $(this).prop("action"),
				data: new FormData(this),
				dataType: "JSON",
				contentType: false,
				cache: false,
				processData: false,
				success: function (data) {
					if (data == 1) {
						window.location.href = '/user/verifiphone';

					} else if (data == 2) {

						$('#vendorCodeSuccessModal').modal('show');

					} else {

						if (data.errors) {
							$this.find(".alert-success").hide();
							$this.find(".alert-info").hide();
							$this.find(".alert-danger").addClass("d-flex");
							$this.find(".alert-danger").show();
							$this.find(".alert-danger ul").html("");

							for (var error in data.errors) {
								if (data.errors[error] == 'The phone must be at least 12 characters.') {
									data.errors[error] = 'Телефон должен быть не менее 10 символов.';
								}
								toastr.error(data.errors[error]);
							}

							$this.find("button.submit-btn").prop("disabled", false);
						} else {
							$this.find(".alert-info").hide();
							$this.find(".alert-danger").hide();
							$this.find(".alert-success").addClass("d-flex");
							$this.find(".alert-success").show();
							$this.find(".alert-success p").html(data);
							$this.find("button.submit-btn").prop("disabled", false);
						}
					}
					// $(".refresh_code").click();
				},
			});
		});

		$('#aboutShareholders').change(function () {
			$('#shareholders').toggle();
			$('.shareholder-label .form-check').toggleClass('space-with-shareholder')
			// if ($(this).is(':checked')) {
			// 	$('#shareholders').show();
			// } else {
			// 	$('#shareholders').hide();
			// }
		});

		$("#registerform").on("submit", function (e) {
			console.log($(this).prop("action"));
			var $this = $(this).parent();
			e.preventDefault();
			$this.find("button.submit-btn").prop("disabled", true);
			$this.find(".alert-info").show();
			$this.find(".alert-info p").html($("#processdata").val());
			$.ajax({
				method: "POST",
				url: $(this).prop("action"),
				data: new FormData(this),
				dataType: "JSON",
				contentType: false,
				cache: false,
				processData: false,
				success: function (data) {
					if (data == 2) {
						$('#vendorCodeSuccessModal').modal('show');
					}
					if (data == 1) {

						window.location = '/user/verifiphone';
					} else {
						if (data.errors) {
							$this.find(".alert-success").hide();
							$this.find(".alert-info").hide();
							$this.find(".alert-danger").addClass("d-flex");
							$this.find(".alert-danger").show();
							$this.find(".alert-danger ul").html("");

							for (var error in data.errors) {

								toastr.error(data.errors[error]);
							}

							// console.log(a);

							$this.find("button.submit-btn").prop("disabled", false);
						} else {
							$this.find(".alert-info").hide();
							$this.find(".alert-danger").hide();
							$this.find(".alert-success").addClass("d-flex");
							$this.find(".alert-success").show();
							$this.find(".alert-success p").html(data);
							$this.find("button.submit-btn").prop("disabled", false);
						}
					}
					$(".refresh_code").click();
				},
			});
		});

		$("#reportform").on("submit", function (e) {
			e.preventDefault();
			$(".gocover").show();
			var $reportform = $(this);
			$reportform.find("button.submit-btn").prop("disabled", true);
			$.ajax({
				method: "POST",
				url: $(this).prop("action"),
				data: new FormData(this),
				dataType: "JSON",
				contentType: false,
				cache: false,
				processData: false,
				success: function (data) {
					if (data.errors) {
						for (var error in data.errors) {
							$reportform.find(".alert-danger").show();
							$reportform
								.find(".alert-danger p")
								.html(data.errors[error]);
						}
					} else {
						$reportform.find("input[type=text],textarea").val("");

						$("#report-modal").modal("hide");
						toastr.success("Отчет успешно отправлен.");
					}

					$(".gocover").hide();
					$reportform.find("button.submit-btn").prop("disabled", false);
				},
			});
		});

		// REPORT FORM ENDS

		$(document).on("change", ".product-attr", function () {
			var total = 0;
			total = getAmount() + getSizePrice();
			total = total.toFixed(2);
			var pos = $("#curr_pos").val();
			var sign = $("#curr_sign").val();
			if (pos == "0") {
				$("#sizeprice").html(sign + total);
			} else {
				$("#sizeprice").html(total + sign);
			}
		});

		// Date Counting
		$("[data-countdown]").each(function () {
			var $this = $(this),
				finalDate = $(this).data("countdown");

			$this.countdown(finalDate, function (event) {
				$this.html(
					event.strftime(
						"<ul><li><span>%D</span><span>Day</span></li> <li><span>%H</span><span>Hour</span></li> <li><span>%M</span><span>Min</span></li> <li><span>%S</span><span>Sec</span></li></ul>"
					)
				);
			});
		});

		function number_format(number, decimals, dec_point, thousands_sep) {
			// Strip all characters but numerical ones.
			number = (number + "").replace(/[^0-9+\-Ee.]/g, "");
			var n = !isFinite(+number) ? 0 : +number,
				prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
				sep = typeof thousands_sep === "undefined" ? "," : thousands_sep,
				dec = typeof dec_point === "undefined" ? "." : dec_point,
				s = "",
				toFixedFix = function (n, prec) {
					var k = Math.pow(10, prec);
					return "" + Math.round(n * k) / k;
				};
			// Fix for IE parseFloat(0.55).toFixed(0) = 0;
			s = (prec ? toFixedFix(n, prec) : "" + Math.round(n)).split(".");
			if (s[0].length > 3) {
				s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
			}
			if ((s[1] || "").length < prec) {
				s[1] = s[1] || "";
				s[1] += new Array(prec - s[1].length + 1).join("0");
			}
			return s.join(dec);
		}

		$(document).on("click", ".favorite-prod", function () {
			var $this = $(this);
			$.get($(this).data("href"), function (data) {
				$this.attr("data-href", "");
				$this.html(data["icon"] + " " + data["text"]);
			});
		});

		$("button.alert-close").on("click", function () {
			$(this).parent().addClass("d-none");
		});

		// MODAL LOGIN FORM
		// LOGIN FORM
		$("#loginform").on("submit", function (e) {
			var $this = $(this).parent();
			e.preventDefault();
			$this.find("button.submit-btn").prop("disabled", true);
			$this.find(".alert-info").show();
			$this.find(".alert-info p").html($("#authdata").val());
			$.ajax({
				method: "POST",
				url: $(this).prop("action"),
				data: new FormData(this),
				dataType: "JSON",
				contentType: false,
				cache: false,
				processData: false,
				success: function (data) {
					console.log(data);
					if (data.errors == 66) {
						window.location = '/user/verifiphone';
					}
					if (data.errors) {
						$this.find(".alert-success").hide();
						$this.find(".alert-info").hide();
						$this.find(".alert-danger").addClass("d-flex");
						$this.find(".alert-danger").show();
						$this.find(".alert-danger ul").html("");
						// let b=[];
						// for (var error in data.errors) {
						// 	b.push(data.errors[error]);
						// }
						// for (let i = 0; i < b.length; i++) {
						// 	if(b[i]=='The phone field is required.'){
						// 		$('#phone_log_vendor').html("");
						// 		$('#phone_log_vendor').append('<div class="alert alert-danger validation d-flex"><p class="text-left">'+ b[i] +'</p> </div>')
						// 	}
						// 	if(b[i]=='The password field is required.'){
						// 		$('#pass_log_vendor').html("");
						// 		$('#pass_log_vendor').append('<div class="alert alert-danger validation d-flex"><p class="text-left">'+ b[i] +'</p> </div>')
						// 	}
						// }
						for (var error in data.errors) {
							toastr.error(data.errors[error]);
						}
					} else {
						$this.find(".alert-info").hide();
						$this.find(".alert-danger").hide();
						$this.find(".alert-success").addClass("d-flex");
						$this.find(".alert-success").show();
						$this.find(".alert-success p").html("Success !");
						if (data == 1) {
							location.reload();
						} else {
							window.location = data;
						}
					}
					$this.find("button.submit-btn").prop("disabled", false);
				},
			});
		});
		// MODAL LOGIN FORM ENDS

		$("#forgotform").on("submit", function (e) {
			e.preventDefault();
			var $this = $(this).parent();
			$this.find("button.submit-btn").prop("disabled", true);
			$this.find(".alert-info").show();
			$this.find(".alert-info p").html($(".authdata").val());
			$.ajax({
				method: "POST",
				url: $(this).prop("action"),
				data: new FormData(this),
				dataType: "JSON",
				contentType: false,
				cache: false,
				processData: false,
				success: function (data) {

					if (data.errors) {


						$this.find(".alert-success").hide();
						$this.find(".alert-info").hide();
						$this.find(".alert-danger").show();
						$this.find(".alert-danger ul").html("");
						for (var error in data.errors) {
							$this.find(".alert-danger p").html(data.errors[error]);
							toastr.error(data.errors[error]);
						}
					}
					else {
						toastr.success("Ссылка для подтверждения успешно отправлена на электронную почту.");

						setTimeout(() => {
							location.reload();
						}, 1000);
					}


					// else {
					// 	$this.find(".alert-info").hide();
					// 	$this.find(".alert-danger").hide();
					// 	$this.find(".alert-success").show();
					// 	$this.find(".alert-success p").html(data);
					// 	$this.find("input[type=email]").val("");
					// }
					// $this.find("button.submit-btn").prop("disabled", false);
				},
			});
		});






		$("#Verifiform111").on("submit", function (e) {
			e.preventDefault();
			var $this = $(this).parent();
			$this.find("button.submit-btn").prop("disabled", true);
			$this.find(".alert-info").show();
			$this.find(".alert-info p").html($(".authdata").val());

			$.ajax({
				method: "POST",
				url: $(this).prop("action"),
				data: new FormData(this),
				dataType: "JSON",
				contentType: false,
				cache: false,
				processData: false,
				success: function (data) {

					// console.log(data.count_submit);
					if (data.errors_code == 1) {
						if (data.count_submit) {
							$('#count_sub').val('');
							$('#count_sub').val(data.count_submit)
						}
						toastr.error("Неправильный номер");
					}
					if (data == 1) {
						window.location = '/user/reset';
					}
					if (data.errors_code == 2) {
						toastr.error("Время аутентификации истекло");
						setInterval(function () {
							window.location = '/user/login';
						}, 2000);
					}
					if (data.errors_code == 4) {
						if (data.count_submit) {
							$('#count_sub').val('');
							$('#count_sub').val(data.count_submit)
						}
						toastr.error("Время аутентификации истекло, срок действия номера истек!");
					}
					if (data.errors_code == 3) {
						toastr.error("number expired");
					}
					if (data.errors_code['phone_code'] == "The phone code field is required.") {
						if (data.count_submit) {
							$('#count_sub').val('');
							$('#count_sub').val(data.count_submit)
						}
						toastr.error("Поле с кодом телефона обязательно.");
					}
					if (data.errors_code['phone_code'] == 'The phone code must be at least 4 characters.') {
						if (data.count_submit) {
							$('#count_sub').val('');
							$('#count_sub').val(data.count_submit)
						}
						toastr.error("Код телефона должен быть не менее 4 символов.");
					}
					if (data.errors_code['phone_code'] == 'The phone code must not be greater than 4 characters.') {
						if (data.count_submit) {
							$('#count_sub').val('');
							$('#count_sub').val(data.count_submit)
						}
						toastr.error("Код телефона не должен быть длиннее 4 символов.");
					}
					$this.find("button.submit-btn").prop("disabled", false);
				},
			});
		});
		$("#Verifiform").on("submit", function (e) {
			e.preventDefault();
			var $this = $(this).parent();
			$this.find("button.submit-btn").prop("disabled", true);
			$this.find(".alert-info").show();
			$this.find(".alert-info p").html($(".authdata").val());

			$.ajax({
				method: "POST",
				url: $(this).prop("action"),
				data: new FormData(this),
				dataType: "JSON",
				contentType: false,
				cache: false,
				processData: false,
				success: function (data) {

					// console.log(data.count_submit);
					if (data.errors_code == 1) {
						if (data.count_submit) {
							$('#count_sub').val('');
							$('#count_sub').val(data.count_submit)
						}
						toastr.error("Неправильный номер");
					}
					if (data.success == 1) {
						if (data.is_vendor) {
							$('#vendorCodeSuccessModal modal-body').text(data.message);
							$('#vendorCodeSuccessModal').modal('show');
						} else {
							window.location = '/user/dashboard';
						}
					}
					if (data.errors_code == 2) {
						toastr.error("Время аутентификации истекло");
						setInterval(function () {
							window.location = '/user/register';
						}, 2000);
					}
					if (data.errors_code == 4) {
						if (data.count_submit) {
							$('#count_sub').val('');
							$('#count_sub').val(data.count_submit)
						}
						toastr.error("Время аутентификации истекло, срок действия номера истек!");
					}
					if (data.errors_code == 3) {
						toastr.error("number expired");
					}
					if (data.errors_code['phone_code'] == "The phone code field is required.") {
						if (data.count_submit) {
							$('#count_sub').val('');
							$('#count_sub').val(data.count_submit)
						}
						toastr.error("Поле с кодом телефона обязательно.");
					}
					if (data.errors_code['phone_code'] == 'The phone code must be at least 4 characters.') {
						if (data.count_submit) {
							$('#count_sub').val('');
							$('#count_sub').val(data.count_submit)
						}
						toastr.error("Код телефона должен быть не менее 4 символов.");
					}
					if (data.errors_code['phone_code'] == 'The phone code must not be greater than 4 characters.') {
						if (data.count_submit) {
							$('#count_sub').val('');
							$('#count_sub').val(data.count_submit)
						}
						toastr.error("Код телефона не должен быть длиннее 4 символов.");
					}
					$this.find("button.submit-btn").prop("disabled", false);
				},
			});
		});

		$("#category_select").on("change", function () {
			var val = $(this).val();
			$("#category_id").val(val);
			$("#searchForm").attr(
				"action",
				mainurl + "/category/" + $(this).val()
			);
		});

		// Catalog Search Options Ends

		// Auto Complete Section
		$("#prod_name2").on("keyup", function () {
			var search = encodeURIComponent($(this).val());
			if (search == "") {
				$(".autocomplete2").hide();
			} else {
				$(".autocomplete2").show();
				$("#myInputautocomplete-list2").load(
					mainurl + "/autosearch/product/" + search
				);
			}
		});
		// Auto Complete Section Ends
		$("#prod_name").on("keyup", function () {
			var search = encodeURIComponent($(this).val());
			if (search == "") {
				$(".autocomplete").hide();
			} else {
				$(".autocomplete").show();
				$("#myInputautocomplete-list").load(
					mainurl + "/autosearch/product/" + search
				);
			}
		});

		$(document).on("click", ".add-cart", function (e) {
			e.preventDefault();

			$.get($(this).data("href"), function (data) {
				if (data == 'vendor') {
					toastr.error("Вам нужно закрыть заказ у одного поставщика, затем заказать у другого.");
				}
				else if (data == "digital") {
					toastr.error(lang.cart_already);
				} else if (data[0] == 0) {
					toastr.error(lang.cart_out);
				} else {
					$("#cart-count").html(data[0]);
					$("#cart-count1").html(data[0]);
					$("#total-cost").html(data[1]);
					$(".cart-popup").load(mainurl + "/carts/view");

					toastr.success(lang.cart_success);
				}
			});
			return false;
		});

		$(document).on("click", ".wishlist-remove", function (e) {
			e.preventDefault();
			$(this).parent().parent().parent().remove();
			$.get($(this).data("href"), function (data) {
				$("#wishlist-count").html(data[1]);
				$("#wishlist-count1").html(data[1]);
				toastr.success(data["success"]);
				$("table").load(mainurl + "/wishlists");
			});
		});

		// CART OUT OF STOCK

		$(document).on("click", ".cart-out-of-stock", function () {
			return false;
		});

		$(document).on("click", ".affilate-btn", function (e) {
			e.preventDefault();
			window.location = $(this).data("href");
		});

		$(".subscribeform").on("submit", function (e) {
			var $this = $(this);
			e.preventDefault();
			$this.find("input").prop("readonly", true);
			$this.find("button").prop("disabled", true);
			$("#sub-btn").prop("disabled", true);
			$.ajax({
				method: "POST",
				url: $(this).prop("action"),
				data: new FormData(this),
				contentType: false,
				cache: false,
				processData: false,
				success: function (data) {
					if (data.errors) {
						for (var error in data.errors) {
							toastr.error(data.errors[error]);
						}
					} else {
						toastr.success(data);
						$this.find("input[name=email]").val("");
					}
					$this.find("input").prop("readonly", false);
					$this.find("button").prop("disabled", false);
				},
			});
		});

		// CART REMOVE

		// $(document).on("click", ".cart-remove", function (e) {

		// 	var $selector = $(this).data("class");
		// 	$("." + $selector).hide();
		// 	$.get($(this).data("href"), function (data) {
		// 		if (data[0] == 0) {

		// 			$("#cart-count").html(data[0]);
		// 			$("#cart-count1").html(data[0]);
		// 			$(".cart-table").html(
		// 				'<h3 class="mt-1 pl-3 text-center">' +
		// 				lang.cart_empty +
		// 				"</h3>"
		// 			);
		// 			$(".cart-popup").html(
		// 				'<ul class="empty-list">\n' +
		// 				'            <li>\n' +
		// 				'                <h4 class="text-center">' + lang.cart_empty + "</h4></li></ul>" +
		// 				'<div class="cart-footer"> ' +
		// 				'<a href="#" class="btn-var--1" style="margin-bottom: 12px;">Купить сейчас</a>' +
		// 				'<a href="#" class="btn-var--1" >Перейти в Корзину</a>' +
		// 				'</div>'
		// 			);
		// 			$(".cartpage .col-xl-4").html("");
		// 			$("#total-cost").html(data[1]);
		// 		} else {
		// 			$("#cart-count").html(data[1]);
		// 			$("#cart-count1").html(data[1]);

		// 			$(".cart-popup").load(mainurl + "/carts/view");
		// 			$(".cartpage").load(mainurl + "/view");

		// 			var currentURL = window.location.href;

		// 			if (currentURL == mainurl + "/carts") {
		// 				$(".full-row").load(mainurl + "/carts");
		// 			}

		// 			$(".cart-quantity").html(data[1]);
		// 			$(".cart-total").html(data[0]);
		// 			$("#total-cost").html(data[0]);
		// 			$(".coupon-total").val(data[0]);
		// 			$(".main-total").html(data[3]);
		// 		}

		// 		if ((typeof data[1]) != 'number') {
		// 			location.reload()
		// 		}
		// 		setTimeout(function () {
		// 			let datapickers = $('.product-delivery-date');
		// 			for (let i = 0; i < datapickers.length; i++) {
		// 				let minD = $('#localizatedata-' + i).attr('minDate');
		// 				let minDate = (minD.split('-'))

		// 				$("#localizatedata-" + i).datepicker({
		// 					monthNames: ['Январь', 'Февраль', 'Март', 'Апрель', 'Май', 'Июнь', 'Июль', 'Август', 'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь'],
		// 					dayNamesMin: ['Вс', 'Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб'],
		// 					format: 'Y-m-d',
		// 					changeYear: true,
		// 					// maxDate: '+0D',
		// 					minDate: new Date(Number(minDate[0]), Number(minDate[1] - 1), Number(minDate[2])),
		// 					keydown: false,

		// 				});
		// 			}
		// 		}, 500)

		// 	});
		// });

		// remove from cart or open confirmation modal
		$(document).on("click", ".cart-remove", function (e) {
			$(".removeItemModal__remove").attr("data-href", $(this).data("href"));
			$(".removeItemModal__remove").attr("data-class", $(this).data("class"));
		});

		// remove from cart on confirmation modal
		$(".removeItemModal__remove").on("click", function (e) {
			e.stopPropagation();
			removeProduct($(this).attr("data-class"), $(this).attr("data-href"));
		});

		// Function to remove product from cart
		function removeProduct(selector, href) {
			$("." + selector).hide();
			$.get(href, function (data) {
				if (data[0] == 0) {
	
					$("#cart-count").html(data[0]);
					$("#cart-count1").html(data[0]);
					$(".cart-table").html(
						'<h3 class="mt-1 pl-3 text-center">' +
						lang.cart_empty +
						"</h3>"
					);
					$(".cart-popup").html(
						'<ul class="empty-list">\n' +
						'            <li>\n' +
						'                <h4 class="text-center">' + lang.cart_empty + "</h4></li></ul>" +
						'<div class="cart-footer"> ' +
						'<a href="#" class="btn-var--1" style="margin-bottom: 12px;">Купить сейчас</a>' +
						'<a href="#" class="btn-var--1" >Перейти в Корзину</a>' +
						'</div>'
					);
					$(".cartpage .col-xl-4").html("");
					$("#total-cost").html(data[1]);
				} else {
					$("#cart-count").html(data[1]);
					$("#cart-count1").html(data[1]);
	
					$(".cart-popup").load(mainurl + "/carts/view");
					$(".cartpage").load(mainurl + "/view");
	
					var currentURL = window.location.href;
	
					if (currentURL == mainurl + "/carts") {
						// $(".full-row").load(mainurl + "/carts");
					}
	
					$(".cart-quantity").html(data[1]);
					$(".cart-total").html(data[0]);
					$("#total-cost").html(data[0]);
					$(".coupon-total").val(data[0]);
					$(".main-total").html(data[3]);
				}
	
				if ((typeof data[1]) != 'number') {
					location.reload()
				}
				setTimeout(function () {
					let datapickers = $('.product-delivery-date');
					for (let i = 0; i < datapickers.length; i++) {
						let minD = $('#localizatedata-' + i).attr('minDate');
						let minDate = (minD.split('-'))
	
						$("#localizatedata-" + i).datepicker({
							monthNames: ['Январь', 'Февраль', 'Март', 'Апрель', 'Май', 'Июнь', 'Июль', 'Август', 'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь'],
							dayNamesMin: ['Вс', 'Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб'],
							format: 'Y-m-d',
							changeYear: true,
							// maxDate: '+0D',
							minDate: new Date(Number(minDate[0]), Number(minDate[1] - 1), Number(minDate[2])),
							keydown: false,
	
						});
					}
				}, 500)
	
			});
		}

		// Initialization
		var sizes = "";
		var size_qty =
			$(".product-color .color-list li.active").length > 0
				? parseFloat(
					$(".product-color .color-list li.active")
						.find(".size_qty")
						.val()
				)
				: "";
		var size_price = "";
		var size_key = "";
		var colors = "";
		var total = "";
		var stock = $("#stock").val();
		var keys = "";
		var values = "";
		var prices = "";

		// Product Details Product Size Active Js Code
		// Product Details Product Size Active Js Code
		$(document).on("click", ".product-size .siz-list .box", function () {
			var parent = $(this).parent();
			sizes = $(this).find("input.size").val();
			size_key = $(this).find("input.size_key").val();
			$(".product-size .siz-list li").removeClass("active");
			parent.addClass("active");
			$(".qttotal").val("1");
			if ($(this).parent().parent().parent().attr("data-key") != "false") {
				$(".product-color .color-list li").removeClass("show-colors");
				var size_color = $(
					".product-color .color-list li." + parent.data("key")
				);
				size_color.addClass("show-colors").first().addClass("active");
				colors = size_color.find("span.box").data("color");
				size_qty = size_color.find(".size_qty").val();
				size_price = size_color.find(".size_price").val();
				size_key = size_color.find(".size_key").val();
				sizes = size_color.find(".size").val();
				total = getAmount() + parseFloat(size_price);
				total = total.toFixed(2);
				stock = size_qty;
				total = number_format(
					total,
					2,
					gs.decimal_separator,
					gs.thousand_separator
				);
				var pos = $("#curr_pos").val();
				var sign = $("#curr_sign").val();
				if (pos == "0") {
					$("#sizeprice").html(sign + total);
				} else {
					$("#sizeprice").html(total + sign);
				}
			}
		});

		function getSizePrice() {
			var total = 0;
			if ($(".product-color .color-list li.active").length > 0) {
				total = parseFloat(
					$(".product-color .color-list li.active")
						.find(".size_price")
						.val()
				);
			}
			return total;
		}

		function getAmount() {
			var total = 0;
			var value = parseFloat($("#product_price").val());
			var datas = $(".product-attr:checked")
				.map(function () {
					return $(this).data("price");
				})
				.get();

			var data;
			for (data in datas) {
				total += parseFloat(datas[data]);
			}
			total += value;
			return total;
		}

		// Product Details Product Color Active Js Code
		$(document).on("click", ".product-color .color-list .box", function () {
			$(".qttotal").val("1");
			colors = $(this).data("color");

			var parent = $(this).parent();
			$(".product-color .color-list li").removeClass("active");
			parent.addClass("active");

			if ($(this).parent().parent().parent().attr("data-key") != "false") {
				size_qty = $(this).find(".size_qty").val();
				size_price = $(this).find(".size_price").val();
				size_key = $(this).find(".size_key").val();
				sizes = $(this).find(".size").val();

				total = getAmount() + parseFloat(size_price);
				total = total.toFixed(2);
				stock = size_qty;

				total = number_format(
					total,
					2,
					gs.decimal_separator,
					gs.thousand_separator
				);

				var pos = $("#curr_pos").val();
				var sign = $("#curr_sign").val();
				if (pos == "0") {
					$("#sizeprice").html(sign + total);
				} else {
					$("#sizeprice").html(total + sign);
				}
			}
		});

		$(document).on('click', '.open_categories', function (event) {
			console.log('here')
			event.stopPropagation();
			event.preventDefault();
			//$('.product-categories').css('display', 'block');
			$(this).next("ul").toggleClass("open");


		})

		$(document).on("click", ".compare", function (e) {
			e.preventDefault();
			$.get($(this).data("href"), function (data) {
				$("#compare-count").html(data[1]);
				$("#compare-count1").html(data[1]);
				if (data[0] == 0) {
					toastr.success(data["success"]);
				} else {
					toastr.error(data["error"]);
				}
			});
		});

		// COMMENT FORM

		$(document).on("submit", "#comment-form", function (e) {
			e.preventDefault();
			$("#comment-form button[type=submit]").prop("disabled", true);
			$.ajax({
				method: "POST",
				url: $(this).prop("action"),
				data: new FormData(this),
				contentType: false,
				cache: false,
				processData: false,
				success: function (data) {
					$("#comment-form textarea").val("");
					$(".all-comment").prepend(data);

					$("#comment-form button[type=submit]").prop("disabled", false);
				},
			});
		});

		// COMMENT DELETE
		$(document).on("click", ".comment-delete", function () {
			var count = parseInt($("#comment_count").html());
			count--;
			$("#comment_count").html(count);
			$(this).parent().parent().parent().parent().parent().remove();
			$.get($(this).data("href"));
		});
		// COMMENT DELETE ENDS

		// COMMENT REPLY
		$(document).on("click", ".reply", function () {
			$(this)
				.parent()
				.parent()
				.parent()
				.parent()
				.parent()
				.show()
				.find(".reply-reply-area")
				.removeClass("d-none");
			$(this)
				.parent()
				.parent()
				.parent()
				.parent()
				.parent()
				.show()
				.find(".reply-reply-area .reply-form textarea")
				.focus();
		});
		// COMMENT REPLY ENDS

		// REPLY DELETE
		$(document).on("click", ".reply-delete", function () {
			$(this).parent().parent().parent().parent().remove();
			$.get($(this).data("href"));
		});
		// REPLY DELETE ENDS

		// View Replies
		$(document).on("click", ".view-reply", function () {
			$(this)
				.parent()
				.parent()
				.parent()
				.parent()
				.siblings(".replay-review")
				.toggleClass("d-none");
		});

		$(".cmn-rmv").on("click", function () {
			$(this).parent().parent().addClass("d-none");
		});

		// CANCEL CLICK ENDS

		// COMMENT FORM ENDS
		$(document).on("click", "#addcrt", function () {
			var qty = $(".qttotal").val() ? $(".qttotal").val() : 1;
			var pid = $("#product_id").val();
			var date = $(".date").val();


			if ($(".product-attr").length > 0) {
				values = $(".product-attr:checked")
					.map(function () {
						return $(this).val();
					})
					.get();

				keys = $(".product-attr:checked")
					.map(function () {
						return $(this).data("key");
					})
					.get();

				prices = $(".product-attr:checked")
					.map(function () {
						return $(this).data("price");
					})
					.get();

				if (!isNaN(size_qty)) {
					if (size_qty == "0") {
						toastr.error(lang.cart_out);
						return false;
					}
				} else {
					size_qty = null;
				}
			}

			$.ajax({
				type: "GET",
				url: mainurl + "/addnumcart",
				data: {
					id: pid,
					qty: qty,
					size: sizes,
					color: colors,
					size_qty: size_qty,
					size_price: size_price,
					size_key: size_key,
					keys: keys,
					values: values,
					prices: prices,
					date: date
				},
				success: function (data) {
					if (data == 'ashot') {
						toastr.error("max count");
					}
					else if (data == 'vendor') {
						toastr.error("Вам нужно закрыть заказ у одного поставщика, затем заказать у другого.");
					}
					else if (data == 'vendor-stopped') {
						// console.log(data);
						toastr.error("Онлайн продажи в данной кондитерской приостановлены.");
					}
					else if (data == 'ashott') {
						// console.log(data);
						toastr.error("продукт удален.");
					}
					else if (data == "digital") {
						toastr.error("Уже добавлено в корзину.");
					} else if (data == 0) {
						toastr.error("Распродано");
					} else if (data[3]) {
						toastr.error(lang.minimum_qty_error + " " + data[4]);
					} else {
						$("#cart-count").html(data[0]);
						$("#cart-count1").html(data[0]);
						$(".cart-popup").load(mainurl + "/carts/view");
						$("#cart-items").load(mainurl + "/carts/view");
						toastr.success("Успешно добавлено в корзину");
					}
				},
			});
		});

		$(document).on("click", "#qaddcrt", function () {
			var qty = $(".qttotal").val();
			var pid = $("#product_id").val();
			var date = $(".date").val();


			if ($(".product-attr").length > 0) {
				values = $(".product-attr:checked")
					.map(function () {
						return $(this).val();
					})
					.get();

				keys = $(".product-attr:checked")
					.map(function () {
						return $(this).data("key");
					})
					.get();

				prices = $(".product-attr:checked")
					.map(function () {
						return $(this).data("price");
					})
					.get();

			}

			window.location =
				mainurl +
				"/addtonumcart?id=" +
				pid +
				"&qty=" +
				qty +
				"&size=" +
				sizes +
				"&color=" +
				colors.substring(1, colors.length) +
				"&size_qty=" +
				size_qty +
				"&size_price=" +
				size_price +
				"&size_key=" +
				size_key +
				"&keys=" +
				keys +
				"&values=" +
				values +
				"&date=" +
				date +
				"&prices=" +
				prices;
		});

		// CART ADD BY ONE

		$(document).on("click", ".quantity-up", function () {
			var pid = $(this).parent().parent().parent().find(".prodid").val();

			var itemid = $(this).parent().parent().parent().find(".itemid").val();
			var size_qty = $(this)
				.parent()
				.parent()
				.parent()
				.find(".size_qty")
				.val();

			var size_price = $(this)
				.parent()
				.parent()
				.parent()
				.find(".size_price")
				.val();

			var stck = $("#stock" + itemid).val();
			var qty = parseInt($("#qty" + itemid).val());
			if (stck != "") {
				var stk = parseInt(stck);
				if (qty < stk) {
					qty++;
					$("#qty" + itemid).html(qty);
				}
			} else {
				qty++;
				$("#qty" + itemid).html(qty);
			}
			$.ajax({
				type: "GET",
				url: mainurl + "/addbyone",
				data: {
					id: pid,
					itemid: itemid,
					size_qty: size_qty,
					size_price: size_price,
				},
				success: function (data) {
					$(".gocover").hide();
					if (data == 0) {
						toastr.error(lang.cart_out);
					} else {
						$.get(mainurl + "/carts", function (response) {
							$(".load_cart").html(response);
						});
					}
				},
			});
		});

		// CART REDUCE BY ONE

		// Product Add Qty
		$(document).on("click", ".qtplus", function () {
			var el = $(this);
			var $tselector = el.parent().parent().find(".qttotal");
			total = $($tselector).val();
			if (stock != "") {
				var stk = parseInt(stock);
				if (total < stk) {
					total++;
					$($tselector).val(total);
				}
			} else {
				total++;
			}

			$($tselector).val(total);
		});

		// Product Minus Qty
		$(document).on("click", ".qtminus", function () {
			var el = $(this);
			var $tselector = el.parent().parent().find(".qttotal");
			total = $($tselector).val();
			if (total > 1) {
				total--;
			}
			$($tselector).val(total);
		});

		$(".qttotal").keypress(function (e) {
			if (this.value.length == 0 && e.which == 48) {
				return false;
			}
			if (e.which != 8 && e.which != 32) {
				if (isNaN(String.fromCharCode(e.which))) {
					e.preventDefault();
				}
			}
		});

		//**************************** USER FORM SUBMIT SECTION ****************************************
		$(document).on("submit", "#userform1", function (e) {
			e.preventDefault();
			$(".gocover").show();
			// $("button.submit-btn").prop("disabled", true);
			$.ajax({
				method: "POST",
				url: $(this).prop("action"),
				data: new FormData(this),
				contentType: false,
				cache: false,
				processData: false,
				success: function (data) {
					if (data.success) {
						toastr.success(data.message)
						setTimeout(() => {
							location.reload();
						}, 1000);
					}
					console.log(data);
					let rest = [];
					for (var error in data.errors) {
						rest.push(data.errors[error]);
					}
					console.log(rest);
					for (let i = 0; i < rest.length; i++) {
						toastr.error(rest[i]);

					}
				}
			});
		});
		$(document).on("submit", "#userform2", function (e) {
			e.preventDefault();
			$(".gocover").show();
			// $("button.submit-btn").prop("disabled", true);
			$.ajax({
				method: "POST",
				url: $(this).prop("action"),
				data: new FormData(this),
				contentType: false,
				cache: false,
				processData: false,
				success: function (data) {
					if (data.success) {
						toastr.success(data.message)
						setTimeout(() => {
							location.reload();
						}, 1000);
					}
					let rest = [];
					for (var error in data.errors) {
						rest.push(data.errors[error]);
					}
					console.log(rest);
					for (let i = 0; i < rest.length; i++) {
						toastr.error(rest[i]);

					}
				}
			});
		});

		$(document).on("submit", "#userform", function (e) {
			e.preventDefault();
			$(".gocover").show();
			$("button.submit-btn").prop("disabled", true);
			$.ajax({
				method: "POST",
				url: $(this).prop("action"),
				data: new FormData(this),
				contentType: false,
				cache: false,
				processData: false,
				success: function (data) {

					if (data.errors) {
						let rest = [];
						let edit_parent_parent_child = $(this).parent().parent().children();
						for (let i = 0; i < edit_parent_parent_child.length; i++) {
							if ($(edit_parent_parent_child[i]).hasClass('inp222')) {
								$(edit_parent_parent_child[i]).toggleClass('dis_block')
							}
						}
						for (var error in data.errors) {
							rest.push(data.errors[error]);
						}
						for (let i = 0; i < rest.length; i++) {
							toastr.error(rest[i]);
							$('#form_block_btn').click();
							if (rest[i] == 'The cpass field is required.') {
								$('#new_carent_cpass').html("");
								$('#new_carent_cpass').append('<div class="alert alert-danger validation d-flex"><p class="text-left">' + rest[i] + '</p> </div>')
							}

							if (rest[i] == 'The newpass field is required.') {
								$('#new_pass').html("");
								$('#new_pass').append('<div class="alert alert-danger validation d-flex"><p class="text-left">' + rest[i] + '</p> </div>')
							}
							if (rest[i] == 'The renewpass field is required.') {
								$('#conf_new_pass').html("");
								$('#conf_new_pass').append('<div class="alert alert-danger validation d-flex"><p class="text-left">' + rest[i] + '</p> </div>')
							}
							// if(rest[i]=='The postal code field is required.'){

							// 	$('#edit_profile_index').html("");
							// 	$('#edit_profile_index').append('<div class="alert alert-danger validation d-flex"><p class="text-left">'+ rest[i] +'</p> </div>');
							// 	$('#form_block_btn').click();
							// }
							// if(rest[i]=='The address field is required.'){
							// 	$('#edit_profile_address').html("");
							// 	$('#edit_profile_address').append('<div class="alert alert-danger validation d-flex"><p class="text-left">'+ rest[i] +'</p> </div>');
							// 	$('#form_block_btn').click();
							// }
							// if(rest[i]=='The date field is required.'){
							// 	$('#edit_profile_date').html("");
							// 	$('#edit_profile_date').append('<div class="alert alert-danger validation d-flex"><p class="text-left">'+ rest[i] +'</p> </div>');
							// 	$('#form_block_btn').click();
							// }
							// if(rest[i]=='The phone field is required.'){
							// 	$('#edit_profile_phone').html("");
							// 	$('#edit_profile_phone').append('<div class="alert alert-danger validation d-flex"><p class="text-left">'+ rest[i] +'</p> </div>');
							// 	$('#form_block_btn').click();
							// }
							// if(rest[i]=='The email field is required.'){
							// 	$('#edit_profile_email').html("");
							// 	$('#edit_profile_email').append('<div class="alert alert-danger validation d-flex"><p class="text-left">'+ rest[i] +'</p> </div>');
							// 	$('#form_block_btn').click();
							// }
							// if(rest[i]=='The email has already been taken.'){
							// 	$('#edit_profile_email').html("");
							// 	$('#edit_profile_email').append('<div class="alert alert-danger validation d-flex"><p class="text-left">'+ rest[i] +'</p> </div>');
							// 	$('#form_block_btn').click();
							// }
							// if(rest[i]=='The name field is required.'){
							// 	$('#edit_profile_name').html("");
							// 	$('#edit_profile_name').append('<div class="alert alert-danger validation d-flex"><p class="text-left">'+ rest[i] +'</p> </div>');
							// 	$('#form_block_btn').click();
							// }

						}
					} else {
						toastr.success(data);

						setTimeout(function () {
							window.location.href = '/user/dashboard';
						}, 1000);
					}
					$(window).scrollTop(-1);
					$(".gocover").hide();
					$("button.submit-btn").prop("disabled", false);
				},
			});
		});

		$(document).on("click", ".quantity-down", function () {
			var pid = $(this).parent().parent().parent().find(".prodid").val();

			var itemid = $(this).parent().parent().parent().find(".itemid").val();
			var size_qty = $(this)
				.parent()
				.parent()
				.parent()
				.find(".size_qty")
				.val();

			var size_price = $(this)
				.parent()
				.parent()
				.parent()
				.find(".size_price")
				.val();

			var qty = parseInt($("#qty" + itemid).val());

			var minimum_qty = $(this)
				.parent()
				.parent()
				.parent()
				.find(".minimum_qty")
				.val();
			$(".gocover").show();
			if (qty < 1) {
				$("#qty" + itemid).val("1");
				$(".gocover").hide();
				return false;
			} else if (qty < minimum_qty) {
				return false;
			} else {
				$(".gocover").show();

				$("#qty" + itemid).val(qty);
				$.ajax({
					type: "GET",
					url: mainurl + "/reducebyone",
					data: {
						id: pid,
						itemid: itemid,
						size_qty: size_qty,
						size_price: size_price,
					},
					success: function (data) {
						if (data.qty >= 1) {
							$.get(mainurl + "/carts", function (response) {
								$(".load_cart").html(response);
							});
						} else {
							return false;
						}
					},
				});
			}
		});

		$("#coupon-form").on("submit", function () {
			var val = $("#code").val();
			var total = $("#grandtotal").val();
			$.ajax({
				type: "GET",
				url: mainurl + "/carts/coupon",
				data: {
					code: val,
					total: total,
				},
				success: function (data) {
					if (data == 0) {
						toastr.error(lang.no_coupon);
						$("#code").val("");
					} else if (data == 2) {
						toastr.error(lang.already_coupon);
						$("#code").val("");
					} else if (data == 4) {
						toastr.error(lang.enter_coupon);
						$("#code").val("");
					} else {
						$("#coupon_form").toggle();
						$(".main-total").html(data[0]);
						$(".discount").html(data[4]);
						toastr.success(lang.coupon_found);
						$("#code").val("");
					}
				},
			});
			return false;
		});

		//**************************** POPUP BANNER ****************************************

		$(".preload-close").click(function () {
			$(".subscribe-preloader-wrap").hide();
		});

		//**************************** COOKIE ****************************************

		//**************************** COOKIE ENDS ****************************************

		//**************************** POPUP BANNER ENDS ****************************************

		// Coupon code toggle code
		$("#coupon-link").on("click", function () {
			$("#coupon-form,#check-coupon-form").toggle();
		});

		// IMAGE UPLOADING :)

		$(".upload").on("change", function () {
			var imgpath = $(this).parent().parent().parent().prev().find("img");
			var file = $(this);
			readURL(this, imgpath);
		});

		function readURL(input, imgpath) {
			if (input.files && input.files[0]) {
				var reader = new FileReader();
				reader.onload = function (e) {
					imgpath.attr("src", e.target.result);
				};
				reader.readAsDataURL(input.files[0]);
			}
		}
		// IMAGE UPLOADING ENDS :)

		//**************************** MESSAGE FORM SUBMIT SECTION ****************************************

		$(document).on("submit", "#messageform", function (e) {
			e.preventDefault();
			var href = $(this).data("href");
			$(".gocover").show();
			$("button.mybtn1").prop("disabled", true);
			$.ajax({
				method: "POST",
				url: $(this).prop("action"),
				data: new FormData(this),
				contentType: false,
				cache: false,
				processData: false,
				success: function (data) {
					if (data.errors) {
						for (var error in data.errors) {
							toastr.error(data.errors[error]);
						}
					} else {
						toastr.success(data);
						$("#messageform textarea").val("");
						$("#messages").load(href);
					}
					$(".gocover").hide();
					$("button.mybtn1").prop("disabled", false);
				},
			});
		});

		//**************************** MESSAGE FORM SUBMIT SECTION ENDS ****************************************

		//**************************** CONTACT FORM SUBMIT SECTION ****************************************

		// Add + to the phone input if it's empty when clicked

		$("#contact-form").on("submit", function (e) {
			var $this = $(this);
			e.preventDefault();

			$this.find(".gocover").show();
			$this.find(".input-field").prop("readonly", true);
			$this.find("button").prop("disabled", true);
			$.ajax({
				method: "POST",
				url: $(this).prop("action"),
				data: new FormData(this),
				contentType: false,
				cache: false,
				processData: false,
				success: function (data) {
					if (data.errors) {
						for (var error in data.errors) {
							toastr.error(data.errors[error]);
						}
					} else {
						toastr.success(data);
						$this.find(".form-control").val("");
						$(".off-canvas-menu").removeClass("show");
						$(".off-canvas-menu-overlay").removeClass("show");
					}
					$this.find(".gocover").hide();
					$this.find(".input-field").prop("readonly", false);
					$this.find("button").prop("disabled", false);
					$this.find(".refresh_code").trigger("click");
				},
			});
		});

		if (gs.is_cookie == 1) {
			$(".btn-accept").on("click", function () {
				$(".cookie-bar-wrap").removeClass("show");
				$(".cookie-bar-wrap").addClass("hide");
			});
		}

		$(document).on("click", ".add-to-cart-quick", function (e) {
			e.preventDefault();
			window.location = $(this).data("href");
		});

		$(document).on("click", ".stars", function () {
			$(".stars").removeClass("active");
			$(this).addClass("active");
			$("#rating").val($(this).data("val"));
		});

		//  edit starts
		$(document).on("click", ".edit", function () {
			var text = $(this).parent().parent().prev().find("p").html();
			text = $.trim(text);
			$(this)
				.parent()
				.parent()
				.parent()
				.parent()
				.next(".edit-area")
				.find("textarea")
				.val(text);
			$(this)
				.parent()
				.parent()
				.parent()
				.parent()
				.next(".edit-area")
				.toggleClass("d-none");
		});

		//Edit Ends

		// UPDATE
		$(document).on("submit", ".update", function (e) {
			e.preventDefault();
			var btn = $(this).find("button[type=submit]");
			var text = $(this).parent().prev().find(".right-area .comment-body p");
			var $this = $(this).parent();
			btn.prop("disabled", true);
			$.ajax({
				method: "POST",
				url: $(this).prop("action"),
				data: new FormData(this),
				contentType: false,
				cache: false,
				processData: false,
				success: function (data) {
					text.html(data);
					$this.addClass("d-none");
					btn.prop("disabled", false);
				},
			});
		});
		// UPDATE ENDS

		//**************************** CONTACT FORM SUBMIT SECTION ENDS ****************************************

		// Review Submit

		$(document).on("submit", "#reviewform", function (e) {
			var $this = $(this);
			e.preventDefault();
			$(".gocover").show();
			$("#reviewform button[type=submit]").prop("disabled", true);
			$.ajax({
				method: "POST",
				url: $(this).prop("action"),
				data: new FormData(this),
				contentType: false,
				cache: false,
				processData: false,
				success: function (data) {
					if (data.errors) {
						for (var error in data.errors) {
							toastr.error(data.errors[error]);
							$("#reviewform button.mybtn1").eq(0).focus();
						}
					} else {
						toastr.success(data);
						$("#reviewform textarea").eq(0).focus();
						$("#reviewform textarea").val("");
						$("#product-reviews").load($this.data("href"));
						$("#rating-load").load($this.data("side-href"));
					}

					$(".gocover").hide();
					$("#reviewform button[type=submit]").prop("disabled", false);
				},
			});
		});

		//**************************** REVIEW SECTION ENDS ****************************************
		$(document).on("click", ".compare-remove", function () {
			var class_name = $(this).attr("data-class");
			$.get($(this).data("href"), function (data) {
				$("#compare-count").html(data[1]);
				$("#compare-count1").html(data[1]);
				if (data[0] == 0) {
					$("." + class_name).remove();
					toastr.success(data["success"]);
				} else {
					$("h2.title").html(data["error"]);
					$(".compare-page-content-wrap").remove();
					$("." + class_name).remove();
					toastr.success(data["success"]);
				}
			});
		});

		//**************************** COMPARE SECTION ENDS ****************************************

		//**************************** GLOBAL CAPCHA****************************************

		$(".refresh_code").on("click", function () {
			$.get(mainurl + "/contact/refresh_code", function (data, status) {
				$(".codeimg1").attr(
					"src",
					mainurl + "/assets/images/capcha_code.png?time=" + Math.random()
				);
			});
		});

		if ($(".refresh_code").length > 0) {
			$.get(mainurl + "/contact/refresh_code", function (data, status) {
				$(".codeimg1").attr(
					"src",
					mainurl + "/assets/images/capcha_code.png?time=" + Math.random()
				);
			});
		}

		//**************************** GLOBAL CAPCHA ENDS****************************************

		$("#category_select").on("change", function () {
			var val = $(this).val();
			$("#category_id").val(val);
			$("#searchForm").attr(
				"action",
				mainurl + "/category/" + $(this).val()
			);
		});

		// REPLY FORM

		$(document).on("submit", ".reply-form", function (e) {
			e.preventDefault();
			var btn = $(this).find("button[type=submit]");
			btn.prop("disabled", true);
			var $this = $(this).parent();
			var text = $(this).find("textarea");
			$.ajax({
				method: "POST",
				url: $(this).prop("action"),
				data: new FormData(this),
				contentType: false,
				cache: false,
				processData: false,
				success: function (data) {
					$("#comment-form textarea").val("");
					$("button.submit-btn").prop("disabled", false);
					$this.before(data);
					$this.addClass("d-none");
					text.val("");
					btn.prop("disabled", false);
				},
			});
		});


		// REPLY FORM ENDS

		// toggle password input type
		$('.password-control-eye').on('click', function () {
			let inpt = $(this).parent().find('.password-control-input');
			if (inpt.attr('type') === 'password') {
				inpt.attr('type', 'text')
			} else {
				inpt.attr('type', 'password')
			}
			$(this).toggleClass('toggled')
		})
	});
})(jQuery);
