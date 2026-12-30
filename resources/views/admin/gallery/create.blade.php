@extends('admin.layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.create') }} {{ trans('cruds.gallery.title_singular') }}
    </div>

    <div class="card-body">
        <form action="{{ route("admin.gallery.store") }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group {{ $errors->has('photo') ? 'has-error' : '' }}">
                <label for="photo">{{ trans('cruds.gallery.fields.photo') }}</label>

                <div class="custom-file mb-3">
                    <input type="file"
                        class="custom-file-input"
                        id="photo"
                        name="photo[]"
                        multiple>

                    <label class="custom-file-label" for="photo">
                        Choose images
                    </label>
                </div>

                <small id="fileCount" class="text-primary"></small>
                <div id="fileNames" class="mt-2"></div>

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