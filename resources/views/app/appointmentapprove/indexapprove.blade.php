@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('plugins/jstree/dist/themes/default/style.min.css') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
@endpush

@section('content')

    <!-- Page Content -->
    <div id="app-content">

        <!-- Container fluid -->
        <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <!-- Page header -->
                    <div class="mb-5">
                        <h3 class="">Watikah Pelantikan</h3>
                    </div>
                </div>
            </div>
            <div class="form-container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card card-primary" style="outline: 2px solid lightgray;">
                            <div class="card-header" style="padding-bottom: 2px;">
                                <h6 style="color: white; font-size: 0.9rem;"> SENARAI PENGESAHAN WATIKAH PELANTIKAN</h6>
                            </div>

                            <div class="col-12">
                                <div class="form-group">
                                    <div id="approval-list" class="table-responsive">
                                        <table id="approvalTable" class="table dataTable">
                                            <thead class="table-light">
                                                <tr>
                                                    <th style="width: 2%;">Bil</th>
                                                    <th>Nama</th>
                                                    <th>No. Kad Pengenalan</th>
                                                    <th>Bahagian</th>
                                                    <th>Peranan</th>
                                                    <th>Tarikh Lapor Diri</th>
                                                    <th style="text-align: center;">Tindakan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if($apptApprove->isNotEmpty())
                                                    @php $i = 1; @endphp
                                                    @foreach ($apptApprove as $a)
                                                        <tr>
                                                            <td>{{ $i++ }}</td>
                                                            <td>{{ $a->name }}</td>
                                                            <td>{{ $a->icno }}</td>
                                                            <td>{{ $a->department }}</td>
                                                            <td>{{ $a->role }}</td>
                                                            <td>{{ $a->report_date }}</td>
                                                            <td class="text-center">
                                                                <a href="{{ route('appointment.approval.editApprove', $a->id) }}" class="btn btn-link p-0" style="color: #007bff;">
                                                                    <i class="fas fa-search"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td colspan="7" class="text-center text-muted">
                                                            {{ __('app.no_record_found') }}
                                                        </td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>



                </div>                      
            </div>
</div>
                
@endsection
@push('scripts')
    <script src="{{ asset('plugins/jstree/dist/jstree.min.js') }}"></script>
    <script type="text/javascript">

        $(document).on('input', "input[type=text]", function () {
            $(this).val(function (_, val) {
                return val.toUpperCase();
            });
        });

        $(function () {
            $('#jstree').jstree({
                'checkbox': {
                    keep_selected_style: false,
                    three_state: false,
                    cascade: ''
                },
                plugins: ['checkbox']
            }).on("changed.jstree", function (e, data) {
                if (!data.node) {
                    return;
                }
                var childrenNodes;
                if (data.node.state.selected) {
                    selectNodeAndAllParents($(this).jstree('get_parent', data.node));
                    childrenNodes = $.makeArray($(this).jstree('get_children_dom', data.node));
                    $(this).jstree('select_node', childrenNodes);
                } else {
                    childrenNodes = $.makeArray($tree.jstree('get_children_dom', data.node));
                    $(this).jstree('deselect_node', childrenNodes);
                }
            }).on('ready.jstree', function() { 
                $(this).jstree('open_all');
            });
        });

        function selectNodeAndAllParents(node) {
            var tree = $('#jstree');
            tree.jstree('select_node', node, true);
            var parent = tree.jstree('get_parent', node);
            if (parent) {
                selectNodeAndAllParents(parent);
            }
        };

        var msg = '{{Session::get('alert')}}';
        var exist = '{{Session::has('alert')}}';
        if(exist){
            alert(msg);
        }    

    </script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#approvalTable').DataTable({
                paging: true,
                searching: true,
                ordering: true,
                lengthMenu: [5, 10, 25],
                columnDefs: [
                    { targets: 0, orderable: false }
                ],
                rowCallback: function(row, data, index) {
                    $('td:eq(0)', row).html(index + 1);
                },
                language: {
                    search: "Cari:",
                    lengthMenu: "Papar _MENU_ rekod per halaman",
                    zeroRecords: "Tiada data dijumpai",
                    info: "Paparan _PAGE_ dari _PAGES_",
                    infoEmpty: "Tiada data tersedia",
                    infoFiltered: "(ditapis dari _MAX_ rekod keseluruhan)"
                }
            });
        });
    </script>


@endpush
