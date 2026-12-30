@extends('admin.layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.gallery.title_singular') }}
    </div>

    <div class="card-body">
        <form action="{{ route("admin.gallery.update", [$gallery->id]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group {{ $errors->has('photo') ? 'has-error' : '' }}">
                <label for="photo">{{ trans('cruds.gallery.fields.photo') }}</label>

                <div class="custom-file mb-3">
                    <input type="file"
                        class="custom-file-input"
                        id="photo"
                        name="photo">

                    <label class="custom-file-label" id="photoLabel" for="photo">
                        {{ isset($gallery) && $gallery->photo ? basename($gallery->photo) : 'Upload photo' }}
                    </label>
                </div>

                @if($errors->has('photo'))
                    <em class="invalid-feedback">
                        {{ $errors->first('photo') }}
                    </em>
                @endif

                <p class="helper-block">
                    {{ trans('cruds.gallery.fields.photo_helper') }}
                </p>
            </div>
            <div>
                <input class="btn btn-danger" type="submit" value="{{ trans('global.save') }}">
            </div>
        </form>
    </div>
</div>
<script>   
    $('#photo').on('change', function () {

        var fileNames = [];

        $.each(this.files, function(index, file) {
            fileNames.push(file.name);
        });

        $(this).next('.custom-file-label').html(fileNames.join(', '));
    });
</script>
@endsection