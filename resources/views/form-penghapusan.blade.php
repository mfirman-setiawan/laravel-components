<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Penghapusan Agen</title>

    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">

    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(180deg, #eef4fa 0%, #f8fbff 100%);
            color: #15181d;
        }

        .form-page {
            max-width: 1280px;
            margin: 0 auto;
            padding: 28px 24px 10px;
        }

        .success-toast {
            margin-left: auto;
            width: fit-content;
            min-width: 302px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 18px;
            border-radius: 10px;
            background: #43b387;
            color: #ffffff;
            box-shadow: 0 12px 28px rgba(67, 179, 135, 0.28);
            font-size: 13px;
            margin-bottom: 18px;
        }

        .success-icon {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.95);
            color: #43b387;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .page-title {
            font-size: 30px;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 6px;
        }

        .page-subtitle {
            font-size: 14px;
            color: #23272f;
            margin-bottom: 18px;
        }

        .content-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 18px 46px rgba(21, 24, 29, 0.08);
            display: grid;
            grid-template-columns: 170px 1fr;
            overflow: hidden;
        }

        .stepper {
            position: relative;
            padding: 26px 18px 30px 24px;
            border-right: 1px solid #eef1f5;
        }

        .stepper::before {
            content: "";
            position: absolute;
            left: 35px;
            top: 54px;
            width: 2px;
            height: 62px;
            background: #d3d7dc;
        }

        .step-item {
            position: relative;
            display: flex;
            gap: 14px;
            align-items: flex-start;
        }

        .step-item + .step-item {
            margin-top: 18px;
        }

        .step-dot {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            color: #ffffff;
            background: #f05a19;
            flex-shrink: 0;
        }

        .step-item.inactive .step-dot {
            background: #d3d3d3;
        }

        .step-label {
            font-size: 13px;
            line-height: 1.35;
            font-weight: 700;
            color: #1d2229;
            padding-top: 1px;
        }

        .step-item.inactive .step-label {
            color: #d0d0d0;
        }

        .form-content {
            padding: 22px 30px 22px;
        }

        .section-block + .section-block {
            margin-top: 26px;
        }

        .section-title {
            font-size: 22px;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 4px;
        }

        .section-text {
            font-size: 13px;
            color: #444b55;
            margin-bottom: 12px;
        }

        .download-button,
        .upload-button,
        .cancel-button,
        .next-button {
            border: 0;
            border-radius: 8px;
            font-weight: 700;
            transition: all 0.18s ease;
        }

        .download-button,
        .upload-button {
            background: #005aaa;
            color: #ffffff;
        }

        .download-button {
            min-width: 79px;
            height: 32px;
            font-size: 12px;
            margin-bottom: 12px;
        }

        .upload-button {
            min-width: 80px;
            height: 34px;
            font-size: 13px;
        }

        .help-row {
            display: grid;
            grid-template-columns: 78px 1fr;
            gap: 8px;
            font-size: 11px;
            color: #1f2329;
            margin-bottom: 10px;
        }

        .help-label {
            color: #777e87;
        }

        .upload-row {
            display: grid;
            grid-template-columns: 78px 1fr 80px;
            gap: 10px;
            align-items: start;
            margin-bottom: 6px;
        }

        .upload-label {
            font-size: 13px;
            color: #6e86a8;
            padding-top: 9px;
        }

        .upload-label .required {
            color: #ff4f4f;
        }

        .upload-field-wrap {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .fake-file-input {
            width: 100%;
            height: 35px;
            border: 1px solid #d9dfe6;
            border-radius: 4px;
            padding: 0 14px;
            color: #8b9097;
            font-size: 13px;
            display: flex;
            align-items: center;
            background: #ffffff;
        }

        .file-note {
            font-size: 10px;
            color: #7b86a0;
        }

        .bullet-help {
            margin: 0;
            padding-left: 18px;
            font-size: 11px;
            line-height: 1.55;
            color: #1e242b;
        }

        .footer-actions {
            display: flex;
            justify-content: flex-end;
            gap: 14px;
            margin-top: 34px;
        }

        .cancel-button,
        .next-button {
            min-width: 108px;
            height: 40px;
            font-size: 13px;
        }

        .cancel-button {
            background: #ffffff;
            color: #0b5cab;
            border: 1px solid #0b5cab;
        }

        .next-button {
            background: #c3d9ef;
            color: #ffffff;
        }

        .page-footer {
            font-size: 12px;
            color: #2c3138;
            margin-top: 14px;
        }

        @media (max-width: 900px) {
            .content-card {
                grid-template-columns: 1fr;
            }

            .stepper {
                border-right: 0;
                border-bottom: 1px solid #eef1f5;
            }

            .stepper::before {
                display: none;
            }

            .step-list {
                display: flex;
                gap: 18px;
            }

            .step-item + .step-item {
                margin-top: 0;
            }

            .upload-row {
                grid-template-columns: 1fr;
            }

            .upload-label {
                padding-top: 0;
            }

            .footer-actions {
                justify-content: stretch;
            }

            .cancel-button,
            .next-button,
            .upload-button {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="form-page">
        <div class="success-toast">
            <span class="success-icon">✓</span>
            <span>Berhasil melakukan download template form</span>
        </div>

        <div class="page-title">Penghapusan Agen</div>
        <div class="page-subtitle">Anda dapat melakukan penghapusan Agen dengan melakukan step-step di bawah ini.</div>

        <div class="content-card">
            <div class="stepper">
                <div class="step-list">
                    <div class="step-item">
                        <span class="step-dot">1</span>
                        <div class="step-label">Upload Form Penghapusan</div>
                    </div>
                    <div class="step-item inactive">
                        <span class="step-dot">2</span>
                        <div class="step-label">Preview Data Penghapusan</div>
                    </div>
                </div>
            </div>

            <div class="form-content">
                <div class="section-block">
                    <div class="section-title">Download Form</div>
                    <div class="section-text">Isi form di bawah ini untuk mendapatkan template form penghapusan Agen.</div>
                    <button type="button" class="download-button">Download</button>

                    <div class="help-row">
                        <div class="help-label">*Keterangan</div>
                        <div>Form terdiri dari isian username, merchent_code, brilink_web_code, outlet_web_code, reference_id dan application_id</div>
                    </div>
                </div>

                <div class="section-block">
                    <div class="section-title">Upload Form</div>
                    <div class="section-text">Silahkan upload file yang telah diisi.</div>

                    <div class="upload-row">
                        <div class="upload-label">Upload File<span class="required">*</span></div>
                        <div class="upload-field-wrap">
                            <div class="fake-file-input">Choose File</div>
                            <div class="file-note">File (type: xls) maksimal 2MB</div>
                        </div>
                        <button type="button" class="upload-button">Upload</button>
                    </div>

                    <div class="help-row">
                        <div class="help-label">*Keterangan</div>
                        <div>
                            <ul class="bullet-help">
                                <li>File yang di-upload penamaannya harus sama dengan apa yang di-download.</li>
                                <li>Seluruh kolom yang tersedia wajib diisi.</li>
                                <li>Data yang terinput akan dianggap status available</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="section-block">
                    <div class="section-title">Upload Dokumen PKS</div>
                    <div class="section-text">Silahkan upload file dokumen perjanjian kerjasama</div>

                    <div class="upload-row">
                        <div class="upload-label">Upload File<span class="required">*</span></div>
                        <div class="upload-field-wrap">
                            <div class="fake-file-input">Choose File</div>
                            <div class="file-note">File (type: pdf, jpeg, png) maksimal 2MB</div>
                        </div>
                        <button type="button" class="upload-button">Upload</button>
                    </div>
                </div>

                <div class="footer-actions">
                    <button type="button" class="cancel-button">Batal</button>
                    <button type="button" class="next-button">Lanjut</button>
                </div>
            </div>
        </div>

        <div class="page-footer">© 2021 PT.Bank Rakyat Indonesia (Persero) Tbk</div>
    </div>
</body>
</html>
