<!-- Import Offcanvas -->
<x-Main::premium.offcanvas id="importPermissionOffcanvas" title="Import Permissions" subtitle="Bulk upload permissions from Excel or CSV">
    <div class="p-4">
        <form id="importPermissionForm" action="{{ route('dashboard.role.permission.import') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card border mb-4 shadow-sm">
                <div class="card-body bg-white rounded">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <label for="importPermFile" class="form-label fw-bold mb-0 text-dark">Select File</label>
                        <div class="font-size-12">
                            <span class="text-muted me-1">Templates:</span>
                            <a href="{{ route('dashboard.role.permission.sample', ['format' => 'xlsx']) }}" class="badge bg-white text-success border border-success me-1 text-decoration-none"><i class="bx bxs-file-doc"></i> XLSX</a>
                            <a href="{{ route('dashboard.role.permission.sample', ['format' => 'csv']) }}" class="badge bg-white text-primary border border-primary text-decoration-none"><i class="bx bxs-file"></i> CSV</a>
                        </div>
                    </div>

                    <div class="upload-zone text-center p-4 border border-dashed rounded bg-light mb-3" style="border-style: dashed !important; border-width: 2px !important; border-color: #cbd5e1 !important;">
                        <input class="form-control d-none" type="file" id="importPermFile" name="file" required accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel" onchange="$(this).next().html('<i class=\'bx bx-check-circle text-success fs-1 mb-2\'></i><br><span class=\'fw-bold text-dark\'>' + this.files[0].name + '</span><br><span class=\'text-muted small\'>Ready to preview</span>');">
                        <label for="importPermFile" class="d-block cursor-pointer mb-0">
                            <i class="bx bx-cloud-upload text-muted fs-1 mb-2"></i>
                            <br>
                            <span class="fw-bold text-dark">Click to upload</span> or drag and drop
                            <br>
                            <span class="text-muted small">Excel (XLSX) or CSV files only</span>
                        </label>
                    </div>

                    <div class="input-group">
                        <input type="text" class="form-control" id="previewSearchPerm" name="preview_search" placeholder="Search in file (Preview)">
                        <button type="button" id="btnPreviewPermImport" class="btn btn-black">
                            <i class="bx bx-show me-1"></i> Preview Data
                        </button>
                    </div>
                </div>
            </div>

            <div id="previewContainerPerm" class="d-none mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="text-dark font-weight-bold mb-0">Data Preview</h6>
                    <span id="previewSummaryPerm" class="badge bg-light text-dark border"></span>
                </div>

                <div class="table-responsive border rounded bg-white shadow-sm" style="max-height: 500px; overflow-y: auto;">
                    <table class="table table-sm table-hover mb-0" id="previewTablePerm">
                        <thead class="bg-light sticky-top"></thead>
                        <tbody class="font-size-13"></tbody>
                    </table>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" id="btnConfirmPermImport" class="btn btn-success btn-lg d-none shadow-sm">
                    <i class="bx bx-check-circle me-2"></i> Confirm & Import Permissions
                </button>
            </div>
        </form>
    </div>
</x-Main::premium.offcanvas>