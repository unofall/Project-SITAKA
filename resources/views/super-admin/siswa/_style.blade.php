<style>
    .siswa-form-card {
        border: 1px solid #edf2ef;
        border-radius: 18px;
        background: #fff;
        overflow: hidden;
    }
    .siswa-section-title {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 16px;
        margin-bottom: 22px;
        border-bottom: 1px solid #edf2ef;
    }
    .siswa-section-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #e8f5ed;
        color: #2e7d5b;
        font-size: 19px;
        flex-shrink: 0;
    }
    .siswa-form-label {
        font-size: .82rem;
        font-weight: 700;
        color: #344b40;
        margin-bottom: 8px;
    }
    .siswa-form-control {
        min-height: 45px;
        border: 1px solid #dfe9e3;
        border-radius: 10px;
        font-size: .875rem;
        padding: 10px 13px;
    }
    .siswa-form-control:focus {
        border-color: #2e7d5b;
        box-shadow: 0 0 0 3px rgba(46, 125, 91, .12);
    }
    textarea.siswa-form-control {
        min-height: 105px;
        resize: vertical;
    }
    .siswa-photo-preview {
        width: 125px;
        height: 125px;
        border-radius: 16px;
        border: 2px dashed #c9ddd0;
        background: #f5faf6;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        color: #83a28e;
    }
    .siswa-photo-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .siswa-photo-preview i {
        font-size: 38px;
    }
    .siswa-upload-area {
        border: 1px dashed #c9ddd0;
        border-radius: 12px;
        background: #f8fcf9;
        padding: 16px;
    }
    .siswa-required {
        color: #dc3545;
    }
    .siswa-form-actions {
        position: sticky;
        bottom: 0;
        z-index: 5;
        background: rgba(255, 255, 255, .96);
        backdrop-filter: blur(10px);
        border-top: 1px solid #edf2ef;
    }
    @media (max-width: 576px) {
        .siswa-form-actions .btn {
            flex: 1;
        }
    }
</style>