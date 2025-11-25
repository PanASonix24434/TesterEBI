{{-- This is a template for the CSS styles to be copied to all SKL semakan files --}}
<style>
    .semakan-pegawai-header {
        background-color: #3C2387;
        color: white;
        padding: 15px 20px;
        border-radius: 8px 8px 0 0;
        font-weight: 600;
        font-size: 16px;
    }
    .semakan-pegawai-content {
        border: none;
        padding: 20px;
        background-color: white;
        margin-bottom: 0;
    }
    .semakan-info-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 15px;
    }
    .semakan-info-item {
        display: flex;
        flex-direction: column;
    }
    .semakan-info-label {
        font-size: 12px;
        color: #666;
        margin-bottom: 5px;
        font-weight: 500;
    }
    .semakan-info-value {
        background-color: #E8E8E8;
        padding: 10px 15px;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 600;
        color: #333;
    }

    /* White Card Container */
    .white-card-container {
        background-color: white;
        border-radius: 8px 8px 0 0;
        overflow: visible;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    /* Tabs Styling */
    .tabs-container {
        margin-bottom: 0;
        border-left: none;
        border-right: none;
    }
    .tabs-container .nav-tabs {
        background-color: white;
        border-bottom: 1px solid #dee2e6;
        gap: 0;
        padding: 0;
        margin: 0;
    }
    .tabs-container .nav-tabs .nav-link {
        border: none;
        border-bottom: 2px solid transparent;
        border-radius: 0;
        color: #7c6fd6;
        padding: 12px 24px;
        font-size: 14px;
        background-color: white;
        margin: 0;
        font-weight: 500;
    }
    .tabs-container .nav-tabs .nav-link.active {
        background-color: #E8E8E8;
        border: none;
        border-bottom: 2px solid #E8E8E8;
        color: #333;
        font-weight: 600;
    }
    .tabs-container .nav-tabs .nav-link:hover {
        background-color: #f5f5f5;
        color: #5a4db8;
    }

    /* Tab Content */
    .tab-content {
        background-color: white;
        padding: 30px;
        min-height: 400px;
        border-left: none;
        border-right: none;
        border-bottom: none;
        border-radius: 0 0 8px 8px;
    }

    /* Info Sections */
    .info-section {
        margin-bottom: 30px;
    }
    .info-section-title {
        font-size: 14px;
        font-weight: 600;
        color: #333;
        margin-bottom: 5px;
    }
    .info-section-subtitle {
        font-size: 12px;
        color: #999;
        margin-bottom: 15px;
    }
    .info-grid {
        display: flex;
        flex-direction: column;
        border: 1px solid #E5E5E5;
        border-radius: 4px;
        overflow: hidden;
    }
    .info-item {
        display: grid;
        grid-template-columns: 200px 1fr;
        border-bottom: 1px solid #E5E5E5;
    }
    .info-item:last-child {
        border-bottom: none;
    }
    .info-label {
        background-color: #e1dbff;
        padding: 12px 20px;
        font-size: 13px;
        color: #333;
        font-weight: 600;
        display: flex;
        align-items: center;
    }
    .info-label.required::after {
        content: '';
        display: inline-block;
        width: 6px;
        height: 6px;
        background-color: #dc3545;
        border-radius: 50%;
        margin-left: 4px;
        vertical-align: middle;
    }
    .info-value {
        background-color: white;
        padding: 12px 15px;
        font-size: 13px;
        color: #333;
        display: flex;
        align-items: center;
    }

    /* Field Row (for individual tab redesigns) */
    .field-row {
        display: grid;
        grid-template-columns: 200px 1fr;
        margin-bottom: 0;
    }
    .field-group-container {
        border: 1px solid #E5E5E5;
        border-radius: 4px;
        overflow: hidden;
        margin-bottom: 20px;
    }
    .field-group-container .field-row {
        border-bottom: 1px solid #E5E5E5;
    }
    .field-group-container .field-row:last-child {
        border-bottom: none;
    }
    .field-label {
        background-color: #e1dbff;
        padding: 12px 20px;
        font-size: 13px;
        color: #333;
        font-weight: 600;
        display: flex;
        align-items: center;
    }
    .field-value {
        background-color: white;
        padding: 12px 15px;
        font-size: 13px;
        color: #333;
        display: flex;
        align-items: center;
    }
    .section-header {
        background-color: white;
        padding: 15px 0 5px 0;
        font-size: 14px;
        font-weight: 600;
        color: #333;
    }
    .section-subtitle {
        font-size: 12px;
        color: #999;
        font-weight: normal;
        padding-bottom: 10px;
    }

    /* Buttons */
    .btn-action-container {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-top: 30px;
        padding: 20px 0;
    }
    .btn-kembali {
        background-color: #1E293B;
        color: white;
        border: none;
        padding: 10px 30px;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-kembali:hover {
        background-color: #0f172a;
        color: white;
        text-decoration: none;
    }
    .btn-simpan {
        background-color: #007BFF;
        color: white;
        border: none;
        padding: 10px 30px;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-simpan:hover {
        background-color: #0056b3;
        color: white;
    }
    .btn-hantar {
        background-color: #28a745;
        color: white;
        border: none;
        padding: 10px 30px;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-hantar:hover {
        background-color: #1e7e34;
        color: white;
    }

    /* Radio Group */
    .radio-group {
        display: flex;
        gap: 2rem;
        margin: 1rem 0;
    }
    .radio-option {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* Table - No Borders for Dokumen */
    .table-no-border {
        border: none !important;
        border-collapse: separate;
        border-spacing: 0;
    }
    .table-no-border td,
    .table-no-border th {
        border: none !important;
        padding: 12px 15px;
    }
    .table-no-border thead th {
        background-color: #e1dbff;
        font-weight: 600;
        color: #333;
    }
    .table-no-border tbody td {
        background-color: white;
        color: #333;
        font-size: 13px;
    }
    .table-no-border tbody tr {
        border-bottom: 1px solid #f0f0f0;
    }
    .table-no-border tbody tr:last-child {
        border-bottom: none;
    }

    /* Textarea */
    textarea.field-value,
    textarea.form-control {
        background-color: white;
        border: 1px solid #dee2e6;
        min-height: 120px;
        resize: vertical;
    }

    /* Form Labels with Required Indicator */
    .form-label.required::after {
        content: '';
        display: inline-block;
        width: 6px;
        height: 6px;
        background-color: #dc3545;
        border-radius: 50%;
        margin-left: 6px;
        vertical-align: middle;
    }

    /* Review Section */
    .review-section {
        background-color: white;
        padding: 0;
        border: none;
    }

    .btn-seterusnya {
        background-color: white;
        color: #333;
        border: 1px solid #ddd;
        padding: 10px 30px;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 500;
    }
    .btn-seterusnya:hover {
        background-color: #f8f9fa;
    }
</style>
