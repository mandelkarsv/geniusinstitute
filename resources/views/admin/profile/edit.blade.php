

@extends('admin.layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        Update Profile
    </div>

    <div class="card-body">
        <form id="form_validation" method="POST" action="{{ route('admin.profile.store') }}" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="row clearfix">
                <div class="col-sm-4">
                    <div class="form-group {{ $errors->has('name') ? 'has-error' : '' }}">
                        <label for="name">{{ trans('cruds.user.fields.name') }}*</label>
                        <input type="text" id="name" name="name" class="form-control" value="{{ old('name', isset($user) ? $user->name : '') }}"  required>
                        @if($errors->has('name'))
                            <em class="invalid-feedback">
                                {{ $errors->first('name') }}
                            </em>
                        @endif
                        <p class="helper-block">
                            {{ trans('cruds.user.fields.name_helper') }}
                        </p>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group {{ $errors->has('email') ? 'has-error' : '' }}">
                        <label for="name">{{ trans('cruds.user.fields.email') }}*</label>
                        <input type="text" id="email" name="email" class="form-control" value="{{ old('email', isset($user) ? $user->email : '') }}" disabled required>
                        @if($errors->has('email'))
                            <em class="invalid-feedback">
                                {{ $errors->first('email') }}
                            </em>
                        @endif
                        <p class="helper-block">
                            {{ trans('cruds.user.fields.email_helper') }}
                        </p>
                    </div>
                </div>                               

                <div class="col-sm-4">
                    <div class="form-group {{ $errors->has('mobile') ? 'has-error' : '' }}">
                        <label for="name">{{ trans('cruds.profile.fields.mobile') }}*</label>
                        <input type="text" id="mobile" name="mobile" class="form-control" value="{{ old('mobile', isset($user->profiles) ? $user->profiles->mobile : '') }}" required>
                        @if($errors->has('mobile'))
                            <em class="invalid-feedback">
                                {{ $errors->first('mobile') }}
                            </em>
                        @endif
                        <p class="helper-block">
                            {{ trans('cruds.profile.fields.mobile_helper') }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="row clearfix">
                <div class="col-sm-12">
                    <div class="form-group {{ $errors->has('address') ? 'has-error' : '' }}">
                        <label for="name">{{ trans('cruds.profile.fields.address') }}*</label>
                        <textarea  id="address" name="address" class="form-control" required>{{ old('address', isset($user->profiles) ? $user->profiles->address : '') }}</textarea>
                        @if($errors->has('address'))
                            <em class="invalid-feedback">
                                {{ $errors->first('address') }}
                            </em>
                        @endif
                        <p class="helper-block">
                            {{ trans('cruds.profile.fields.address_helper') }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="row clearfix">
                <div class="col-sm-4">
                    <div class="form-group {{ $errors->has('country') ? 'has-error' : '' }}">
                        <label for="name">{{ trans('cruds.profile.fields.country') }}*</label>
                        <input type="text" id="country" name="country" class="form-control" value="{{ old('country', isset($user->profiles) ? $user->profiles->country : '') }}" required>
                        @if($errors->has('country'))
                            <em class="invalid-feedback">
                                {{ $errors->first('country') }}
                            </em>
                        @endif
                        <p class="helper-block">
                            {{ trans('cruds.profile.fields.country_helper') }}
                        </p>
                    </div>
                </div>

                <div class="col-sm-4">
                    <div class="form-group {{ $errors->has('state') ? 'has-error' : '' }}">
                        <label for="name">{{ trans('cruds.profile.fields.state') }}*</label>
                        <input type="text" id="state" name="state" class="form-control" value="{{ old('state', isset($user->profiles) ? $user->profiles->state : '') }}" required>
                        @if($errors->has('state'))
                            <em class="invalid-feedback">
                                {{ $errors->first('state') }}
                            </em>
                        @endif
                        <p class="helper-block">
                            {{ trans('cruds.profile.fields.state_helper') }}
                        </p>
                    </div>
                </div>

                <div class="col-sm-4">
                    <div class="form-group {{ $errors->has('city') ? 'has-error' : '' }}">
                        <label for="name">{{ trans('cruds.profile.fields.city') }}*</label>
                        <input type="text" id="city" name="city" class="form-control" value="{{ old('city', isset($user->profiles) ? $user->profiles->city : '') }}" required>
                        @if($errors->has('city'))
                            <em class="invalid-feedback">
                                {{ $errors->first('city') }}
                            </em>
                        @endif
                        <p class="helper-block">
                            {{ trans('cruds.profile.fields.city_helper') }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="row clearfix">
                <div class="col-sm-6">
                    <div class="form-group {{ $errors->has('pincode') ? 'has-error' : '' }}">
                        <label for="name">{{ trans('cruds.profile.fields.pincode') }}*</label>
                        <input type="text" id="pincode" name="pincode" class="form-control" value="{{ old('pincode', isset($user->profiles) ? $user->profiles->pincode : '') }}" required>
                        @if($errors->has('pincode'))
                            <em class="invalid-feedback">
                                {{ $errors->first('pincode') }}
                            </em>
                        @endif
                        <p class="helper-block">
                            {{ trans('cruds.profile.fields.pincode_helper') }}
                        </p>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="form-group {{ $errors->has('avatar') ? 'has-error' : '' }}">
                        <label for="name">{{ trans('cruds.profile.fields.avatar') }}</label>
                        <div class="input-group mb-3">
                            <input class="form-control" type="text" name="avatar" id="avatar" placeholder="Avatar" required aria-label="Image" aria-describedby="button-image" value="{{ old('avatar', isset($user->profiles) ? $user->profiles->avatar : '') }}">
                            <div class="input-group-append">
                                <button class="btn btn-info" type="button" id="button-image"><i class="fas fa-folder-open"></i> Browse</button>
                            </div>
                        </div>
                        @if($errors->has('avatar'))
                            <em class="invalid-feedback">
                                {{ $errors->first('avatar') }}
                            </em>
                        @endif
                        <p class="helper-block">
                            {{ trans('cruds.profile.fields.avatar_helper') }}
                        </p>
                    </div>
                </div>
            </div>

            <button class="btn btn-primary waves-effect" type="submit">SUBMIT</button>
        </form>
    </div>
</div>
<script>   
    document.addEventListener("DOMContentLoaded", function() {

    document.getElementById('button-image').addEventListener('click', (event) => {
        event.preventDefault();
        window.open('/file-manager/fm-button', 'fm', 'width=800,height=600');
        });
    });

    // set file link
    function fmSetLink($url) {
        document.getElementById('avatar').value = $url;
    }
</script>
@endsection