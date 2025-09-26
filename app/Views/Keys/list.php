<?= $this->extend('Layout/Starter') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="row">
        <div class="col-lg-12">
            <?= $this->include('Layout/msgStatus') ?>
        </div>
        <div class="col-lg-12">
            <div class="card shadow-sm">
                <div class="card-header text-white" style="background: linear-gradient(0.9turn, #0000FF, #FFFFFF, #0000FF);">
                    <div class="row">
                        <div class="col pt-1">
                            Keys Registered
                        </div>
                        <div class="col text-end">
                            <a class="btn btn-outline-light btn-sm" href="<?= site_url('keys/generate') ?>"><i class="bi bi-person-plus"></i> KEY</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <?php if ($keylist) : ?>
                        <div class="text-end mb-3">
                            <button id="blur-out" class="btn btn-outline-secondary btn-sm" title="Toggle key visibility">
                                <i class="bi bi-eye-slash"></i>
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table id="datatable" class="table table-bordered table-hover text-center" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Game</th>
                                        <th>User Keys</th>
                                        <th>Devices</th>
                                        <th>Duration</th>
                                        <th>Expired</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    <?php else : ?>
                        <p class="text-center">Nothing keys to show</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('css') ?>
<?= link_tag("https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap5.min.css") ?>
<style>
    .key-sensi {
        filter: blur(5px);
        user-select: none;
        pointer-events: none;
    }
</style>
<?= $this->endSection() ?>
<?= $this->section('js') ?>
<?= script_tag("https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js") ?>
<?= script_tag("https://cdn.datatables.net/1.10.25/js/dataTables.bootstrap5.min.js") ?>

<script>
    $(document).ready(function () {
        const table = $('#datatable').DataTable({
            processing: true,
            serverSide: true,
            order: [[0, "desc"]],
            ajax: "<?= site_url('keys/api') ?>",
            columns: [
                { data: 'id', name: 'id_keys' },
                { data: 'game' },
                {
                    data: 'user_key',
                    render: function (data, type, row) {
                        let is_valid = (row.status === 'Active') ? 'text-success' : 'text-danger';
                        return `<span class="${is_valid} keyBlur key-sensi">${(row.user_key || '&mdash;')}</span>`;
                    }
                },
                {
                    data: 'devices',
                    render: function (data, type, row) {
                        let total = row.devices || 0;
                        return `<span id="devMax-${row.user_key}">${total}/${row.max_devices}</span>`;
                    }
                },
                { data: 'duration' },
                {
                    data: 'expired',
                    name: 'expired_date',
                    render: function (data, type, row) {
                        return row.expired ? `<span class="badge text-dark">${row.expired}</span>` : '(not started yet)';
                    }
                },
                {
                    data: null,
                    render: function (data, type, row) {
                        return `
                            <div class="d-grid gap-2 d-md-block">
                                <button class="btn btn-outline-danger btn-sm" onclick="resetUserKey('${row.user_key}')" title="Reset key?">
                                    <i class="bi bi-bootstrap-reboot"></i>
                                </button>
                                <a href="${window.location.origin}/keys/${row.id}" class="btn btn-outline-dark btn-sm" title="Edit key info">
                                    <i class="bi bi-person"></i>
                                </a>
                            </div>`;
                    }
                }
            ]
        });

        function bindBlurToggle() {
            $('#blur-out').off('click').on('click', function () {
                const isBlurred = $('.keyBlur').toggleClass('key-sensi').hasClass('key-sensi');
                $('#blur-out i')
                    .removeClass(isBlurred ? 'bi-eye' : 'bi-eye-slash')
                    .addClass(isBlurred ? 'bi-eye-slash' : 'bi-eye');
            });
        }

        // Bind blur toggle initially and after table reloads
        bindBlurToggle();
        table.on('draw', bindBlurToggle);
    });

    function resetUserKey(keys) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, reset'
        }).then((result) => {
            if (result.isConfirmed) {
                Toast.fire({ icon: 'info', title: 'Please wait...' });
                const api_url = `${window.location.origin}/keys/reset`;

                $.getJSON(api_url, { userkey: keys, reset: 1 }, function (data, textStatus) {
                    if (textStatus === 'success') {
                        if (data.registered) {
                            if (data.reset) {
                                $(`#devMax-${keys}`).html(`0/${data.devices_max}`);
                                Swal.fire('Reset!', 'Your device key has been reset.', 'success');
                            } else {
                                Swal.fire('Failed!', data.devices_total ? "You don't have any access to this user." : "Already reset.", data.devices_total ? 'error' : 'warning');
                            }
                        } else {
                            Swal.fire('Failed!', "User key no longer exists.", 'error');
                        }
                    }
                });
            }
        });
    }
</script>

<?= $this->endSection() ?>
