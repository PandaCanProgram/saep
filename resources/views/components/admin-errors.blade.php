@if($errors->any())
    <div class="admin-alert admin-alert-error" role="alert" tabindex="-1" data-form-errors>
        <strong>Please check the highlighted details.</strong>
        <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif
