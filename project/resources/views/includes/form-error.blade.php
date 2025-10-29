
@if(count($errors) > 0)
<div class="validation__">
	<div class="alert alert-danger validation">
	@foreach($errors as $error)
	<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
	<ul class="text-left">
	
		@foreach($error as $item)
		
			
			@if($item ==  'The postal code field is required.')
				<li>{{ __('The postal code field is required.') }}</li>
			@endif
			@if($item ==  'The customer name field is required.')
				<li>{{ __('The customer name field is required.') }}</li>
			@endif
			@if($item ==  'The customer address field is required.')
				<li>{{ __('The customer address field is required.') }}</li>
			@endif
			@if($item ==  'The customer phone field is required.')
				<li>{{ __('The customer phone field is required.') }}</li>
			@endif 
			@if($item ==  'The customer email field is required.')
				<li>{{ __('The customer email field is required.') }}</li>
			@endif 

			<!-- for different address -->
			
			@if($item ==  'The name user field is required.')
				<li>{{ __('The name user of shipping field is required.') }}</li>
			@endif 
			@if($item ==  'The kodhouse field is required.')
				<li>{{ __('The kodhouse of shipping field is required.') }}</li>
			@endif 
			@if($item ==  'The address field is required.')
				<li>{{ __('The address of shipping field is required.') }}</li>
			@endif 
			@if($item ==  'The index field is required.')
				<li>{{ __('The index of shipping field is required.') }}</li>
			@endif 


		@endforeach
	
	</ul>
	@endforeach
</div>
</div>

@endif
