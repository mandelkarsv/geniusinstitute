@extends('admin.layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('cruds.gallery.title_singular') }} {{ trans('global.trash_list') }}
        <div class="float-right">
            <a href="{{ route("admin.gallery.index") }}" class="btn btn-secondary mt-1 btn-sm" data-toggle="tooltip" ><i class="fas fa-list"></i> {{ trans('global.list') }}</a>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class=" table table-bordered table-striped table-hover datatable datatable-galleryTrashed">
                <thead>
                    <tr>
                        <th width="10">

                        </th>
                        <th>
                            {{ trans('cruds.gallery.fields.id') }}
                        </th>
                        <th>
                            {{ trans('cruds.gallery.fields.name') }}
                        </th>
                        <th>
                            {{ trans('cruds.gallery.fields.updated_at') }}
                        </th>
                        <th>
                            {{ trans('cruds.gallery.fields.created_by') }}
                        </th>
                        <th>
                            &nbsp;
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($gallerys as $key => $gallery)
                        <tr data-entry-id="{{ $gallery->id }}">
                            <td>

                            </td>
                            <td>
                                {{ $gallery->id ?? '' }}
                            </td>
                            <td>
                                {{ $gallery->name ?? '' }}
                            </td>   
                            <td>
                                {{ $gallery->updated_at->diffForHumans() ?? '' }}
                            </td>
                            <td>
                                {{ $gallery->created_by }}
                            </td>
                            <td>
                                <a class="btn btn-warning btn-sm" href="{{ route('admin.gallery.restore', $gallery->id) }}">
                                    <i class='fas fa-undo'></i> {{ trans('global.restore') }}
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>


    </div>
</div>
@endsection
@section('scripts')
@parent
<script>
    $(function () {
        let dtButtons = $.extend(true, [], $.fn.dataTable.defaults.buttons)
    

    $.extend(true, $.fn.dataTable.defaults, {
        order: [[ 1, 'asc' ]],
        pageLength: 100,
    });
    $('.datatable-galleryTrashed:not(.ajaxTable)').DataTable({ buttons: dtButtons })
    $('a[data-toggle="tab"]').on('shown.bs.tab', function(e){
        $($.fn.dataTable.tables(true)).DataTable()
            .columns.adjust();
    });
})

</script>
@endsection