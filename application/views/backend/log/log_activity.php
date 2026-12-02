<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"><?= $title; ?></h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">SPPIRT</a></li>
                        <li class="breadcrumb-item active"><?= $title; ?></li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Filter</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="">Dari tanggal</label>
                                    <input value="<?= date('Y-m-d'); ?>" filter="date_from" class="form-control filter" type="date">
                                </div>
                                <div class="col-md-6">
                                    <label for="">Sampai tanggal</label>
                                    <input value="<?= date('Y-m-d'); ?>" filter="date_to" class="form-control filter" type="date">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col-auto mr-auto">
                                    <h3 class="card-title">Data <?= $title; ?></h3>
                                </div>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped" id="dt-table" width="100%">
                                    <thead>
                                        <tr>
                                            <th order-index="log.created_at">Date Created</th>
                                            <th style="min-width: 150px;" order-index="log.user_id">Username</th>
                                            <th style="min-width: 250px;" order-index="log.url">Url</th>
                                            <th order-index="log.action_type">Type</th>
                                            <th style="min-width: 250px;" order-index="log.user_agent">User Agen</th>
                                            <th style="min-width: 250px;" order-index="log.query">Query</th>
                                            <th style="min-width: 250px;" order-index="log.table_affected">Table Affected</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
</div>

<script>
    $(document).ready(function() {
        var dtTableEle = $('#dt-table');
        $('.filter').change(function() {
            dtTable.ajax.reload();
        });
        var dtTable = dtTableEle.DataTable({
            searching: true,
            columnDefs: [{
                targets: 'no-sort',
                orderable: false,
            }],
            processing: true,
            serverSide: true,
            ajax: {
                url: '<?= site_url('/backend/log-activity/get') ?>',
                method: 'GET',
                data: function(d) {
                    var sortColHeader = dtTableEle.DataTable().column(dtTableEle.DataTable().order()[0][0]).header();
                    d["order[0][column]"] = $(sortColHeader).attr('order-index');
                    $('.filter').each(function() {
                        d[$(this).attr('filter')] = $(this).val();
                    });
                },
                dataSrc: "data",
            },
            searchDelay: 1000,
            columns: [{
                    data: 'created_at'
                },
                {
                    render: function(data, type, row) {
                        return `${row.user_username}`;
                    }
                },
                {
                    render: function(data, type, row) {
                        return `${JSON.stringify(row.url)}`;
                        // return `<textarea class="form-control" disabled>${JSON.stringify(row.url)}</textarea>`;
                    }
                },
                {
                    data: 'action_type'
                },
                {
                    render: function(data, type, row) {
                        return `${JSON.stringify(row.user_agent)}`;
                        // return `<textarea class="form-control" disabled>${JSON.stringify(row.user_agent)}</textarea>`;
                    }
                },
                {
                    render: function(data, type, row) {
                        return `${row.query}`;
                        // return `<textarea class="form-control" disabled>${row.query}</textarea>`;
                    }
                },
                {
                    render: function(data, type, row) {
                        return `${row.table_affected}`
                        // return `<textarea class="form-control" disabled>${row.table_affected}</textarea>`;
                    }
                },
            ],
            order: [
                [0, 'desc']
            ]
        });
    });
</script>