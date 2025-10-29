@extends('layouts.load')
@section('content')

	<div class="content-area">
		<div class="add-product-content1">
			<div class="">
				<div class="col-lg-12">
					<div class="product-description">
						<div class="body-area">
						@include('alerts.admin.form-error')
						<form id="geniusformdata" action="{{ route('admin-user-edit',$data->id) }}" method="POST" enctype="multipart/form-data">
							{{csrf_field()}}
							<div class="row">
								<div class="name-wrapper">
									<div class="left-area">
											<h4 class="heading">{{ __("Name") }} *</h4>
									</div>
								</div>
								<div class="input-wrapper">
									<input type="text" class="input-field" name="name" placeholder="{{ __("User Name") }}" value="{{$data->name}}">
								</div>
							</div>
							<span id="name_add"></span>

							<div class="row">
								<div class="name-wrapper">
									<div class="left-area">
											<h4 class="heading">{{ __("Email") }} *</h4>
									</div>
								</div>
								<div class="input-wrapper">
									<input type="email" class="input-field" name="email" placeholder="{{ __("Email Address") }}" value="{{$data->email}}">
								</div>
							</div>
							<span id="email_add"></span>

							<div class="row">
								<div class="name-wrapper">
									<div class="left-area">
											<h4 class="heading">{{ __("Date of Birth") }} *</h4>
									</div>
								</div>
								<div class="input-wrapper">
									<input id="localizatedata8" type="text" max="{{$carb}}"class="input-field" name="date" placeholder="{{ __("Date") }}"  value="@if($data->date){{\Carbon\Carbon::parse( $data->date)->format('m/d/Y')}}@endif">
								</div>
							</div>
							<span id="date_add"></span>

							<div class="row">
								<div class="name-wrapper">
									<div class="left-area">
											<h4 class="heading">{{ __("Phone") }} *</h4>
									</div>
								</div>
								<div class="input-wrapper">
									<div class="d-flex phone-input-container">
										<div style="display: flex;align-items: center;margin-left:20px;">
											<img src="https://img5.goodfon.ru/wallpaper/nbig/6/5f/russian-flag-russian-flag-russia-flag-of-russia.jpg" alt="" style="width:24px;height:17px;">
										</div>
										<input type="tel" class="" maxlength="10" minlength="10" name="phone" placeholder="{{ __("Phone Number") }}"  value="{{$data->phone}}" style="border:0px;padding-left: 8px;padding-top: 10px;">
									</div>
								</div>
							</div>
							<span id="phone_add"></span>

							<div class="row">
								<div class="name-wrapper">
									<div class="left-area">
											<h4 class="heading">{{ __("Address") }} *</h4>
									</div>
								</div>
								<div class="input-wrapper">
									<input type="text" class="input-field" name="address" placeholder="{{ __("Address") }}"  value="{{$data->address}}">
								</div>
							</div>
							<span id="address_add"></span>

							<div class="row d-none">
								<div class="name-wrapper">
									<div class="left-area">
											<h4 class="heading">{{ __("City") }} *</h4>
									</div>
								</div>
								<div class="input-wrapper">
									<input type="text" disabled class="input-field" name="city" placeholder="{{ __('City') }}" value="{{$data->city != null ? $data->city : __('Moscow')  }}">
								</div>
							</div>
							<span id="city_add" class="d-none"></span>

							<div class="row">
								<div class="name-wrapper">
									<div class="left-area">
											<h4 class="heading">{{ __('Mkad') }} * </h4>
									</div>
								</div>
								<div class="input-wrapper">
									<select class="input-field" name="mkad" placeholder="{{ __('Mkad') }}">
										<option {{$data->mkad==0?'selected':''}} value="0">{{ __('Mkad') }}</option>
										<option {{$data->mkad==1?'selected':''}} value="1">{{ __('No Mkad') }}</option>
									</select>
								</div>
							</div>

							<div class="row">
								<div class="name-wrapper">
									<div class="left-area">
											<h4 class="heading">{{__('Password')}} *</h4>
									</div>
								</div>
								<div class="input-wrapper">
									<input type="password" class="input-field" name="password" placeholder="{{__('Enter Password')}}" value="">
								</div>
							</div>


							<div class="row justify-content-center">
								<div class="">
								<div class="left-area">

								</div>
								</div>
								<div class="">
								<button class="addProductSubmit-btn" type="submit">{{ __("Save") }}</button>
								</div>
							</div>

						</form>


						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
    <script src="https://code.jquery.com/ui/1.11.3/jquery-ui.js"></script>
    <script src="https://rawgit.com/jquery/jquery-ui/master/ui/i18n/datepicker-ru.js"></script>
    <script>
        $(function(){
            $("#localizatedata8").datepicker({
                monthNames : ['Январь','Февраль','Март','Апрель','Май','Июнь','Июль','Август','Сентябрь','Октябрь','Ноябрь','Декабрь'],
                dayNamesMin : ['Вс','Пн','Вт','Ср','Чт','Пт','Сб'],
                format : 'Y/m/d',
                changeYear: true,
                // maxDate: '+0D',
                // minDate: new Date(Number(minDate[0]), Number(minDate[1]-1), Number(minDate[2]) ),
                keydown: false
            });

        });
    </script>

@endsection
