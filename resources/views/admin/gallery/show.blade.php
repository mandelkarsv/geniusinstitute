@extends('admin.layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.gallery.title') }}
    </div>

    <div class="card-body">
        <div class="mb-2">
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.gallery.fields.id') }}
                        </th>
                        <td>
                            {{ $gallery->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.gallery.fields.photo') }}
                        </th>
                        <td>
                            <div id="iv">
                                <a href="{{ asset($gallery->photo ? 'Images/original/'.$gallery->photo : 'vc_gitem_image.png') }}" target="_blank">
                                    <img src="{{ asset($gallery->photo ? 'Images/thumbnail/'.$gallery->photo : 'vc_gitem_image.png') }}"
                                        alt=""
                                        width="100"
                                        height="100">
                                </a>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
            <a style="margin-top:20px;" class="btn btn-default" href="{{ url()->previous() }}">
                {{ trans('global.back_to_list') }}
            </a>
        </div>

        <nav class="mb-3">
            <div class="nav nav-tabs">

            </div>
        </nav>
        <div class="tab-content">

        </div>
    </div>
</div>
<script>
   $('#iv').imageview();
</script>
@endsection