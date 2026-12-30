@extends('admin.layouts.admin')
@section('content')
<div style="margin-bottom: 10px;" class="row">
    <div class="col-lg-12">
        <a class="btn btn-success" href="{{ route("admin.gallery.create") }}">
            {{ trans('global.add') }} {{ trans('cruds.gallery.title_singular') }}
        </a>
    </div>
</div>
<div class="card">
    <div class="card-header">
        {{ trans('cruds.gallery.title_singular') }} {{ trans('global.list') }}
        <div class="float-right">
            <div class="btn-group" role="group" aria-label="Toolbar button groups">
                <div class="btn-group" role="group">
                    <button id="btnGroupToolbar" type="button" class="btn btn-secondary dropdown-toggle btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-cog"></i>
                    </button>
                    <div class="dropdown-menu" aria-labelledby="btnGroupToolbar">
                        
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class=" table table-bordered table-striped table-hover datatable datatable-gallery">
                <div id="search-box">
                    Search: <input type="text" id="search-filter" galleryholder="search ">
                </div>
                <thead>
                    <tr>
                        <th width="10">

                        </th>
                        <th>
                            {{ trans('cruds.gallery.fields.id') }}
                        </th>
                        <th>
                            {{ trans('cruds.gallery.fields.photo') }}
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
                                <div id="iv">
                                    <a href="{{ asset($gallery->photo ? 'Images/original/'.$gallery->photo : 'vc_gitem_image.png') }}" target="_blank">
                                        <img src="{{ asset($gallery->photo ? 'Images/thumbnail/'.$gallery->photo : 'vc_gitem_image.png') }}"
                                            alt=""
                                            width="100"
                                            height="100">
                                    </a>
                                </div>
                            </td>            
                            <td>
                                <a class="btn btn-xs btn-primary" href="{{ route('admin.gallery.show', $gallery->id) }}">
                                    {{ trans('global.view') }}
                                </a>

                                <a class="btn btn-xs btn-info" href="{{ route('admin.gallery.edit', $gallery->id) }}">
                                    {{ trans('global.edit') }}
                                </a>

                                <form action="{{ route('admin.gallery.destroy', $gallery->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    <input type="submit" class="btn btn-xs btn-danger" value="{{ trans('global.delete') }}">
                                </form>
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
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.gallery.mass_destroy') }}",
    className: 'btn-danger',
    action: function (e, dt, node, config) {
      var ids = $.map(dt.rows({ selected: true }).nodes(), function (entry) {
          return $(entry).data('entry-id')
      });

      if (ids.length === 0) {
        alert('{{ trans('global.datatables.zero_selected') }}')

        return
      }

      if (confirm('{{ trans('global.areYouSure') }}')) {
        $.ajax({
          headers: {'x-csrf-token': _token},
          method: 'POST',
          url: config.url,
          data: { ids: ids, _method: 'DELETE' }})
          .done(function () { location.reload() })
      }
    }
  }
  dtButtons.push(deleteButton)

  $.extend(true, $.fn.dataTable.defaults, {
    order: [[ 1, 'asc' ]],
    pageLength: 100,
  });
  $('.datatable-gallery:not(.ajaxTable)').DataTable({ buttons: dtButtons })
    $('a[data-toggle="tab"]').on('shown.bs.tab', function(e){
        $($.fn.dataTable.tables(true)).DataTable()
            .columns.adjust();
    });
})

$(document).ready(function() {
    var table = $('.datatable-gallery').DataTable();
  		
  //$('#search-date').datepicker({"dateFormat":"yy/mm/dd"});
  $('#search-filter').on('keyup', function(){
    
    table
    .column(2)
    .search(this.value)
    .draw();

  });
  
} );

</script>
<script>
   $('#iv').imageview();
</script>
@endsection