@extends('admin.layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.result.title') }}
    </div>

    <div class="card-body">
        <div class="mb-2">
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.result.fields.id') }}
                        </th>
                        <td>
                            {{ $result->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.result.fields.year') }}
                        </th>
                        <td>
                            {{ $result->year }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.result.fields.file') }}
                        </th>
                        <td>
                            <div id="iv">
                                <a href="{{ url($result->file ? 'Files/'.$result->file:'vc_gitem_image.png') }}" ><img src="{{ url($result->file ? 'Files/'.$result->file:'vc_gitem_image.png') }}" alt="" width="100px" height="100px" /></a>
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
@endsection