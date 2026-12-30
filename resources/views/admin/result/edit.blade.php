@extends('admin.layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.result.title_singular') }}
    </div>

    <div class="card-body">
        <form action="{{ route("admin.result.update", [$result->id]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group {{ $errors->has('year') ? 'has-error' : '' }}">
                <label for="year">{{ trans('cruds.result.fields.year') }}*</label>
                <input type="text" id="year" name="year" class="form-control" value="{{ old('year', isset($result) ? $result->year : '') }}" >
                @if($errors->has('year'))
                    <em class="invalid-feedback">
                        {{ $errors->first('year') }}
                    </em>
                @endif
                <p class="helper-block">
                    {{ trans('cruds.result.fields.year_helper') }}
                </p>
            </div>
            <div class="form-group {{ $errors->has('file') ? 'has-error' : '' }}">
                <label for="file">{{ trans('cruds.result.fields.file') }}</label>
                <div class="custom-file mb-3">
                    <input type="file" class="custom-file-input" id="file" name="file">
                    <label class="custom-file-label" for="customFile">Upload file</label>
                </div>
                @if($errors->has('file'))
                    <em class="invalid-feedback">
                        {{ $errors->first('file') }}
                    </em>
                @endif
                <p class="helper-block">
                    {{ trans('cruds.result.fields.file_helper') }}
                </p>
            </div>
            <div>
                <input class="btn btn-danger" type="submit" value="{{ trans('global.save') }}">
            </div>
        </form>


    </div>
</div>
<script>  
    $(".custom-file-input").on("change", function() {
        var fileName = $(this).val().split("\\").pop();
        $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
    });
</script>
@endsection