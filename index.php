<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Employee Management System</title>

    <!-- CSS Libraries -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-table@1.24.2/dist/bootstrap-table.min.css">
    
    <style>
        body {
            background-color: #f5f8fa;
            padding: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container {
            max-width: 1800px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.12);
            padding: 30px;
            margin-top: 20px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eaeef2;
        }
        .select {
            width: 280px;
        }
        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0.25rem 0.75rem rgba(0, 0, 0, 0.08);
        }
        .card {
            border: none;
            box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.12);
        }
        .btn-group .btn {
            border-radius: 8px;
            margin-right: 8px;
            font-weight: 500;
        }
        .fixed-table-toolbar .search input {
            border-radius: 8px;
        }
        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }
        .table thead th {
            background-color: #f0f5ff;
            border-top: none;
            font-weight: 600;
            color: #2c3e50;
        }
        #importPreview {
            transition: all 0.3s ease;
        }
        .like, .edit, .remove, .print, .detail {
            transition: all 0.2s ease;
        }
        .like:hover {
            color: #dc3545 !important;
            background-color: rgba(220, 53, 69, 0.1);
        }
        .edit:hover {
            color: #198754 !important;
            background-color: rgba(25, 135, 84, 0.1);
        }
        .remove:hover {
            color: #dc3545 !important;
            background-color: rgba(220, 53, 69, 0.1);
        }
        .print:hover {
            color: #0d6efd !important;
            background-color: rgba(13, 110, 253, 0.1);
        }
        .detail:hover {
            color: #6f42c1 !important;
            background-color: rgba(111, 66, 193, 0.1);
        }
        h1 {
            color: #2c3e50;
            font-weight: 700;
            font-size: 28px;
        }
        .admin-dropdown {
            min-width: 220px;
        }
        .selection-count {
            background-color: #0d6efd;
            color: white;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            margin-left: 8px;
        }
        .employee-photo {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #eaeef2;
        }
        .status-badge {
            padding: 5px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-align: center;
            min-width: 80px;
            display: inline-block;
        }
        .status-active {
            background-color: #e0f7ea;
            color: #198754;
        }
        .status-onleave {
            background-color: #fff3cd;
            color: #fd7e14;
        }
        .status-inactive {
            background-color: #f8d7da;
            color: #dc3545;
        }
        
        .motivation-badge {
            position: relative;
            margin-left: 15px;
        }
        .motivation-icon {
            font-size: 24px;
            color: #ffc107;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        .motivation-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #dc3545;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .age-highlight {
            background-color: #fff3cd;
            font-weight: 600;
        }
        .storage-status {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: #198754;
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 14px;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .detail-modal-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #eaeef2;
            margin: 0 auto 20px;
            display: block;
        }
        .detail-modal-header {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: white;
            border-radius: 12px 12px 0 0;
        }
        .detail-modal-body {
            padding: 30px;
        }
        .detail-item {
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #f1f1f1;
        }
        .detail-item:last-child {
            border-bottom: none;
        }
        .detail-label {
            font-weight: 600;
            color: #6c757d;
            margin-bottom: 5px;
        }
        .detail-value {
            font-size: 16px;
            color: #2c3e50;
        }
        .org-level {
            border-left: 2px solid #dee2e6;
            padding-left: 15px;
            margin-bottom: 10px;
        }
        .org-node {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .org-node:hover {
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
        .org-node .card-title {
            color: #2c3e50;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1><i class="fas fa-users me-2"></i>Employee Management System</h1>
                <div id="motivationBadge" class="motivation-badge d-none">
                    <i class="fas fa-trophy motivation-icon"></i>
                    <span class="motivation-count" id="motivationCount">0</span>
                </div>
            </div>
            <div class="select">
                <select id="locale" class="form-select">
                    <option value="export-all-excel">Export All to Excel</option>
                    <option value="export-selected-excel">Export Selected to Excel</option>
                    <option value="en-US" selected>English (US)</option>
                    <option value="es-ES">Spanish</option>
                    <option value="fr-FR">French</option>
                </select>
            </div>
        </div>

        <div id="toolbar" class="btn-toolbar mb-4" role="toolbar">
            <div class="btn-group me-2">
                <button id="importBtn" class="btn btn-success">
                    <i class="fa fa-file-excel me-1"></i> Import Excel
                </button>
                <button id="saveImportTemplate" class="btn btn-info">
                    <i class="fa fa-download me-1"></i> Save Import Template
                </button>
                <button id="remove" class="btn btn-danger" disabled>
                    <i class="fa fa-trash me-1"></i> Delete
                </button>
                <button id="addNew" class="btn btn-primary">
                    <i class="fa fa-plus me-1"></i> Add Employee
                </button>
            </div>
            <div class="btn-group me-2">
                <div class="input-group">
                    <select id="adminDocuments" class="form-select admin-dropdown" disabled>
                        <option value="">Select Document Type</option>
                        <option value="employmentContract">Employment Contract</option>
                        <option value="salarySlip">Salary Slip</option>
                        <option value="performanceReview">Performance Review</option>
                        <option value="verificationLetter">Employment Verification</option>
                        <option value="warningLetter">Warning Letter</option>
                    </select>
                    <button id="generateDocument" class="btn btn-info" disabled>
                        <i class="fa fa-print me-1"></i> Generate
                        <span id="selectionCount" class="selection-count">0</span>
                    </button>
                </div>
            </div>
            <div class="btn-group me-2">
                <button id="exportAllExcel" class="btn btn-success">
                    <i class="fa fa-file-excel me-1"></i> Export All to Excel
                </button>
                <button id="exportSelectedExcel" class="btn btn-warning">
                    <i class="fa fa-file-excel me-1"></i> Export Selected
                </button>
            </div>
            <div class="btn-group me-2">
                <button id="orgChartBtn" class="btn btn-info">
                    <i class="fas fa-sitemap me-1"></i> Organigramme
                </button>
            </div>
            <div class="btn-group">
                <button id="resetData" class="btn btn-warning">
                    <i class="fa fa-undo me-1"></i> Reset Data
                </button>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-0 position-relative">
                <div id="loadingOverlay" class="loading-overlay d-none">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <span class="ms-2">Processing data...</span>
                </div>
                <table id="table"
                    data-toolbar="#toolbar"
                    data-search="true"
                    data-search-highlight="true"
                    data-show-refresh="true"
                    data-show-toggle="true"
                    data-show-fullscreen="true"
                    data-show-columns="true"
                    data-show-columns-toggle-all="true"
                    data-show-export="true"
                    data-click-to-select="true"
                    data-minimum-count-columns="2"
                    data-show-pagination-switch="true"
                    data-pagination="true"
                    data-page-size="10"
                    data-page-list="[10, 25, 50, 100]"
                    data-show-footer="true"
                    data-id-field="id"
                    data-unique-id="id"
                >
                </table>
            </div>
        </div>
    </div>

    <!-- Import Modal -->
    <div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="importModalLabel">Import Employee Data from Excel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="excelFile" class="form-label">Select Excel File</label>
                        <input type="file" class="form-control" id="excelFile" accept=".xlsx, .xls" required>
                        <div class="form-text">Supported columns: First Name (AR), Last Name (AR), First Name (FR), Last Name (FR), Position, Fonction, Department, Place of Birth, Wilaya of Birth, Status, Email, Phone, Date de Fonction, Date of Recruitment, Date of Last Grade, Date of Naissance</div>
                    </div>
                    <div id="importPreview" class="mt-3 d-none">
                        <h6>Preview <span class="badge bg-info" id="previewCount">0</span>:</h6>
                        <div class="table-responsive" style="max-height: 300px;">
                            <table class="table table-sm table-striped" id="previewTable">
                                <thead class="table-light sticky-top">
                                    <tr>
                                        <th>ID</th>
                                        <th>Name (AR)</th>
                                        <th>Name (FR)</th>
                                        <th>Position</th>
                                        <th>Fonction</th>
                                        <th>Department</th>
                                        <th>Place of Birth</th>
                                        <th>Wilaya of Birth</th>
                                        <th>Status</th>
                                        <th>Date de Fonction</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="importData" disabled>Import Data</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit/Add Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Employee</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editForm">
                        <input type="hidden" id="editId">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editFirstNameAr" class="form-label">First Name (Arabic) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editFirstNameAr" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editLastNameAr" class="form-label">Last Name (Arabic) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editLastNameAr" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editFirstNameFr" class="form-label">First Name (French) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editFirstNameFr" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editLastNameFr" class="form-label">Last Name (French) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editLastNameFr" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editPosition" class="form-label">Position <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editPosition" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editFonction" class="form-label">Fonction <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editFonction" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editDepartment" class="form-label">Department <span class="text-danger">*</span></label>
                                <select class="form-select" id="editDepartment" required>
                                    <option value="">Select Department</option>
                                    <option value="IT">IT</option>
                                    <option value="HR">HR</option>
                                    <option value="Finance">Finance</option>
                                    <option value="Marketing">Marketing</option>
                                    <option value="Operations">Operations</option>
                                    <option value="Sales">Sales</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editSuperior" class="form-label">Supérieur Hiérarchique</label>
                                <select class="form-select" id="editSuperior">
                                    <option value="">Aucun supérieur</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editPlaceOfBirth" class="form-label">Place of Birth</label>
                                <input type="text" class="form-control" id="editPlaceOfBirth">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editWilayaOfBirth" class="form-label">Wilaya of Birth</label>
                                <select class="form-select" id="editWilayaOfBirth">
                                    <option value="">Select Wilaya</option>
                                    <option value="Adrar">Adrar</option>
                                    <option value="Chlef">Chlef</option>
                                    <option value="Laghouat">Laghouat</option>
                                    <option value="Oum El Bouaghi">Oum El Bouaghi</option>
                                    <option value="Batna">Batna</option>
                                    <option value="Béjaïa">Béjaïa</option>
                                    <option value="Biskra">Biskra</option>
                                    <option value="Béchar">Béchar</option>
                                    <option value="Blida">Blida</option>
                                    <option value="Bouira">Bouira</option>
                                    <option value="Tamanrasset">Tamanrasset</option>
                                    <option value="Tébessa">Tébessa</option>
                                    <option value="Tlemcen">Tlemcen</option>
                                    <option value="Tiaret">Tiaret</option>
                                    <option value="Tizi Ouzou">Tizi Ouzou</option>
                                    <option value="Algiers">Algiers</option>
                                    <option value="Djelfa">Djelfa</option>
                                    <option value="Jijel">Jijel</option>
                                    <option value="Sétif">Sétif</option>
                                    <option value="Saïda">Saïda</option>
                                    <option value="Skikda">Skikda</option>
                                    <option value="Sidi Bel Abbès">Sidi Bel Abbès</option>
                                    <option value="Annaba">Annaba</option>
                                    <option value="Guelma">Guelma</option>
                                    <option value="Constantine">Constantine</option>
                                    <option value="Médéa">Médéa</option>
                                    <option value="Mostaganem">Mostaganem</option>
                                    <option value="M'Sila">M'Sila</option>
                                    <option value="Mascara">Mascara</option>
                                    <option value="Ouargla">Ouargla</option>
                                    <option value="Oran">Oran</option>
                                    <option value="El Bayadh">El Bayadh</option>
                                    <option value="Illizi">Illizi</option>
                                    <option value="Bordj Bou Arréridj">Bordj Bou Arréridj</option>
                                    <option value="Boumerdès">Boumerdès</option>
                                    <option value="El Tarf">El Tarf</option>
                                    <option value="Tindouf">Tindouf</option>
                                    <option value="Tissemsilt">Tissemsilt</option>
                                    <option value="El Oued">El Oued</option>
                                    <option value="Khenchela">Khenchela</option>
                                    <option value="Souk Ahras">Souk Ahras</option>
                                    <option value="Tipaza">Tipaza</option>
                                    <option value="Mila">Mila</option>
                                    <option value="Aïn Defla">Aïn Defla</option>
                                    <option value="Naâma">Naâma</option>
                                    <option value="Aïn Témouchent">Aïn Témouchent</option>
                                    <option value="Ghardaïa">Ghardaïa</option>
                                    <option value="Relizane">Relizane</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editStatus" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="editStatus" required>
                                    <option value="Active">Active</option>
                                    <option value="On Leave">On Leave</option>
                                    <option value="Inactive">Inactive</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editEmail" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="editEmail" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editPhone" class="form-label">Phone</label>
                                <input type="tel" class="form-control" id="editPhone">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editDateFonction" class="form-label">Date de Fonction</label>
                                <input type="date" class="form-control" id="editDateFonction">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="editRecruitmentDate" class="form-label">Date of Recruitment</label>
                                <input type="date" class="form-control" id="editRecruitmentDate">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="editLastGradeDate" class="form-label">Date of Last Grade</label>
                                <input type="date" class="form-control" id="editLastGradeDate">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="editBirthDate" class="form-label">Date of Naissance <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="editBirthDate" required>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" form="editForm" class="btn btn-primary">Save Changes</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Modal -->
    <div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header detail-modal-header">
                    <h5 class="modal-title text-white" id="detailModalLabel">Employee Details</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body detail-modal-body">
                    <img src="https://ui-avatars.com/api/?background=random&name=Employee&size=120" class="detail-modal-img" id="detailImage">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="detail-item">
                                <div class="detail-label">Employee ID</div>
                                <div class="detail-value" id="detailId"></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">First Name (Arabic)</div>
                                <div class="detail-value" id="detailFirstNameAr"></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Last Name (Arabic)</div>
                                <div class="detail-value" id="detailLastNameAr"></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">First Name (French)</div>
                                <div class="detail-value" id="detailFirstNameFr"></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Last Name (French)</div>
                                <div class="detail-value" id="detailLastNameFr"></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Position</div>
                                <div class="detail-value" id="detailPosition"></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Fonction</div>
                                <div class="detail-value" id="detailFonction"></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Department</div>
                                <div class="detail-value" id="detailDepartment"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-item">
                                <div class="detail-label">Place of Birth</div>
                                <div class="detail-value" id="detailPlaceOfBirth"></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Wilaya of Birth</div>
                                <div class="detail-value" id="detailWilayaOfBirth"></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Supérieur Hiérarchique</div>
                                <div class="detail-value" id="detailSuperior"></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Status</div>
                                <div class="detail-value" id="detailStatus"></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Email</div>
                                <div class="detail-value" id="detailEmail"></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Phone</div>
                                <div class="detail-value" id="detailPhone"></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Date de Fonction</div>
                                <div class="detail-value" id="detailDateFonction"></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Date of Recruitment</div>
                                <div class="detail-value" id="detailRecruitmentDate"></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Date of Last Grade</div>
                                <div class="detail-value" id="detailLastGradeDate"></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Date of Naissance</div>
                                <div class="detail-value" id="detailBirthDate"></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Age</div>
                                <div class="detail-value" id="detailAge"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Organigramme Modal -->
    <div class="modal fade" id="orgChartModal" tabindex="-1" aria-labelledby="orgChartModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="orgChartModalLabel">Organigramme</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="orgChart" style="min-height: 500px;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast for notifications -->
    <div id="liveToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header">
            <i class="fas fa-check-circle text-success me-2" id="toastIcon"></i>
            <strong class="me-auto" id="toastTitle">Success</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body" id="toastMessage">
            Operation completed successfully.
        </div>
    </div>

    <!-- Storage Status Indicator -->
    <div id="storageStatus" class="storage-status d-none">
        <i class="fas fa-database me-1"></i> Data saved to localStorage
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/jquery/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-table@1.24.2/dist/bootstrap-table.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-table@1.24.2/dist/bootstrap-table-locale-all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/tableexport.jquery.plugin@1.29.0/tableExport.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-table@1.24.2/dist/extensions/export/bootstrap-table-export.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

    <script>
        // Initialize variables
        const $table = $('#table');
        const $remove = $('#remove');
        const $generateDocument = $('#generateDocument');
        const $adminDocuments = $('#adminDocuments');
        const $selectionCount = $('#selectionCount');
        const $resetData = $('#resetData');
        const $loadingOverlay = $('#loadingOverlay');
        const toast = new bootstrap.Toast(document.getElementById('liveToast'));
        let selections = [];
        let currentData = [];
        
        // Fallback employee data with fonction and date_fonction fields
        const fallbackEmployeeData = [
            { 
                "id": 1, 
                "firstname_ar": "جون", 
                "lastname_ar": "سميث", 
                "firstname_fr": "John", 
                "lastname_fr": "Smith", 
                "position": "Software Engineer", 
                "fonction": "Développeur Senior",
                "department": "IT", 
                "place_of_birth": "Casablanca",
                "wilaya_of_birth": "Algiers",
                "status": "Active", 
                "email": "john.smith@company.com", 
                "phone": "(555) 123-4567", 
                "date_fonction": "2021-03-15",
                "recruitmentDate": "2021-03-15",
                "lastGradeDate": "2023-01-15",
                "birthDate": "1980-05-12",
                "superior_id": 3,
                "superior_name": "Michael Wilson"
            },
            { 
                "id": 2, 
                "firstname_ar": "إيميلي", 
                "lastname_ar": "جونسون", 
                "firstname_fr": "Emily", 
                "lastname_fr": "Johnson", 
                "position": "HR Manager", 
                "fonction": "Responsable RH",
                "department": "HR", 
                "place_of_birth": "Rabat",
                "wilaya_of_birth": "Oran",
                "status": "Active", 
                "email": "emily.j@company.com", 
                "phone": "(555) 234-5678", 
                "date_fonction": "2019-08-22",
                "recruitmentDate": "2019-08-22",
                "lastGradeDate": "2022-06-15",
                "birthDate": "1963-11-30",
                "superior_id": null,
                "superior_name": null
            },
            { 
                "id": 3, 
                "firstname_ar": "مايكل", 
                "lastname_ar": "ويلسون", 
                "firstname_fr": "Michael", 
                "lastname_fr": "Wilson", 
                "position": "IT Manager", 
                "fonction": "Chef de Service IT",
                "department": "IT", 
                "place_of_birth": "Alger",
                "wilaya_of_birth": "Algiers",
                "status": "Active", 
                "email": "michael.w@company.com", 
                "phone": "(555) 345-6789", 
                "date_fonction": "2018-05-10",
                "recruitmentDate": "2018-05-10",
                "lastGradeDate": "2022-12-01",
                "birthDate": "1975-08-20",
                "superior_id": 2,
                "superior_name": "Emily Johnson"
            }
        ];

        // Date handling functions
        function parseDate(input) {
            if (!input) return null;
            
            // Remove any whitespace
            input = input.toString().trim();
            
            // Try different date formats
            // Format: dd/mm/yyyy or dd-mm-yyyy
            if (input.match(/^\d{1,2}[\/\-]\d{1,2}[\/\-]\d{4}$/)) {
                const separator = input.includes('/') ? '/' : '-';
                const parts = input.split(separator);
                const day = parts[0].padStart(2, '0');
                const month = parts[1].padStart(2, '0');
                const year = parts[2];
                return `${year}-${month}-${day}`;
            }
            // Format: mm/dd/yyyy (American format)
            else if (input.match(/^\d{1,2}\/\d{1,2}\/\d{4}$/) && parseInt(input.split('/')[0]) > 12) {
                const parts = input.split('/');
                const month = parts[0].padStart(2, '0');
                const day = parts[1].padStart(2, '0');
                const year = parts[2];
                return `${year}-${month}-${day}`;
            }
            // Format: yyyy-mm-dd (ISO format)
            else if (input.match(/^\d{4}-\d{1,2}-\d{1,2}$/)) {
                const parts = input.split('-');
                const year = parts[0];
                const month = parts[1].padStart(2, '0');
                const day = parts[2].padStart(2, '0');
                return `${year}-${month}-${day}`;
            }
            // Format: yyyy/mm/dd
            else if (input.match(/^\d{4}\/\d{1,2}\/\d{1,2}$/)) {
                const parts = input.split('/');
                const year = parts[0];
                const month = parts[1].padStart(2, '0');
                const day = parts[2].padStart(2, '0');
                return `${year}-${month}-${day}`;
            }
            
            // Return original if no pattern matches
            return input;
        }

        // Format date for display in table (dd/mm/yyyy)
        function formatDateForDisplay(dateString) {
            if (!dateString) return '-';
            
            const date = new Date(dateString);
            if (isNaN(date.getTime())) {
                return dateString; // Return original if invalid date
            }
            
            const day = String(date.getDate()).padStart(2, '0');
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const year = date.getFullYear();
            
            return `${day}/${month}/${year}`;
        }

        function formatDateForInput(dateString) {
            if (!dateString) return '';
            
            const date = new Date(dateString);
            if (isNaN(date.getTime())) {
                return ''; // Return empty if invalid date
            }
            
            // Format as YYYY-MM-DD for input[type="date"]
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }

        function isValidDate(dateString) {
            if (!dateString) return false;
            const date = new Date(dateString);
            return !isNaN(date.getTime());
        }

        // Initialize the application
        $(document).ready(function() {
            // Load initial data
            loadEmployeeData();
            initEventHandlers();
        });

        // Load employee data from localStorage
        function loadEmployeeData() {
            $loadingOverlay.removeClass('d-none');
            
            setTimeout(() => {
                try {
                    // Try to load data from localStorage
                    const storedData = localStorage.getItem('employeeData');
                    let employeeData;
                    
                    if (storedData) {
                        employeeData = JSON.parse(storedData);
                        showToast('Employee data loaded from localStorage', 'Data Loaded', 'success');
                    } else {
                        // If no data in localStorage, use fallback data
                        employeeData = fallbackEmployeeData;
                        // Save fallback data to localStorage
                        saveToLocalStorage(employeeData);
                        showToast('No saved data found. Using default data.', 'Data Loaded', 'info');
                    }
                    
                    currentData = [...employeeData];
                    
                    // Initialize the table with the loaded data
                    initTable(employeeData);
                    updateMotivationBadge(employeeData);
                    
                } catch (error) {
                    console.error('Error loading data:', error);
                    // If loading fails, use fallback data
                    currentData = [...fallbackEmployeeData];
                    initTable(fallbackEmployeeData);
                    updateMotivationBadge(fallbackEmployeeData);
                    showToast('Error loading data. Using fallback data.', 'Data Load Error', 'error');
                } finally {
                    $loadingOverlay.addClass('d-none');
                }
            }, 500);
        }

        // Save data to localStorage
        function saveToLocalStorage(data) {
            try {
                localStorage.setItem('employeeData', JSON.stringify(data));
                
                // Show storage status indicator
                $('#storageStatus').removeClass('d-none');
                setTimeout(() => {
                    $('#storageStatus').addClass('d-none');
                }, 2000);
                
                return true;
            } catch (error) {
                console.error('Error saving to localStorage:', error);
                showToast('Error saving data to localStorage', 'Storage Error', 'error');
                return false;
            }
        }

        // Initialize the table with data
        function initTable(employeeData) {
            // Destroy the existing table if it exists
            if ($table.data('bootstrap.table')) {
                $table.bootstrapTable('destroy');
            }
            
            $table.bootstrapTable({
                height: 600,
                locale: $('#locale').val(),
                data: employeeData,
                columns: [
                    {
                        field: 'state',
                        checkbox: true,
                        align: 'center',
                        valign: 'middle'
                    },
                    {
                        field: 'id',
                        title: 'ID',
                        sortable: true,
                        align: 'center',
                        valign: 'middle',
                        footerFormatter: function(value) {
                            return `Total: ${value.length} employees`;
                        }
                    },
                    {
                        field: 'firstname_ar',
                        title: 'First Name (AR)',
                        sortable: true,
                        align: 'left',
                        valign: 'middle'
                    },
                    {
                        field: 'lastname_ar',
                        title: 'Last Name (AR)',
                        sortable: true,
                        align: 'left',
                        valign: 'middle'
                    },
                    {
                        field: 'firstname_fr',
                        title: 'First Name (FR)',
                        sortable: true,
                        align: 'left',
                        valign: 'middle'
                    },
                    {
                        field: 'lastname_fr',
                        title: 'Last Name (FR)',
                        sortable: true,
                        align: 'left',
                        valign: 'middle'
                    },
                    {
                        field: 'position',
                        title: 'Position',
                        sortable: true,
                        align: 'left',
                        valign: 'middle'
                    },
                    {
                        field: 'fonction',
                        title: 'Fonction',
                        sortable: true,
                        align: 'left',
                        valign: 'middle'
                    },
                    {
                        field: 'department',
                        title: 'Department',
                        sortable: true,
                        align: 'center',
                        valign: 'middle'
                    },
                    {
                        field: 'place_of_birth',
                        title: 'Place of Birth',
                        sortable: true,
                        align: 'center',
                        valign: 'middle'
                    },
                    {
                        field: 'wilaya_of_birth',
                        title: 'Wilaya of Birth',
                        sortable: true,
                        align: 'center',
                        valign: 'middle'
                    },
                    {
                        field: 'superior_name',
                        title: 'Supérieur',
                        sortable: true,
                        align: 'center',
                        valign: 'middle',
                        formatter: function(value) {
                            return value || '-';
                        }
                    },
                    {
                        field: 'status',
                        title: 'Status',
                        sortable: true,
                        align: 'center',
                        valign: 'middle',
                        formatter: statusFormatter
                    },
                    {
                        field: 'date_fonction',
                        title: 'Date de Fonction',
                        sortable: true,
                        align: 'center',
                        valign: 'middle',
                        formatter: function(value) {
                            return formatDateForDisplay(value);
                        }
                    },
                    {
                        field: 'birthDate',
                        title: 'Date of Naissance',
                        sortable: true,
                        align: 'center',
                        valign: 'middle',
                        formatter: function(value, row) {
                            const formattedDate = formatDateForDisplay(value);
                            const age = calculateAge(value);
                            if (age >= 60) {
                                return `<span class="age-highlight">${formattedDate} (${age}) <i class="fas fa-trophy text-warning"></i></span>`;
                            }
                            return `${formattedDate} (${age})`;
                        }
                    },
                    {
                        field: 'recruitmentDate',
                        title: 'Date of Recruitment',
                        sortable: true,
                        align: 'center',
                        valign: 'middle',
                        formatter: function(value) {
                            return formatDateForDisplay(value);
                        }
                    },
                    {
                        field: 'lastGradeDate',
                        title: 'Date of Last Grade',
                        sortable: true,
                        align: 'center',
                        valign: 'middle',
                        formatter: function(value) {
                            return formatDateForDisplay(value);
                        }
                    },
                    {
                        field: 'actions',
                        title: 'Actions',
                        align: 'center',
                        clickToSelect: false,
                        formatter: operateFormatter,
                        events: {
                            'click .like': function(e, value, row) {
                                const fullName = `${row.firstname_fr} ${row.lastname_fr}`;
                                showToast(`You liked employee: ${fullName}`, 'Employee Liked', 'info');
                            },
                            'click .edit': function(e, value, row) {
                                openEditModal(row);
                            },
                            'click .remove': function(e, value, row) {
                                deleteEmployee(row.id);
                            },
                            'click .print': function(e, value, row) {
                                generateEmployeeDocument(row, 'employmentContract');
                            },
                            'click .detail': function(e, value, row) {
                                showEmployeeDetails(row);
                            }
                        }
                    }
                ]
            });
        }

        // Calculate age from birth date
        function calculateAge(birthDate) {
            if (!birthDate) return 0;
            
            const normalizedDate = parseDate(birthDate);
            const today = new Date();
            const birth = new Date(normalizedDate);
            
            if (isNaN(birth.getTime())) return 0;
            
            let age = today.getFullYear() - birth.getFullYear();
            const monthDiff = today.getMonth() - birth.getMonth();
            
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birth.getDate())) {
                age--;
            }
            
            return age;
        }

        // Update motivation badge with count of employees over 60
        function updateMotivationBadge(employeeData) {
            const overSixtyCount = employeeData.filter(emp => {
                return calculateAge(emp.birthDate) >= 60;
            }).length;
            
            if (overSixtyCount > 0) {
                $('#motivationBadge').removeClass('d-none');
                $('#motivationCount').text(overSixtyCount);
            } else {
                $('#motivationBadge').addClass('d-none');
            }
        }

        // Status formatter
        function statusFormatter(value, row) {
            let className = 'status-active';
            if (value === 'On Leave') className = 'status-onleave';
            if (value === 'Inactive') className = 'status-inactive';
            
            return `<span class="status-badge ${className}">${value}</span>`;
        }

        // Initialize event handlers
        function initEventHandlers() {
            // Table selection event
            $table.on('check.bs.table uncheck.bs.table check-all.bs.table uncheck-all.bs.table', function() {
                const selectedCount = $table.bootstrapTable('getSelections').length;
                $remove.prop('disabled', selectedCount === 0);
                $adminDocuments.prop('disabled', selectedCount === 0);
                $generateDocument.prop('disabled', selectedCount === 0 || $adminDocuments.val() === '');
                $selectionCount.text(selectedCount);
                selections = getIdSelections();
            });

            // Export All to Excel button handler
            $('#exportAllExcel').click(exportToExcel);
            
            // Export Selected to Excel button handler
            $('#exportSelectedExcel').click(exportSelectedToExcel);

            // Reset data button handler
            $resetData.click(function() {
                if (confirm('Are you sure you want to reset the data? This will reload the original dataset and clear localStorage.')) {
                    // Clear localStorage
                    localStorage.removeItem('employeeData');
                    // Reload the page to reset everything
                    location.reload();
                }
            });

            // Admin documents change event
            $adminDocuments.change(function() {
                $generateDocument.prop('disabled', $(this).val() === '' || $table.bootstrapTable('getSelections').length === 0);
            });

            // Generate document button handler
            $generateDocument.click(function() {
                const docType = $adminDocuments.val();
                const selectedEmployees = getSelectedRows();
                
                if (selectedEmployees.length === 0) {
                    showToast('Please select employees to generate documents', 'Document Generation Error', 'error');
                    return;
                }
                
                if (docType === '') {
                    showToast('Please select a document type', 'Document Generation Error', 'error');
                    return;
                }
                
                generateDocuments(selectedEmployees, docType);
            });

            // Delete button handler
            $remove.click(deleteSelectedEmployees);

            // Add new button handler
            $('#addNew').click(function() {
                openEditModal({});
            });

            // Save import template button handler
            $('#saveImportTemplate').click(saveImportTemplate);

            // Organigramme button handler
            $('#orgChartBtn').click(buildOrgChart);

            // Locale change handler
            $('#locale').change(function() {
                const selectedValue = $(this).val();
                
                if (selectedValue === 'export-all-excel') {
                    exportToExcel();
                    $(this).val('en-US'); // Reset to default
                } else if (selectedValue === 'export-selected-excel') {
                    exportSelectedToExcel();
                    $(this).val('en-US'); // Reset to default
                } else if (selectedValue === 'export') {
                    $table.bootstrapTable('showExportModal');
                } else {
                    $table.bootstrapTable('refreshOptions', {
                        locale: $(this).val()
                    });
                }
            });

            // Import modal handlers
            $('#importBtn').click(function() {
                $('#importModal').modal('show');
                $('#excelFile').val('');
                $('#importPreview').addClass('d-none');
                $('#importData').prop('disabled', true);
                $('#previewTable tbody').empty();
            });

            // Excel file change handler
            $('#excelFile').change(handleFileSelect);

            // Import data handler
            $('#importData').click(importData);

            // Edit form submission handler
            $('#editForm').submit(saveEmployee);
        }

        // Action buttons formatter
        function operateFormatter() {
            return [
                '<div class="btn-group" role="group">',
                '<button type="button" class="btn btn-sm btn-outline-primary like" title="Like">',
                '<i class="fa fa-heart"></i>',
                '</button>',
                '<button type="button" class="btn btn-sm btn-outline-success edit" title="Edit">',
                '<i class="fa fa-edit"></i>',
                '</button>',
                '<button type="button" class="btn btn-sm btn-outline-info print" title="Print">',
                '<i class="fa fa-print"></i>',
                '</button>',
                '<button type="button" class="btn btn-sm btn-outline-secondary detail" title="View Details">',
                '<i class="fa fa-eye"></i>',
                '</button>',
                '<button type="button" class="btn btn-sm btn-outline-danger remove" title="Delete">',
                '<i class="fa fa-trash"></i>',
                '</button>',
                '</div>'
            ].join('');
        }

        // Function to load superiors for dropdown
        function loadSuperiors(currentEmployeeId = null) {
            const tableData = $table.bootstrapTable('getData');
            const $superiorSelect = $('#editSuperior');
            
            // Clear existing options except the first one
            $superiorSelect.find('option:not(:first)').remove();
            
            // Add employees as potential superiors (excluding current employee)
            tableData.forEach(employee => {
                if (!currentEmployeeId || employee.id != currentEmployeeId) {
                    const fullName = `${employee.firstname_fr} ${employee.lastname_fr}`;
                    $superiorSelect.append(`<option value="${employee.id}">${fullName} (${employee.position})</option>`);
                }
            });
        }

        // Build organizational chart
        function buildOrgChart() {
            const employees = $table.bootstrapTable('getData');
            
            // Build hierarchy
            const hierarchy = buildHierarchy(employees);
            displayOrgChart(hierarchy);
            $('#orgChartModal').modal('show');
        }

        // Function to build hierarchy structure
        function buildHierarchy(employees) {
            const employeeMap = {};
            const roots = [];
            
            // Create map of employees
            employees.forEach(employee => {
                employeeMap[employee.id] = {
                    ...employee,
                    children: [],
                    superior_name: employee.superior_name || ''
                };
            });
            
            // Build tree structure
            employees.forEach(employee => {
                if (employee.superior_id && employeeMap[employee.superior_id]) {
                    employeeMap[employee.superior_id].children.push(employeeMap[employee.id]);
                } else {
                    roots.push(employeeMap[employee.id]);
                }
            });
            
            return roots;
        }

        // Function to display organizational chart
        function displayOrgChart(hierarchy) {
            const container = document.getElementById('orgChart');
            container.innerHTML = '';
            
            // Simple HTML organizational chart
            function buildChartHTML(nodes, level = 0) {
                let html = '';
                
                nodes.forEach(node => {
                    const statusClass = getStatusClass(node.status);
                    html += `
                        <div class="org-level" style="margin-left: ${level * 30}px;">
                            <div class="org-node card mb-2">
                                <div class="card-body p-3">
                                    <h6 class="card-title mb-1">${node.firstname_fr} ${node.lastname_fr}</h6>
                                    <p class="card-text mb-1"><small>${node.position}</small></p>
                                    <p class="card-text mb-1"><small>${node.fonction}</small></p>
                                    <p class="card-text mb-1"><small>${node.department}</small></p>
                                    <span class="badge ${statusClass}">${node.status}</span>
                                </div>
                            </div>
                            ${node.children.length > 0 ? buildChartHTML(node.children, level + 1) : ''}
                        </div>
                    `;
                });
                
                return html;
            }
            
            container.innerHTML = buildChartHTML(hierarchy);
        }

        // Helper function for status classes
        function getStatusClass(status) {
            switch(status) {
                case 'Active': return 'bg-success';
                case 'On Leave': return 'bg-warning';
                case 'Inactive': return 'bg-danger';
                default: return 'bg-secondary';
            }
        }

        // Generate documents for selected employees
        function generateDocuments(employees, docType) {
            if (employees.length === 0) {
                showToast('No employees selected', 'Document Generation Error', 'error');
                return;
            }

            $loadingOverlay.removeClass('d-none');
            
            setTimeout(() => {
                try {
                    if (employees.length === 1) {
                        // Single employee - generate individual document
                        generateEmployeeDocument(employees[0], docType);
                    } else {
                        // Multiple employees - generate combined document
                        generateMultiEmployeeDocument(employees, docType);
                    }
                    
                    showToast(`Generated ${docType} for ${employees.length} employee(s)`, 'Document Generation', 'success');
                } catch (error) {
                    console.error('Error generating documents:', error);
                    showToast('Error generating documents: ' + error.message, 'Document Generation Error', 'error');
                } finally {
                    $loadingOverlay.addClass('d-none');
                }
            }, 500);
        }

        // Generate individual employee document
        function generateEmployeeDocument(employee, docType) {
            const docContent = generateDocumentContent(employee, docType);
            
            // Create a new window for the document
            const printWindow = window.open('', '_blank');
            
            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>${getDocumentTitle(docType)} - ${employee.firstname_fr} ${employee.lastname_fr}</title>
                    <style>
                        body {
                            font-family: Arial, sans-serif;
                            margin: 40px;
                            line-height: 1.6;
                            color: #333;
                        }
                        .header {
                            text-align: center;
                            margin-bottom: 30px;
                            border-bottom: 2px solid #333;
                            padding-bottom: 20px;
                        }
                        .company-info {
                            margin-bottom: 20px;
                        }
                        .document-title {
                            font-size: 24px;
                            font-weight: bold;
                            margin: 20px 0;
                        }
                        .employee-info {
                            margin: 30px 0;
                        }
                        .info-section {
                            margin-bottom: 20px;
                        }
                        .info-label {
                            font-weight: bold;
                            display: inline-block;
                            width: 200px;
                        }
                        .signature-section {
                            margin-top: 100px;
                        }
                        .signature-line {
                            border-top: 1px solid #333;
                            width: 300px;
                            margin-top: 60px;
                        }
                        .footer {
                            margin-top: 50px;
                            text-align: center;
                            font-size: 12px;
                            color: #666;
                        }
                        @media print {
                            body {
                                margin: 0;
                                padding: 20px;
                                background: white;
                            }
                            .no-print {
                                display: none !important;
                            }
                            .modal-header, .modal-footer {
                                display: none !important;
                            }
                            .modal-body {
                                display: block !important;
                                padding: 0 !important;
                            }
                        }
                    </style>
                </head>
                <body>
                    ${docContent}
                    <div class="no-print" style="text-align: center; margin-top: 20px;">
                        <button onclick="window.print()" style="padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer;">
                            Print Document
                        </button>
                        <button onclick="window.close()" style="padding: 10px 20px; background: #dc3545; color: white; border: none; border-radius: 5px; cursor: pointer; margin-left: 10px;">
                            Close
                        </button>
                    </div>
                </body>
                </html>
            `);
            
            printWindow.document.close();
        }

        // Generate document for multiple employees
        function generateMultiEmployeeDocument(employees, docType) {
            const docContent = generateMultiEmployeeDocumentContent(employees, docType);
            
            // Create a new window for the document
            const printWindow = window.open('', '_blank');
            
            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>${getDocumentTitle(docType)} - Multiple Employees</title>
                    <style>
                        body {
                            font-family: Arial, sans-serif;
                            margin: 40px;
                            line-height: 1.6;
                            color: #333;
                        }
                        .header {
                            text-align: center;
                            margin-bottom: 30px;
                            border-bottom: 2px solid #333;
                            padding-bottom: 20px;
                        }
                        .company-info {
                            margin-bottom: 20px;
                        }
                        .document-title {
                            font-size: 24px;
                            font-weight: bold;
                            margin: 20px 0;
                        }
                        .employee-table {
                            width: 100%;
                            border-collapse: collapse;
                            margin: 20px 0;
                        }
                        .employee-table th {
                            background-color: #f8f9fa;
                            border: 1px solid #dee2e6;
                            padding: 12px;
                            text-align: left;
                            font-weight: bold;
                        }
                        .employee-table td {
                            border: 1px solid #dee2e6;
                            padding: 10px;
                        }
                        .employee-table tr:nth-child(even) {
                            background-color: #f8f9fa;
                        }
                        .employee-count {
                            margin: 20px 0;
                            font-weight: bold;
                            color: #495057;
                        }
                        .signature-section {
                            margin-top: 100px;
                        }
                        .signature-line {
                            border-top: 1px solid #333;
                            width: 300px;
                            margin-top: 60px;
                        }
                        .footer {
                            margin-top: 50px;
                            text-align: center;
                            font-size: 12px;
                            color: #666;
                        }
                        .page-break {
                            page-break-after: always;
                        }
                        @media print {
                            body {
                                margin: 0;
                                padding: 20px;
                                background: white;
                            }
                            .no-print {
                                display: none !important;
                            }
                            .employee-table {
                                page-break-inside: auto;
                            }
                            .employee-table tr {
                                page-break-inside: avoid;
                                page-break-after: auto;
                            }
                        }
                    </style>
                </head>
                <body>
                    ${docContent}
                    <div class="no-print" style="text-align: center; margin-top: 20px;">
                        <button onclick="window.print()" style="padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer;">
                            Print Document
                        </button>
                        <button onclick="window.close()" style="padding: 10px 20px; background: #dc3545; color: white; border: none; border-radius: 5px; cursor: pointer; margin-left: 10px;">
                            Close
                        </button>
                    </div>
                </body>
                </html>
            `);
            
            printWindow.document.close();
        }

// Generate document content based on type
function generateDocumentContent(employee, docType) {
    const currentDate = new Date().toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });

    let content = '';
    let documentTitle = '';
    let specificContent = '';

    switch(docType) {
        case 'employmentContract':
            documentTitle = 'Employment Contract';
            specificContent = generateEmploymentContractContent(employee, currentDate);
            break;

        case 'salarySlip':
            documentTitle = 'Salary Slip';
            specificContent = generateSalarySlipContent(employee);
            break;

        case 'performanceReview':
            documentTitle = 'Performance Review';
            specificContent = generatePerformanceReviewContent(employee, currentDate);
            break;

        case 'verificationLetter':
            documentTitle = 'Employment Verification Letter';
            specificContent = generateVerificationLetterContent(employee, currentDate);
            break;

        case 'warningLetter':
            documentTitle = 'Warning Letter';
            specificContent = generateWarningLetterContent(employee, currentDate);
            break;

        default:
            documentTitle = 'Employee Document';
            specificContent = `<p>Document type not specified.</p>`;
    }

    content = `

        

        
        ${specificContent}
        
        <div class="signature-section">
            <p>Date: ${currentDate}</p>
            <div class="signature-line"></div>
            <p>Authorized Signature</p>
            <p>[Company Representative]</p>
            <p>HR Department</p>
            <p>[Your Company Name]</p>
        </div>
        
        <div class="footer">
            <p>This is a computer-generated document. No signature is required.</p>
        </div>
    `;

    return content;
}

// Generate employment contract content with 3-column header
function generateEmploymentContractContent(employee, currentDate) {
    return `
	
        <div class="contract-header" style="display: flex; justify-content: space-between; margin: 10px 0; padding: 20px; background-color: #ffffff; border-radius: 8px;">
            <div class="contract-party" style="flex: 3; padding: 0 15px;">
                <h4 style="color: #2c3e50; margin-bottom: 10px;">الجمهورية الجزائرية الديمقراطية الشعبية</h4>
                <p style="margin: 5px 0;"><strong>People's Democratic Republic of Algeria</strong></p>

            </div>
        </div>
	
	
        <div class="contract-header" style="display: flex; justify-content: space-between; margin: 10px 0; padding: 20px; background-color: #ffffff; border-radius: 8px;">
            <div class="contract-details" style="direction: rtl; flex: 3; padding: 0 15px;">
                <h4 style="color: #2c3e50; margin-bottom: 10px;">Ministry of Higher Education and Scientific Research</h4>
                <h4 style="color: #2c3e50; margin-bottom: 10px;">University of Oum El Bouaghi</h4>
                <h4 style="color: #2c3e50; margin-bottom: 10px;">General Secretariat</h4>
                <p style="margin: 5px 0;"><strong>Sub-Directorate of Personnel and Training</strong></p>
                <h4 style="color: #2c3e50; margin-bottom: 10px;">Number</h4>
            </div>
            
            <div class="contract-divider" style="width: 2px; background-color: #dee2e6; margin: 0 20px;"></div>
            
            <div class="contract-party" style="flex: 1; padding: 0 15px;">
				<img src="logo-oeb.PNG" alt="logo oeb unversity" width="128px" height="128px">
            </div>
            
            <div class="contract-divider" style="width: 2px; background-color: #dee2e6; margin: 0 20px;"></div>
            
            <div class="contract-details" style="direction: rtl; flex: 3; padding: 0 15px;">
                <h4 style="color: #2c3e50; margin-bottom: 10px;">وزارة التعليم العالي والبحث العلمي</h4>
                <h4 style="color: #2c3e50; margin-bottom: 10px;">جامعة أم البواقي</h4>
                <h4 style="color: #2c3e50; margin-bottom: 10px;">الأمانة العامة</h4>
                <p style="margin: 5px 0;"><strong>المديرية الفرعية للمستخدمين والتكوين</strong></p>
                <h4 style="color: #2c3e50; margin-bottom: 10px;">الرقم</h4>
            </div>
        </div>

        <div class="contract-body" style="margin: 30px 0;">
			<div class="employee-info">
				<h1>شهادة عمل</h1>
				<p><span class="info-label">إن مدير جامعة أم البواقي</span></p>
				<p><span class="info-label">يشهد أن السيدة (ة):</span> ${employee.firstname_ar} ${employee.lastname_ar}</p>
				<p><span class="info-label">Name (French/English):</span> ${employee.firstname_fr} ${employee.lastname_fr}</p>
				<p><span class="info-label">Position:</span> ${employee.position}</p>
				<p><span class="info-label">Fonction:</span> ${employee.fonction}</p>
				<p><span class="info-label">Department:</span> ${employee.department}</p>
				<p><span class="info-label">Email:</span> ${employee.email}</p>
				<p><span class="info-label">Date of Birth:</span> ${formatDateForDisplay(employee.birthDate)}</p>
				<p><span class="info-label">Date de Fonction:</span> ${formatDateForDisplay(employee.date_fonction)}</p>
			</div>


        </div>
    `;
}


        // Generate document content for multiple employees
        function generateMultiEmployeeDocumentContent(employees, docType) {
            const currentDate = new Date().toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });

            let content = '';
            let documentTitle = '';
            let specificContent = '';

            switch(docType) {
                case 'employmentContract':
                    documentTitle = 'Employment Contracts - Multiple Employees';
                    specificContent = generateMultiEmploymentContracts(employees);
                    break;

                case 'salarySlip':
                    documentTitle = 'Salary Slips - Multiple Employees';
                    specificContent = generateMultiSalarySlips(employees);
                    break;

                case 'performanceReview':
                    documentTitle = 'Performance Reviews - Multiple Employees';
                    specificContent = generateMultiPerformanceReviews(employees);
                    break;

                case 'verificationLetter':
                    documentTitle = 'Employment Verification Letters';
                    specificContent = generateMultiVerificationLetters(employees);
                    break;

                case 'warningLetter':
                    documentTitle = 'Warning Letters - Multiple Employees';
                    specificContent = generateMultiWarningLetters(employees);
                    break;

                default:
                    documentTitle = 'Employee Documents - Multiple Employees';
                    specificContent = generateDefaultMultiContent(employees);
            }

            content = `
                <div class="header">
                    <div class="company-info">
                        <h1>[Your Company Name]</h1>
                        <p>Company Address • Phone: (123) 456-7890 • Email: info@company.com</p>
                    </div>
                    <div class="document-title">${documentTitle}</div>
                    <div class="employee-count">Total Employees: ${employees.length}</div>
                </div>
                
                ${specificContent}
                
                <div class="signature-section">
                    <p>Date: ${currentDate}</p>
                    <div class="signature-line"></div>
                    <p>Authorized Signature</p>
                    <p>[Company Representative]</p>
                    <p>HR Department</p>
                    <p>[Your Company Name]</p>
                </div>
                
                <div class="footer">
                    <p>This is a computer-generated document. No signature is required.</p>
                </div>
            `;

            return content;
        }

// Generate multiple employment contracts with 3-column header
function generateMultiEmploymentContracts(employees) {
    let contractsHTML = '';
    
    employees.forEach((employee, index) => {
        const currentDate = new Date().toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
        
        contractsHTML += `
            <div class="employee-section" style="margin-bottom: 40px; ${index > 0 ? 'page-break-before: always;' : ''}">
                <h3>Employment Contract - ${employee.firstname_fr} ${employee.lastname_fr}</h3>
                
                <div class="contract-header" style="display: flex; justify-content: space-between; margin: 20px 0; padding: 15px; background-color: #f8f9fa; border-radius: 6px; font-size: 14px;">
                    <div class="contract-party" style="flex: 1; padding: 0 10px;">
                        <h4 style="color: #2c3e50; margin-bottom: 8px; font-size: 14px;">EMPLOYER</h4>
                        <p style="margin: 3px 0;"><strong>[Your Company Name]</strong></p>
                        <p style="margin: 3px 0;">Company Address</p>
                        <p style="margin: 3px 0;">Phone: (123) 456-7890</p>
                    </div>
                    
                    <div class="contract-divider" style="width: 1px; background-color: #dee2e6; margin: 0 15px;"></div>
                    
                    <div class="contract-party" style="flex: 1; padding: 0 10px;">
                        <h4 style="color: #2c3e50; margin-bottom: 8px; font-size: 14px;">EMPLOYEE</h4>
                        <p style="margin: 3px 0;"><strong>${employee.firstname_fr} ${employee.lastname_fr}</strong></p>
                        <p style="margin: 3px 0;">ID: ${employee.id}</p>
                        <p style="margin: 3px 0;">Position: ${employee.position}</p>
                    </div>
                    
                    <div class="contract-divider" style="width: 1px; background-color: #dee2e6; margin: 0 15px;"></div>
                    
                    <div class="contract-details" style="flex: 1; padding: 0 10px;">
                        <h4 style="color: #2c3e50; margin-bottom: 8px; font-size: 14px;">CONTRACT DETAILS</h4>
                        <p style="margin: 3px 0;"><strong>Date:</strong> ${currentDate}</p>
                        <p style="margin: 3px 0;"><strong>Start:</strong> ${formatDateForDisplay(employee.date_fonction)}</p>
                        <p style="margin: 3px 0;"><strong>Dept:</strong> ${employee.department}</p>
                    </div>
                </div>

                <table class="employee-table">
                    <tr>
                        <th>Employee ID</th>
                        <td>${employee.id}</td>
                        <th>Position</th>
                        <td>${employee.position}</td>
                    </tr>
                    <tr>
                        <th>Name (Arabic)</th>
                        <td>${employee.firstname_ar} ${employee.lastname_ar}</td>
                        <th>Fonction</th>
                        <td>${employee.fonction}</td>
                    </tr>
                    <tr>
                        <th>Name (French/English)</th>
                        <td>${employee.firstname_fr} ${employee.lastname_fr}</td>
                        <th>Department</th>
                        <td>${employee.department}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>${employee.email}</td>
                        <th>Date de Fonction</th>
                        <td>${formatDateForDisplay(employee.date_fonction)}</td>
                    </tr>
                    <tr>
                        <th>Place of Birth</th>
                        <td>${employee.place_of_birth}</td>
                        <th>Wilaya of Birth</th>
                        <td>${employee.wilaya_of_birth || 'N/A'}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>${employee.status}</td>
                        <th>Phone</th>
                        <td>${employee.phone || 'N/A'}</td>
                    </tr>
                </table>
                
                <div style="margin-top: 20px;">
                    <h4>Contract Terms:</h4>
                    <p>This Employment Contract is made and entered into on ${currentDate} between [Your Company Name] and ${employee.firstname_fr} ${employee.lastname_fr}.</p>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin: 15px 0;">
                        <div>
                            <h5>Employment Details</h5>
                            <p><strong>Position:</strong> ${employee.position}</p>
                            <p><strong>Fonction:</strong> ${employee.fonction}</p>
                            <p><strong>Department:</strong> ${employee.department}</p>
                            <p><strong>Start Date:</strong> ${formatDateForDisplay(employee.date_fonction)}</p>
                        </div>
                        <div>
                            <h5>Terms & Conditions</h5>
                            <p><strong>Employment Status:</strong> ${employee.status}</p>
                            <p><strong>Work Hours:</strong> 40 hours/week</p>
                            <p><strong>Probation Period:</strong> 3 months</p>
                            <p><strong>Notice Period:</strong> 30 days</p>
                        </div>
                    </div>
                    
                    <h5>Key Responsibilities:</h5>
                    <ul>
                        <li>Perform ${employee.fonction.toLowerCase()} duties as assigned</li>
                        <li>Maintain professional standards and company policies</li>
                        <li>Collaborate with team members effectively</li>
                        <li>Meet performance targets and deadlines</li>
                        <li>Participate in required training and meetings</li>
                    </ul>
                </div>
            </div>
        `;
    });
    
    return contractsHTML;
}

// Other content generation functions (keep these as they are)
function generateSalarySlipContent(employee) {
    const baseSalary = Math.floor(Math.random() * 5000) + 3000;
    const allowances = Math.floor(baseSalary * 0.2);
    const deductions = Math.floor(baseSalary * 0.1);
    const netSalary = baseSalary + allowances - deductions;
    
    return `
        <div class="info-section">
            <h3>Salary Details for ${new Date().toLocaleDateString('en-US', { month: 'long', year: 'numeric' })}</h3>
            <table style="width: 100%; border-collapse: collapse; margin: 20px 0;">
                <tr>
                    <td style="padding: 8px; border: 1px solid #ddd;"><strong>Basic Salary:</strong></td>
                    <td style="padding: 8px; border: 1px solid #ddd;">$${baseSalary.toLocaleString()}</td>
                </tr>
                <tr>
                    <td style="padding: 8px; border: 1px solid #ddd;"><strong>Allowances:</strong></td>
                    <td style="padding: 8px; border: 1px solid #ddd;">$${allowances.toLocaleString()}</td>
                </tr>
                <tr>
                    <td style="padding: 8px; border: 1px solid #ddd;"><strong>Deductions:</strong></td>
                    <td style="padding: 8px; border: 1px solid #ddd;">$${deductions.toLocaleString()}</td>
                </tr>
                <tr style="background-color: #f8f9fa;">
                    <td style="padding: 8px; border: 1px solid #ddd;"><strong>Net Salary:</strong></td>
                    <td style="padding: 8px; border: 1px solid #ddd;"><strong>$${netSalary.toLocaleString()}</strong></td>
                </tr>
            </table>
        </div>
    `;
}


        // Helper function to get document title
        function getDocumentTitle(docType) {
            const titles = {
                'employmentContract': 'Employment Contract',
                'salarySlip': 'Salary Slip',
                'performanceReview': 'Performance Review',
                'verificationLetter': 'Employment Verification Letter',
                'warningLetter': 'Warning Letter'
            };
            return titles[docType] || 'Employee Document';
        }

        // Export table data to Excel with dd/mm/yyyy date format
        function exportToExcel() {
            try {
                // Get all table data
                const tableData = $table.bootstrapTable('getData');
                
                if (tableData.length === 0) {
                    showToast('No data to export', 'Export Error', 'warning');
                    return;
                }
                
                // Prepare data for Excel with dd/mm/yyyy format
                const excelData = tableData.map(employee => ({
                    'ID': employee.id,
                    'First Name (Arabic)': employee.firstname_ar,
                    'Last Name (Arabic)': employee.lastname_ar,
                    'First Name (French)': employee.firstname_fr,
                    'Last Name (French)': employee.lastname_fr,
                    'Position': employee.position,
                    'Fonction': employee.fonction,
                    'Department': employee.department,
                    'Place of Birth': employee.place_of_birth,
                    'Wilaya of Birth': employee.wilaya_of_birth,
                    'Supérieur': employee.superior_name || '',
                    'Status': employee.status,
                    'Email': employee.email,
                    'Phone': employee.phone,
                    'Date de Fonction': formatDateForExcel(employee.date_fonction),
                    'Date of Recruitment': formatDateForExcel(employee.recruitmentDate),
                    'Date of Last Grade': formatDateForExcel(employee.lastGradeDate),
                    'Date of Naissance': formatDateForExcel(employee.birthDate),
                    'Age': calculateAge(employee.birthDate)
                }));
                
                // Create worksheet
                const ws = XLSX.utils.json_to_sheet(excelData);
                
                // Create workbook
                const wb = XLSX.utils.book_new();
                XLSX.utils.book_append_sheet(wb, ws, "Employees");
                
                // Generate Excel file and trigger download
                const fileName = `Employee_Data_Export_${formatDateForExcel(new Date().toISOString().split('T')[0])}.xlsx`;
                XLSX.writeFile(wb, fileName);
                
                showToast(`Exported ${tableData.length} employees to Excel`, 'Export Successful', 'success');
                
            } catch (error) {
                console.error('Error exporting to Excel:', error);
                showToast('Error exporting data to Excel: ' + error.message, 'Export Error', 'error');
            }
        }

        // Export selected rows to Excel with dd/mm/yyyy date format
        function exportSelectedToExcel() {
            try {
                const selectedData = $table.bootstrapTable('getSelections');
                
                if (selectedData.length === 0) {
                    showToast('Please select employees to export', 'Export Error', 'warning');
                    return;
                }
                
                // Prepare data for Excel with dd/mm/yyyy format
                const excelData = selectedData.map(employee => ({
                    'ID': employee.id,
                    'First Name (Arabic)': employee.firstname_ar,
                    'Last Name (Arabic)': employee.lastname_ar,
                    'First Name (French)': employee.firstname_fr,
                    'Last Name (French)': employee.lastname_fr,
                    'Position': employee.position,
                    'Fonction': employee.fonction,
                    'Department': employee.department,
                    'Place of Birth': employee.place_of_birth,
                    'Wilaya of Birth': employee.wilaya_of_birth,
                    'Supérieur': employee.superior_name || '',
                    'Status': employee.status,
                    'Email': employee.email,
                    'Phone': employee.phone,
                    'Date de Fonction': formatDateForExcel(employee.date_fonction),
                    'Date of Recruitment': formatDateForExcel(employee.recruitmentDate),
                    'Date of Last Grade': formatDateForExcel(employee.lastGradeDate),
                    'Date of Naissance': formatDateForExcel(employee.birthDate),
                    'Age': calculateAge(employee.birthDate)
                }));
                
                // Create worksheet
                const ws = XLSX.utils.json_to_sheet(excelData);
                
                // Create workbook
                const wb = XLSX.utils.book_new();
                XLSX.utils.book_append_sheet(wb, ws, "Selected Employees");
                
                // Generate Excel file and trigger download
                const fileName = `Selected_Employees_Export_${formatDateForExcel(new Date().toISOString().split('T')[0])}.xlsx`;
                XLSX.writeFile(wb, fileName);
                
                showToast(`Exported ${selectedData.length} selected employees to Excel`, 'Export Successful', 'success');
                
            } catch (error) {
                console.error('Error exporting selected data to Excel:', error);
                showToast('Error exporting selected data to Excel: ' + error.message, 'Export Error', 'error');
            }
        }

        // Format date for Excel export (dd/mm/yyyy)
        function formatDateForExcel(dateString) {
            if (!dateString) return '';
            
            const date = new Date(dateString);
            if (isNaN(date.getTime())) {
                return dateString; // Return original if invalid date
            }
            
            const day = String(date.getDate()).padStart(2, '0');
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const year = date.getFullYear();
            
            return `${day}/${month}/${year}`;
        }

        // Save import template function with dd/mm/yyyy format
        function saveImportTemplate() {
            // Create sample data for the template with dd/mm/yyyy format
            const templateData = [
                {
                    "First Name (AR)": "جون",
                    "Last Name (AR)": "سميث", 
                    "First Name (FR)": "John",
                    "Last Name (FR)": "Smith",
                    "Position": "Software Engineer",
                    "Fonction": "Développeur Senior",
                    "Department": "IT",
                    "Place of Birth": "Casablanca",
                    "Wilaya of Birth": "Algiers",
                    "Status": "Active",
                    "Email": "john.smith@company.com",
                    "Phone": "(555) 123-4567",
                    "Date de Fonction": "15/03/2021",
                    "Date of Recruitment": "15/03/2021",
                    "Date of Last Grade": "15/01/2023",
                    "Date of Naissance": "12/05/1980"
                },
                {
                    "First Name (AR)": "إيميلي",
                    "Last Name (AR)": "جونسون", 
                    "First Name (FR)": "Emily",
                    "Last Name (FR)": "Johnson",
                    "Position": "HR Manager",
                    "Fonction": "Responsable RH",
                    "Department": "HR",
                    "Place of Birth": "Rabat",
                    "Wilaya of Birth": "Algiers",
                    "Status": "Active",
                    "Email": "emily.j@company.com",
                    "Phone": "(555) 234-5678",
                    "Date de Fonction": "22/08/2019",
                    "Date of Recruitment": "22/08/2019",
                    "Date of Last Grade": "15/06/2022",
                    "Date of Naissance": "30/11/1963"
                }
            ];
            
            // Create worksheet
            const ws = XLSX.utils.json_to_sheet(templateData);
            
            // Create workbook
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "Employee Template");
            
            // Generate Excel file and trigger download
            XLSX.writeFile(wb, "Employee_Import_Template.xlsx");
            
            showToast('Import template downloaded successfully', 'Template Saved', 'success');
        }

        // Get selected IDs
        function getIdSelections() {
            return $.map($table.bootstrapTable('getSelections'), function(row) {
                return row.id;
            });
        }

        // Get selected rows
        function getSelectedRows() {
            return $table.bootstrapTable('getSelections');
        }

        // Open edit modal
        function openEditModal(row) {
            console.log("Opening edit modal for:", row);
            
            const isNew = !row.id;
            $('#editModalLabel').text(isNew ? 'Add New Employee' : `Edit Employee #${row.id}`);
            $('#editId').val(isNew ? '' : row.id);
            $('#editFirstNameAr').val(row.firstname_ar || '');
            $('#editLastNameAr').val(row.lastname_ar || '');
            $('#editFirstNameFr').val(row.firstname_fr || '');
            $('#editLastNameFr').val(row.lastname_fr || '');
            $('#editPosition').val(row.position || '');
            $('#editFonction').val(row.fonction || '');
            $('#editDepartment').val(row.department || '');
            $('#editPlaceOfBirth').val(row.place_of_birth || '');
            $('#editWilayaOfBirth').val(row.wilaya_of_birth || '');
            $('#editEmail').val(row.email || '');
            $('#editPhone').val(row.phone || '');
            $('#editSuperior').val(row.superior_id || '');
            
            // Format dates for input fields
            $('#editDateFonction').val(formatDateForInput(row.date_fonction));
            $('#editRecruitmentDate').val(formatDateForInput(row.recruitmentDate));
            $('#editLastGradeDate').val(formatDateForInput(row.lastGradeDate));
            $('#editBirthDate').val(formatDateForInput(row.birthDate));
            
            $('#editStatus').val(row.status || 'Active');
            
            // Load superiors dropdown (excluding current employee)
            loadSuperiors(row.id);
            
            // Clear any validation errors
            $('#editForm').find('.is-invalid').removeClass('is-invalid');
            
            $('#editModal').modal('show');
        }

        // Show employee details
        function showEmployeeDetails(row) {
            // Set employee details in the modal
            $('#detailId').text(row.id);
            $('#detailFirstNameAr').text(row.firstname_ar);
            $('#detailLastNameAr').text(row.lastname_ar);
            $('#detailFirstNameFr').text(row.firstname_fr);
            $('#detailLastNameFr').text(row.lastname_fr);
            $('#detailPosition').text(row.position);
            $('#detailFonction').text(row.fonction);
            $('#detailDepartment').text(row.department);
            $('#detailPlaceOfBirth').text(row.place_of_birth);
            $('#detailWilayaOfBirth').text(row.wilaya_of_birth || 'N/A');
            $('#detailSuperior').text(row.superior_name || 'Aucun');
            $('#detailStatus').html(statusFormatter(row.status, row));
            $('#detailEmail').text(row.email);
            $('#detailPhone').text(row.phone || 'N/A');
            $('#detailDateFonction').text(formatDateForDisplay(row.date_fonction));
            $('#detailRecruitmentDate').text(formatDateForDisplay(row.recruitmentDate));
            $('#detailLastGradeDate').text(formatDateForDisplay(row.lastGradeDate));
            $('#detailBirthDate').text(formatDateForDisplay(row.birthDate));
            
            // Calculate and display age
            const age = calculateAge(row.birthDate);
            $('#detailAge').text(age);
            
            // Generate avatar based on name
            const nameInitials = `${row.firstname_fr} ${row.lastname_fr}`.split(' ').map(n => n[0]).join('').toUpperCase();
            $('#detailImage').attr('src', `https://ui-avatars.com/api/?name=${encodeURIComponent(nameInitials)}&background=random&size=120`);
            
            // Show the modal
            $('#detailModal').modal('show');
        }

        // Save employee
        function saveEmployee(e) {
            e.preventDefault();
            
            // Validate form
            if (!validateEditForm()) {
                return;
            }
            
            const id = $('#editId').val();
            const firstname_ar = $('#editFirstNameAr').val();
            const lastname_ar = $('#editLastNameAr').val();
            const firstname_fr = $('#editFirstNameFr').val();
            const lastname_fr = $('#editLastNameFr').val();
            const position = $('#editPosition').val();
            const fonction = $('#editFonction').val();
            const department = $('#editDepartment').val();
            const place_of_birth = $('#editPlaceOfBirth').val();
            const wilaya_of_birth = $('#editWilayaOfBirth').val();
            const email = $('#editEmail').val();
            const phone = $('#editPhone').val();
            const superior_id = $('#editSuperior').val() || null;
            
            // Parse dates to ensure consistent format
            const date_fonction = parseDate($('#editDateFonction').val()) || $('#editDateFonction').val();
            const recruitmentDate = parseDate($('#editRecruitmentDate').val()) || $('#editRecruitmentDate').val();
            const lastGradeDate = parseDate($('#editLastGradeDate').val()) || $('#editLastGradeDate').val();
            const birthDate = parseDate($('#editBirthDate').val()) || $('#editBirthDate').val();
            
            const status = $('#editStatus').val();
            
            const employee = { 
                id: id ? parseInt(id) : null, 
                firstname_ar, lastname_ar, firstname_fr, lastname_fr,
                position, fonction, department, place_of_birth, wilaya_of_birth,
                email, phone, date_fonction, recruitmentDate, lastGradeDate, birthDate, status,
                superior_id: superior_id ? parseInt(superior_id) : null
            };
            
            if (id) {
                // Update existing employee
                $table.bootstrapTable('updateRow', {
                    index: $table.bootstrapTable('getRowByUniqueId', parseInt(id)),
                    row: employee
                });
                showToast(`Employee ${id} updated successfully`, 'Update Successful', 'success');
            } else {
                // Add new employee
                const tableData = $table.bootstrapTable('getData');
                const newId = tableData.length > 0 ? Math.max(...tableData.map(emp => emp.id)) + 1 : 1;
                employee.id = newId;
                $table.bootstrapTable('append', employee);
                showToast(`New employee added successfully`, 'Employee Added', 'success');
            }
            
            // Save to localStorage
            saveToLocalStorage($table.bootstrapTable('getData'));
            
            // Update motivation badge
            updateMotivationBadge($table.bootstrapTable('getData'));
            
            $('#editModal').modal('hide');
        }

        // Form validation function
        function validateEditForm() {
            let isValid = true;
            
            // Clear previous errors
            $('#editForm').find('.is-invalid').removeClass('is-invalid');
            $('#editForm').find('.invalid-feedback').remove();
            
            // Validate required fields
            const requiredFields = ['editFirstNameAr', 'editLastNameAr', 'editFirstNameFr', 'editLastNameFr', 'editPosition', 'editFonction', 'editDepartment', 'editEmail', 'editBirthDate'];
            requiredFields.forEach(fieldId => {
                const field = $(`#${fieldId}`);
                if (!field.val().trim()) {
                    field.addClass('is-invalid');
                    field.after('<div class="invalid-feedback">This field is required.</div>');
                    isValid = false;
                }
            });
            
            // Validate email format
            const emailField = $('#editEmail');
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (emailField.val() && !emailRegex.test(emailField.val())) {
                emailField.addClass('is-invalid');
                emailField.after('<div class="invalid-feedback">Please enter a valid email address.</div>');
                isValid = false;
            }
            
            // Validate date fields
            const dateFields = ['editDateFonction', 'editRecruitmentDate', 'editLastGradeDate', 'editBirthDate'];
            dateFields.forEach(fieldId => {
                const field = $(`#${fieldId}`);
                const value = field.val();
                if (value && !isValidDate(parseDate(value))) {
                    field.addClass('is-invalid');
                    field.after('<div class="invalid-feedback">Please enter a valid date (dd/mm/yyyy, mm/dd/yyyy, or yyyy-mm-dd).</div>');
                    isValid = false;
                }
            });
            
            return isValid;
        }

        // Delete selected employees
        function deleteSelectedEmployees() {
            const ids = getIdSelections();
            if (ids.length && confirm(`Are you sure you want to delete ${ids.length} employee(s)?`)) {
                $table.bootstrapTable('remove', {
                    field: 'id',
                    values: ids
                });
                $remove.prop('disabled', true);
                $adminDocuments.prop('disabled', true);
                $generateDocument.prop('disabled', true);
                $selectionCount.text('0');
                
                // Save to localStorage
                saveToLocalStorage($table.bootstrapTable('getData'));
                
                // Update motivation badge
                updateMotivationBadge($table.bootstrapTable('getData'));
                
                showToast(`${ids.length} employee(s) deleted successfully`, 'Deletion Successful', 'success');
            }
        }

        // Delete single employee
        function deleteEmployee(id) {
            if (confirm('Are you sure you want to delete this employee?')) {
                $table.bootstrapTable('remove', {
                    field: 'id',
                    values: [id]
                });
                
                // Save to localStorage
                saveToLocalStorage($table.bootstrapTable('getData'));
                
                // Update motivation badge
                updateMotivationBadge($table.bootstrapTable('getData'));
                
                showToast('Employee deleted successfully', 'Deletion Successful', 'success');
            }
        }

        // Handle file selection for import
        function handleFileSelect(e) {
            const file = e.target.files[0];
            if (!file) return;
            
            const reader = new FileReader();
            reader.onload = function(e) {
                try {
                    const data = new Uint8Array(e.target.result);
                    const workbook = XLSX.read(data, { type: 'array' });
                    const firstSheetName = workbook.SheetNames[0];
                    const worksheet = workbook.Sheets[firstSheetName];
                    const jsonData = XLSX.utils.sheet_to_json(worksheet);
                    
                    // Clear previous preview
                    $('#previewTable tbody').empty();
                    
                    // Process and preview the data
                    const previewData = jsonData.map((row, index) => {
                        // Parse dates from Excel
                        const date_fonction = parseDate(row['Date de Fonction'] || row.date_fonction);
                        const recruitmentDate = parseDate(row['Date of Recruitment'] || row.recruitmentDate);
                        const lastGradeDate = parseDate(row['Date of Last Grade'] || row.lastGradeDate);
                        const birthDate = parseDate(row['Date of Naissance'] || row.birthDate);
                        
                        const previewRow = {
                            id: row.ID || row.id || index + 1,
                            firstname_ar: row['First Name (AR)'] || row.firstname_ar || '',
                            lastname_ar: row['Last Name (AR)'] || row.lastname_ar || '',
                            firstname_fr: row['First Name (FR)'] || row.firstname_fr || '',
                            lastname_fr: row['Last Name (FR)'] || row.lastname_fr || '',
                            position: row.Position || row.position || 'Employee',
                            fonction: row.Fonction || row.fonction || '',
                            department: row.Department || row.department || 'General',
                            place_of_birth: row['Place of Birth'] || row.place_of_birth || '',
                            wilaya_of_birth: row['Wilaya of Birth'] || row.wilaya_of_birth || '',
                            status: row.Status || row.status || 'Active',
                            email: row.Email || row.email || '',
                            phone: row.Phone || row.phone || '',
                            date_fonction: date_fonction || row['Date de Fonction'] || row.date_fonction || '',
                            recruitmentDate: recruitmentDate || row['Date of Recruitment'] || row.recruitmentDate || '',
                            lastGradeDate: lastGradeDate || row['Date of Last Grade'] || row.lastGradeDate || '',
                            birthDate: birthDate || row['Date of Naissance'] || row.birthDate || ''
                        };
                        
                        // Add to preview table
                        $('#previewTable tbody').append(`
                            <tr>
                                <td>${previewRow.id}</td>
                                <td>${previewRow.firstname_ar} ${previewRow.lastname_ar}</td>
                                <td>${previewRow.firstname_fr} ${previewRow.lastname_fr}</td>
                                <td>${previewRow.position}</td>
                                <td>${previewRow.fonction}</td>
                                <td>${previewRow.department}</td>
                                <td>${previewRow.place_of_birth}</td>
                                <td>${previewRow.wilaya_of_birth}</td>
                                <td>${previewRow.status}</td>
                                <td>${formatDateForExcel(previewRow.date_fonction)}</td>
                            </tr>
                        `);
                                            
                        return previewRow;
                    });
                    
                    // Store preview data for import
                    $('#importPreview').data('importData', previewData);
                    $('#importPreview').removeClass('d-none');
                    $('#previewCount').text(previewData.length);
                    $('#importData').prop('disabled', false);
                    
                } catch (error) {
                    showToast('Error reading Excel file: ' + error.message, 'Import Error', 'error');
                }
            };
            
            reader.readAsArrayBuffer(file);
        }

        // Import data from Excel
        function importData() {
            const importData = $('#importPreview').data('importData');
            
            if (!importData || importData.length === 0) {
                showToast('No data to import', 'Import Error', 'error');
                return;
            }
            
            $loadingOverlay.removeClass('d-none');
            
            // Reinitialize the table with imported data
            setTimeout(() => {
                try {
                    // Update current data
                    currentData = [...importData];
                    
                    // Reinitialize the table with the imported data
                    initTable(importData);
                    
                    // Save to localStorage
                    saveToLocalStorage(importData);
                    
                    // Update motivation badge
                    updateMotivationBadge(importData);
                    
                    // Close modal
                    $('#importModal').modal('hide');
                    
                    // Show success message
                    showToast(`Successfully imported ${importData.length} employees`, 'Import Successful', 'success');
                    
                    // Reset the remove and generate document buttons
                    $remove.prop('disabled', true);
                    $adminDocuments.prop('disabled', true);
                    $generateDocument.prop('disabled', true);
                    $selectionCount.text('0');
                } catch (error) {
                    showToast('Error importing data: ' + error.message, 'Import Error', 'error');
                } finally {
                    $loadingOverlay.addClass('d-none');
                }
            }, 500);
        }

        // Show toast notification
        function showToast(message, title = 'Notification', type = 'info') {
            const toastTitle = document.getElementById('toastTitle');
            const toastMessage = document.getElementById('toastMessage');
            const toastIcon = document.getElementById('toastIcon');
            
            // Set toast content
            toastTitle.textContent = title;
            toastMessage.textContent = message;
            
            // Set icon based on type
            let iconClass = 'fas fa-info-circle';
            if (type === 'success') iconClass = 'fas fa-check-circle text-success';
            if (type === 'error') iconClass = 'fas fa-exclamation-circle text-danger';
            if (type === 'warning') iconClass = 'fas fa-exclamation-triangle text-warning';
            
            toastIcon.className = `${iconClass} me-2`;
            
            // Show toast
            toast.show();
        }
    </script>
</body>
</html>