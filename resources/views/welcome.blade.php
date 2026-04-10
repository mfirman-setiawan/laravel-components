<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Tabel Pengajuan</title>

    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/datatables/css/dataTables.bootstrap4.min.css') }}">

    <style>
        :root {
            --page-bg: #f7f9fc;
            --card-bg: #ffffff;
            --header-bg: #eaf2fb;
            --text-main: #1f2937;
            --text-soft: #7c8798;
            --line-soft: #eef3f8;
            --primary: #1d63b2;
            --primary-soft: #e7f0fb;
            --success: #31b38c;
            --success-bg: #e4f6f1;
            --danger: #eb3a34;
            --danger-bg: #fde9e7;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(180deg, #fbfcfe 0%, #f3f7fb 100%);
            color: var(--text-main);
        }

        .page-shell {
            max-width: 1500px;
            margin: 0 auto;
            padding: 42px 28px 36px;
        }

        .top-actions {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
        }

        .open-agent-choice-button {
            border: 0;
            border-radius: 14px;
            background: #0b5cab;
            color: #ffffff;
            font-size: 18px;
            font-weight: 700;
            padding: 14px 22px;
            box-shadow: 0 12px 28px rgba(11, 92, 171, 0.2);
        }

        .open-form-page-button {
            border: 2px solid #0b5cab;
            border-radius: 14px;
            background: #ffffff;
            color: #0b5cab;
            font-size: 18px;
            font-weight: 700;
            padding: 12px 20px;
            text-decoration: none;
        }

        .open-form-page-button:hover {
            background: #f2f7fd;
            color: #0b5cab;
            text-decoration: none;
        }

        .notification-launcher {
            position: fixed;
            top: 24px;
            right: 28px;
            z-index: 1060;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            border: 0;
            border-radius: 18px;
            background: #ffffff;
            box-shadow: 0 14px 40px rgba(15, 23, 42, 0.14);
        }

        .notification-launcher-icon {
            font-size: 28px;
            line-height: 1;
        }

        .notification-badge {
            position: absolute;
            top: 8px;
            right: 8px;
            min-width: 28px;
            height: 28px;
            padding: 0 8px;
            border-radius: 999px;
            background: #df7180;
            color: #ffffff;
            font-size: 18px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 18px rgba(223, 113, 128, 0.35);
        }

        .notification-panel {
            position: fixed;
            top: 96px;
            right: 44px;
            /* width: min(852px, calc(100vw - 50px)); */
            max-width: 420px;
            max-height: calc(100vh - 200px);
            background: #ffffff;
            border-radius: 28px;
            box-shadow: 0 28px 80px rgba(15, 23, 42, 0.18);
            overflow: hidden;
            z-index: 1055;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-18px);
            transition: opacity 0.22s ease, transform 0.22s ease, visibility 0.22s ease;
        }

        .notification-panel.is-open {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .notification-panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 30px 50px 28px;
            border-bottom: 1px solid #e7e7e7;
        }

        .notification-panel-title {
            font-size: 14px;
            font-weight: 500;
            color: #1f2328;
        }

        .notification-read-button {
            border: 0;
            background: transparent;
            color: #0654a5;
            font-size: 16px;
            font-weight: 700;
            padding: 0;
        }

        .notification-panel-body {
            max-height: calc(100vh - 230px);
            overflow-y: auto;
        }

        .notification-item {
            display: flex;
            gap: 34px;
            padding: 16px 24px;
            border-bottom: 1px solid #e7e7e7;
        }

        .notification-item:last-child {
            border-bottom: 0;
        }

        .notification-dot {
            width: 16px;
            height: 16px;
            margin-top: 10px;
            border-radius: 50%;
            background: #ff1b1b;
            flex-shrink: 0;
        }

        .notification-message {
            font-size: 14px;
            line-height: 1.55;
            color: #3b3f45;
            font-weight: 400;
        }

        .notification-message strong {
            color: #191c21;
            font-weight: 800;
        }

        .notification-date {
            margin-top: 22px;
            font-size: 12px;
            color: #b8b8b8;
            font-weight: 500;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 3fr 2fr;
            gap: 28px;
            margin-bottom: 28px;
            align-items: stretch;
        }

        .hero-card {
            background: #ffffff;
            border-radius: 26px;
            padding: 42px 0 42px 46px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0;
            box-shadow: 0 20px 45px rgba(29, 63, 110, 0.09);
            overflow: hidden;
            min-height: 360px;
        }

        .hero-content {
            max-width: 560px;
        }

        .hero-title {
            font-size: 38px;
            font-weight: 800;
            color: #111418;
            margin-bottom: 34px;
        }

        .hero-text {
            font-size: 28px;
            line-height: 1.65;
            color: #4b4f57;
            margin-bottom: 38px;
        }

        .hero-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 302px;
            height: 92px;
            border-radius: 16px;
            background: #005aaa;
            color: #ffffff;
            font-size: 24px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 18px 30px rgba(0, 90, 170, 0.18);
            transition: background 0.18s ease, transform 0.18s ease;
        }

        .hero-button:hover {
            color: #ffffff;
            text-decoration: none;
            background: #0c4e90;
            transform: translateY(-1px);
        }

        .hero-button:focus {
            color: #ffffff;
            text-decoration: none;
        }

        .hero-art {
            flex-shrink: 0;
            align-self: stretch;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            min-width: 420px;
            margin-right: 0;
            position: relative;
        }

        .hero-art img {
            width: 100%;
            max-width: 430px;
            height: 100%;
            max-height: 100%;
            position: absolute;
            right: -60px;
        }

        .status-check-card {
            min-height: 360px;
            border-radius: 26px;
            padding: 42px 38px;
            background-color: #255585;
            background-image: url('{{ asset('assets/images/frame-card.png') }}');
            background-repeat: no-repeat;
            background-position: left bottom;
            background-size: cover;
            box-shadow: 0 20px 45px rgba(29, 63, 110, 0.12);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .status-check-title {
            font-size: 30px;
            line-height: 1.2;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 22px;
        }

        .status-check-text {
            max-width: 420px;
            font-size: 17px;
            line-height: 1.55;
            color: rgba(255, 255, 255, 0.92);
            margin-bottom: 32px;
        }

        .status-check-form {
            display: flex;
            align-items: stretch;
            width: 100%;
            max-width: 500px;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 28px rgba(10, 31, 57, 0.18);
        }

        .status-check-input {
            flex: 1;
            height: 78px;
            border: 0;
            padding: 0 24px;
            font-size: 18px;
            color: #374151;
            outline: none;
        }

        .status-check-input::placeholder {
            color: #a3a3a3;
        }

        .status-check-button {
            border: 0;
            min-width: 132px;
            padding: 0 24px;
            background: #f79021;
            color: #ffffff;
            font-size: 19px;
            font-weight: 700;
        }

        .status-check-button:focus {
            outline: none;
        }

        .agent-modal .modal-content {
            border: 0;
            border-radius: 22px;
            box-shadow: 0 30px 80px rgba(16, 24, 40, 0.25);
        }

        .agent-modal .modal-body {
            padding: 34px 34px 30px;
            text-align: center;
        }

        .agent-modal-icon {
            width: 108px;
            height: 108px;
            object-fit: contain;
            margin: 0 auto 26px;
            display: block;
        }

        .agent-modal-title {
            max-width: 320px;
            margin: 0 auto 18px;
            font-size: 24px;
            line-height: 1.25;
            font-weight: 800;
            color: #111418;
        }

        .agent-modal-text {
            max-width: 360px;
            margin: 0 auto 28px;
            font-size: 16px;
            line-height: 1.6;
            color: #2b2f36;
        }

        .agent-modal-text strong {
            font-weight: 800;
        }

        .agent-modal-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .agent-link-button {
            border: 0;
            background: transparent;
            color: #005aaa;
            font-size: 18px;
            font-weight: 700;
            padding: 12px 8px;
        }

        .agent-primary-button {
            min-width: 198px;
            height: 52px;
            border: 0;
            border-radius: 10px;
            background: #005aaa;
            color: #ffffff;
            font-size: 18px;
            font-weight: 700;
            padding: 0 22px;
        }

        .agent-choice-modal .modal-dialog {
            max-width: 980px;
        }

        .agent-choice-modal .modal-content {
            border: 0;
            border-radius: 28px;
            box-shadow: 0 30px 80px rgba(16, 24, 40, 0.28);
        }

        .agent-choice-modal .modal-body {
            padding: 34px 42px 44px;
        }

        .agent-choice-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 26px;
        }

        .agent-choice-title {
            font-size: 28px;
            font-weight: 800;
            color: #1b1f24;
            margin: 0;
        }

        .agent-choice-close {
            border: 0;
            background: transparent;
            color: #c7ccd4;
            font-size: 42px;
            line-height: 1;
            padding: 0;
        }

        .agent-choice-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 40px;
        }

        .agent-choice-card {
            border: 3px solid #e3e3e3;
            border-radius: 22px;
            background: #ffffff;
            padding: 30px 36px 28px;
            box-shadow: 0 18px 34px rgba(15, 23, 42, 0.06);
        }

        .agent-choice-image {
            width: 100%;
            max-width: 320px;
            height: 250px;
            margin: 0 auto 24px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .agent-choice-image img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            display: block;
        }

        .agent-choice-card-title {
            font-size: 30px;
            line-height: 1.25;
            font-weight: 800;
            color: #1a1e24;
            margin-bottom: 16px;
        }

        .agent-choice-card-text {
            min-height: 96px;
            font-size: 20px;
            line-height: 1.45;
            color: #7b8087;
            font-weight: 600;
            margin-bottom: 26px;
        }

        .agent-choice-card-button {
            width: 100%;
            min-height: 70px;
            border: 0;
            border-radius: 14px;
            background: #0b5cab;
            color: #ffffff;
            font-size: 21px;
            font-weight: 700;
            padding: 16px 20px;
        }

        .status-modal .modal-content {
            border: 0;
            border-radius: 28px;
            box-shadow: 0 30px 80px rgba(16, 24, 40, 0.25);
        }

        .status-modal .modal-dialog {
            max-width: 475px;
        }

        .status-modal .modal-body {
            padding: 42px 52px 46px;
        }

        .status-modal-title {
            text-align: center;
            font-size: 31px;
            font-weight: 800;
            color: #111418;
            margin-bottom: 42px;
        }

        .status-modal-label {
            font-size: 18px;
            color: #c4c4c4;
            margin-bottom: 10px;
        }

        .status-modal-value {
            font-size: 25px;
            color: #111418;
            font-weight: 500;
            line-height: 1.3;
            margin-bottom: 28px;
        }

        .status-timeline {
            position: relative;
            margin: 18px 0 34px;
            padding-left: 40px;
        }

        .status-timeline::before {
            content: "";
            position: absolute;
            left: 8px;
            top: 8px;
            bottom: 28px;
            width: 2px;
            background: #e3e3e3;
        }

        .timeline-item {
            position: relative;
            min-height: 92px;
            padding-bottom: 18px;
        }

        .timeline-item:last-child {
            padding-bottom: 0;
            min-height: 0;
        }

        .timeline-item.complete::before,
        .timeline-item.pending::before {
            content: "";
            position: absolute;
            left: -40px;
            top: 2px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            z-index: 1;
        }

        .timeline-item.complete::before {
            background: #ef5a1a;
        }

        .timeline-item.pending::before {
            background: #d9d9d9;
        }

        .timeline-item.complete:first-child::after {
            content: "";
            position: absolute;
            left: -32px;
            top: 18px;
            width: 2px;
            height: 76px;
            background: #ef5a1a;
            z-index: 0;
        }

        .timeline-title {
            font-size: 18px;
            font-weight: 500;
            line-height: 1.3;
            color: #111418;
            margin-bottom: 8px;
        }

        .timeline-subtitle {
            font-size: 15px;
            line-height: 1.4;
            color: #8f8f8f;
        }

        .status-modal-actions {
            display: flex;
            justify-content: center;
            margin-top: 26px;
        }

        .status-modal-button {
            min-width: 210px;
            height: 64px;
            border: 0;
            border-radius: 14px;
            background: #005aaa;
            color: #ffffff;
            font-size: 20px;
            font-weight: 700;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 28px;
            margin-bottom: 28px;
        }

        .stats-section {
            background: #ffffff;
            border-radius: 28px;
            padding: 38px 40px 34px;
            box-shadow: 0 20px 45px rgba(29, 63, 110, 0.09);
            margin-bottom: 28px;
        }

        .stats-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 30px;
        }

        .stats-title {
            font-size: 34px;
            line-height: 1.2;
            font-weight: 800;
            color: #111418;
        }

        .stats-filter {
            display: inline-flex;
            align-items: center;
            gap: 16px;
            min-height: 68px;
            padding: 0 22px;
            border: 2px solid #e2e2e2;
            border-radius: 16px;
            color: #535a63;
            font-size: 18px;
            font-weight: 500;
            background: #ffffff;
        }

        .stats-filter-icon {
            font-size: 22px;
            line-height: 1;
        }

        .stats-chart {
            display: grid;
            grid-template-columns: 70px 1fr;
            gap: 14px;
            align-items: stretch;
        }

        .stats-y-axis {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 10px 0 46px;
        }

        .stats-y-label {
            font-size: 22px;
            color: #777d85;
            line-height: 1;
            text-align: right;
        }

        .stats-plot {
            position: relative;
            height: 430px;
            border-bottom: 2px dashed #d7d7d7;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 18px;
            padding: 0 14px 0 10px;
            background-image:
                repeating-linear-gradient(
                    to top,
                    transparent 0,
                    transparent 100px,
                    #d7d7d7 100px,
                    #d7d7d7 102px
                );
            background-size: 100% 102px;
            background-position: left bottom;
            background-repeat: repeat-y;
        }

        .stats-bar-group {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            gap: 16px;
            height: 100%;
        }

        .stats-bar {
            width: 100%;
            max-width: 150px;
            height: calc(var(--value) * 10px);
            min-height: 6px;
            background: #0456a7;
            border-radius: 3px 3px 0 0;
        }

        .stats-x-label {
            font-size: 18px;
            color: #777d85;
            text-align: center;
            white-space: nowrap;
        }

        .summary-card {
            background: rgba(255, 255, 255, 0.96);
            border-radius: 22px;
            padding: 28px 36px;
            min-height: 184px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 20px 45px rgba(29, 63, 110, 0.09);
        }

        .summary-value {
            font-size: 62px;
            line-height: 1;
            font-weight: 800;
            color: #1c1f24;
            margin-bottom: 18px;
        }

        .summary-label {
            font-size: 22px;
            line-height: 1.3;
            color: #808080;
            font-weight: 600;
        }

        .summary-icon-wrap {
            width: 98px;
            height: 98px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .summary-icon-wrap img {
            width: 46px;
            height: 46px;
            object-fit: contain;
        }

        /* .summary-card.review .summary-icon-wrap {
            background: #fff1d7;
        } */

        /* .summary-card.approved .summary-icon-wrap {
            background: #ddf5ef;
        }

        .summary-card.rejected .summary-icon-wrap {
            background: #fce5e3;
        } */

        .table-card {
            background: var(--card-bg);
            border-radius: 28px;
            padding: 18px 22px 8px;
            box-shadow: 0 24px 60px rgba(31, 41, 55, 0.08);
        }

        .table-wrap {
            overflow-x: auto;
        }

        #submission-table {
            width: 100% !important;
            border-collapse: separate;
            border-spacing: 0 18px;
            margin: 0 !important;
        }

        #submission-table thead th {
            border: 0 !important;
            background: var(--header-bg);
            color: #20242c;
            font-size: 20px;
            font-weight: 700;
            padding: 18px 20px;
            white-space: nowrap;
        }

        #submission-table thead th:first-child {
            border-top-left-radius: 10px;
            border-bottom-left-radius: 10px;
            padding-left: 42px;
        }

        #submission-table thead th:last-child {
            border-top-right-radius: 10px;
            border-bottom-right-radius: 10px;
            text-align: center;
            padding-right: 42px;
        }

        #submission-table tbody td {
            border: 0 !important;
            background: #fff;
            font-size: 22px;
            font-weight: 500;
            color: #21252d;
            padding: 14px 20px;
            vertical-align: middle;
            white-space: nowrap;
        }

        #submission-table tbody td:first-child {
            padding-left: 42px;
        }

        #submission-table tbody td:nth-child(4) {
            text-align: center;
            width: 140px;
        }

        #submission-table tbody td:nth-child(5),
        #submission-table tbody td:last-child {
            text-align: center;
        }

        #submission-table tbody tr {
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        #submission-table tbody tr:hover {
            transform: translateY(-2px);
        }

        .sort-mark {
            display: inline-flex;
            align-items: center;
            gap: 12px;
        }

        .sort-mark::after {
            content: "↑↓";
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -1px;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 138px;
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 700;
        }

        .status-pill.approved {
            color: var(--success);
            background: var(--success-bg);
        }

        .status-pill.rejected {
            color: var(--danger);
            background: var(--danger-bg);
        }

        .btn-detail {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 150px;
            height: 58px;
            border: 3px solid var(--primary);
            border-radius: 18px;
            color: var(--primary);
            background: #fff;
            font-size: 21px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.18s ease;
        }

        .btn-detail:hover {
            color: #fff;
            background: var(--primary);
            text-decoration: none;
        }

        .table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 26px 22px 8px;
            flex-wrap: wrap;
        }

        .footer-length,
        .footer-total {
            display: flex;
            align-items: center;
            gap: 18px;
            color: #20242c;
            font-size: 18px;
            font-weight: 600;
        }

        .footer-total {
            color: var(--text-soft);
        }

        .length-options,
        .page-box {
            display: inline-flex;
            align-items: center;
            gap: 14px;
        }

        .length-btn {
            border: 0;
            background: transparent;
            color: #303845;
            font-size: 22px;
            font-weight: 500;
            padding: 10px 14px;
            border-radius: 10px;
            min-width: 58px;
            transition: all 0.18s ease;
        }

        .length-btn.active {
            background: var(--primary-soft);
            color: var(--primary);
            font-weight: 700;
        }

        .footer-pagination {
            display: inline-flex;
            align-items: center;
            gap: 16px;
        }

        .page-nav {
            width: 40px;
            height: 40px;
            border: 0;
            background: transparent;
            color: #7b8490;
            font-size: 44px;
            line-height: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0;
        }

        .page-nav:disabled {
            opacity: 0.45;
            cursor: default;
        }

        .page-current {
            min-width: 38px;
            height: 54px;
            border: 1px solid #8f98a5;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: 600;
            background: #fff;
            color: #20242c;
            padding: 0 12px;
        }

        .page-total {
            font-size: 22px;
            font-weight: 600;
            color: #20242c;
        }

        .total-badge {
            min-width: 86px;
            padding: 10px 18px;
            border-radius: 10px;
            background: var(--primary-soft);
            color: var(--primary);
            font-size: 18px;
            font-weight: 700;
            text-align: center;
        }

        div.dataTables_wrapper div.dataTables_filter,
        div.dataTables_wrapper div.dataTables_info,
        div.dataTables_wrapper div.dataTables_paginate,
        div.dataTables_wrapper div.dataTables_length {
            display: none;
        }

        @media (max-width: 1200px) {
            .hero-grid {
                grid-template-columns: 1fr;
            }

            .hero-card {
                padding: 34px 0 34px 30px;
            }

            .hero-title {
                font-size: 32px;
                margin-bottom: 24px;
            }

            .hero-text {
                font-size: 22px;
                margin-bottom: 28px;
            }

            .hero-button {
                min-width: 250px;
                height: 76px;
                font-size: 21px;
            }

            .status-check-card {
                min-height: 300px;
                padding: 32px 28px;
            }

            .status-check-title {
                font-size: 26px;
            }

            .status-check-text {
                font-size: 16px;
                margin-bottom: 24px;
            }

            .summary-grid {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .stats-section {
                padding: 28px 24px 24px;
            }

            .stats-header {
                flex-direction: column;
                align-items: flex-start;
                margin-bottom: 22px;
            }

            .stats-title {
                font-size: 28px;
            }

            .stats-chart {
                grid-template-columns: 48px 1fr;
                gap: 10px;
            }

            .stats-y-label {
                font-size: 18px;
            }

            .stats-plot {
                height: 360px;
                gap: 12px;
            }

            .stats-x-label {
                font-size: 16px;
            }

            .summary-card {
                min-height: 148px;
                padding: 24px 28px;
            }

            .summary-value {
                font-size: 48px;
            }

            .summary-label {
                font-size: 18px;
            }

            #submission-table thead th,
            #submission-table tbody td {
                font-size: 18px;
            }

            .btn-detail {
                min-width: 128px;
                height: 52px;
                font-size: 18px;
            }
        }

        @media (max-width: 768px) {
            .page-shell {
                padding: 24px 14px;
            }

            .notification-launcher {
                top: 16px;
                right: 16px;
                width: 54px;
                height: 54px;
                border-radius: 16px;
            }

            .notification-badge {
                min-width: 24px;
                height: 24px;
                font-size: 15px;
            }

            .notification-panel {
                right: 16px;
                top: 82px;
                width: calc(100vw - 32px);
                border-radius: 22px;
            }

            .notification-panel-header {
                padding: 22px 22px 20px;
            }

            .notification-panel-title {
                font-size: 24px;
            }

            .notification-read-button {
                font-size: 18px;
            }

            .notification-item {
                gap: 18px;
                padding: 24px 16px;
            }

            .notification-message {
                font-size: 18px;
            }

            .notification-date {
                font-size: 16px;
                margin-top: 16px;
            }

            .top-actions {
                margin-top: 18px;
                margin-bottom: 18px;
                flex-wrap: wrap;
            }

            .open-agent-choice-button {
                width: 100%;
            }

            .open-form-page-button {
                width: 100%;
                text-align: center;
            }

            .hero-grid {
                gap: 18px;
            }

            .hero-card {
                flex-direction: column;
                align-items: flex-start;
                padding: 26px 20px 0;
            }

            .hero-content {
                max-width: none;
            }

            .hero-title {
                font-size: 28px;
                margin-bottom: 18px;
            }

            .hero-text {
                font-size: 19px;
                line-height: 1.55;
                margin-bottom: 24px;
            }

            .hero-button {
                min-width: 220px;
                width: 100%;
                max-width: 320px;
                height: 64px;
                font-size: 20px;
            }

            .hero-art {
                width: 100%;
                min-width: 0;
                justify-content: center;
            }

            .hero-art img {
                max-width: 280px;
                height: auto;
            }

            .status-check-card {
                min-height: auto;
                padding: 26px 20px;
                background-size: 150% auto;
            }

            .status-check-title {
                font-size: 24px;
                margin-bottom: 16px;
            }

            .status-check-text {
                font-size: 16px;
                margin-bottom: 22px;
            }

            .status-check-form {
                flex-direction: column;
                box-shadow: none;
                gap: 12px;
                overflow: visible;
            }

            .status-check-input {
                height: 58px;
                border-radius: 14px;
            }

            .status-check-button {
                min-width: 0;
                height: 58px;
                border-radius: 14px;
            }

            .agent-modal .modal-body {
                padding: 28px 20px 24px;
            }

            .agent-modal-title {
                font-size: 22px;
            }

            .agent-modal-actions {
                flex-direction: column;
            }

            .agent-primary-button {
                width: 100%;
            }

            .agent-choice-modal .modal-body {
                padding: 24px 18px 24px;
            }

            .agent-choice-title {
                font-size: 22px;
            }

            .agent-choice-close {
                font-size: 34px;
            }

            .agent-choice-grid {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .agent-choice-card {
                padding: 22px 18px;
            }

            .agent-choice-image {
                height: 190px;
                margin-bottom: 18px;
            }

            .agent-choice-card-title {
                font-size: 24px;
            }

            .agent-choice-card-text {
                min-height: 0;
                font-size: 18px;
                margin-bottom: 20px;
            }

            .agent-choice-card-button {
                min-height: 58px;
                font-size: 18px;
            }

            .status-modal .modal-body {
                padding: 28px 22px 30px;
            }

            .status-modal-title {
                font-size: 24px;
                margin-bottom: 24px;
            }

            .status-modal-value {
                font-size: 20px;
            }

            .timeline-title {
                font-size: 18px;
            }

            .status-modal-button {
                width: 100%;
                min-width: 0;
                height: 56px;
            }

            .summary-card {
                padding: 20px 18px;
                min-height: 132px;
            }

            .stats-section {
                padding: 22px 16px 18px;
            }

            .stats-title {
                font-size: 24px;
            }

            .stats-filter {
                width: 100%;
                justify-content: space-between;
                min-height: 56px;
                font-size: 16px;
                padding: 0 16px;
            }

            .stats-chart {
                grid-template-columns: 34px 1fr;
                gap: 8px;
            }

            .stats-y-axis {
                padding-bottom: 40px;
            }

            .stats-y-label {
                font-size: 14px;
            }

            .stats-plot {
                height: 260px;
                gap: 8px;
                padding: 0 2px;
                background-image:
                    repeating-linear-gradient(
                        to top,
                        transparent 0,
                        transparent 60px,
                        #d7d7d7 60px,
                        #d7d7d7 62px
                    );
                background-size: 100% 62px;
            }

            .stats-bar-group {
                gap: 10px;
            }

            .stats-x-label {
                font-size: 12px;
            }

            .summary-value {
                font-size: 40px;
                margin-bottom: 10px;
            }

            .summary-label {
                font-size: 17px;
            }

            .summary-icon-wrap {
                width: 78px;
                height: 78px;
            }

            .summary-icon-wrap img {
                width: 38px;
                height: 38px;
            }

            .table-card {
                padding: 14px 12px 0;
                border-radius: 18px;
            }

            #submission-table {
                border-spacing: 0 12px;
            }

            #submission-table thead th,
            #submission-table tbody td {
                font-size: 16px;
                padding: 14px 12px;
            }

            #submission-table thead th:first-child,
            #submission-table tbody td:first-child {
                padding-left: 18px;
            }

            #submission-table thead th:last-child {
                padding-right: 18px;
            }

            .table-footer {
                justify-content: center;
                padding: 18px 8px 20px;
            }
        }
    </style>
</head>
    <body>
    @php
        $notifications = [
            ['agent' => 'Agen Harudin (A-128)', 'product' => 'Usaha Toko Pulsa', 'date' => '3 Januari 2021'],
            ['agent' => 'Agen Mawar Janu (A-129)', 'product' => 'Alat MID', 'date' => '3 Januari 2021'],
            ['agent' => 'Agen Ersa Nur (A-128)', 'product' => 'Usaha Toko Kelontong', 'date' => '2 Januari 2021'],
            ['agent' => 'Agen Harian (A-130)', 'product' => 'Usaha Toko Pulsa', 'date' => '2 Januari 2021'],
            ['agent' => 'Agen Yuyun (A-129)', 'product' => 'Usaha Toko Pulsa', 'date' => '1 Januari 2021'],
            ['agent' => 'Agen Ersa Nur (A-128)', 'product' => 'Usaha Toko Kelontong', 'date' => '2 Januari 2021'],
            ['agent' => 'Agen Harian (A-130)', 'product' => 'Usaha Toko Pulsa', 'date' => '2 Januari 2021'],
            ['agent' => 'Agen Yuyun (A-129)', 'product' => 'Usaha Toko Pulsa', 'date' => '1 Januari 2021'],
            ['agent' => 'Agen Ersa Nur (A-128)', 'product' => 'Usaha Toko Kelontong', 'date' => '2 Januari 2021'],
            ['agent' => 'Agen Harian (A-130)', 'product' => 'Usaha Toko Pulsa', 'date' => '2 Januari 2021'],
            ['agent' => 'Agen Yuyun (A-129)', 'product' => 'Usaha Toko Pulsa', 'date' => '1 Januari 2021'],
        ];

        $summaryCards = [
            ['value' => 30, 'label' => 'Agen In Review', 'icon' => 'assets/icons/ics_waiting.png', 'class' => 'review'],
            ['value' => 1465, 'label' => 'Agen Approved', 'icon' => 'assets/icons/ics_waiting-1.png', 'class' => 'approved'],
            ['value' => 7, 'label' => 'Agen Tolaked', 'icon' => 'assets/icons/ics_rejected.png', 'class' => 'rejected'],
        ];

        $statistics = [
            ['label' => '18 Agus', 'value' => 24],
            ['label' => '19 Agus', 'value' => 18],
            ['label' => '20 Agus', 'value' => 3],
            ['label' => '21 Agus', 'value' => 2.5],
            ['label' => '22 Agus', 'value' => 29.5],
            ['label' => '23 Agus', 'value' => 23],
            ['label' => '24 Agus', 'value' => 20.5],
            ['label' => '25 Agus', 'value' => 2],
        ];

        $submissions = [
            ['date' => '16 Agu 2025', 'reviewer' => 'Bambang Rusdijanto', 'decision' => 'Jose Darmono', 'agents' => 120, 'status' => 'Ditolak'],
            ['date' => '08 Agu 2025', 'reviewer' => 'Bambang Rusdijanto', 'decision' => 'Jose Darmono', 'agents' => 100, 'status' => 'Disetujui'],
            ['date' => '30 Jul 2025', 'reviewer' => 'Bambang Rusdijanto', 'decision' => 'Jose Darmono', 'agents' => 80, 'status' => 'Disetujui'],
            ['date' => '28 Jul 2025', 'reviewer' => 'Bambang Rusdijanto', 'decision' => 'Jose Darmono', 'agents' => 40, 'status' => 'Ditolak'],
            ['date' => '16 Jul 2025', 'reviewer' => 'Bambang Rusdijanto', 'decision' => 'Jose Darmono', 'agents' => 50, 'status' => 'Disetujui'],
            ['date' => '13 Jul 2025', 'reviewer' => 'Bambang Rusdijanto', 'decision' => 'Jose Darmono', 'agents' => 200, 'status' => 'Disetujui'],
            ['date' => '09 Jul 2025', 'reviewer' => 'Bambang Rusdijanto', 'decision' => 'Jose Darmono', 'agents' => 110, 'status' => 'Disetujui'],
            ['date' => '01 Jul 2025', 'reviewer' => 'Bambang Rusdijanto', 'decision' => 'Jose Darmono', 'agents' => 120, 'status' => 'Ditolak'],
            ['date' => '29 Jun 2025', 'reviewer' => 'Bambang Rusdijanto', 'decision' => 'Jose Darmono', 'agents' => 150, 'status' => 'Disetujui'],
            ['date' => '21 Jun 2025', 'reviewer' => 'Bambang Rusdijanto', 'decision' => 'Jose Darmono', 'agents' => 30, 'status' => 'Disetujui'],
        ];
    @endphp

    <button type="button" class="notification-launcher" id="notification-toggle" aria-label="Buka notifikasi" aria-expanded="false">
        <span class="notification-launcher-icon">🔔</span>
        <span class="notification-badge">{{ count($notifications) }}</span>
    </button>

    <div class="notification-panel" id="notification-panel">
        <div class="notification-panel-header">
            <div class="notification-panel-title">Notifikasi</div>
            <button type="button" class="notification-read-button">Tandai Sudah Dibaca</button>
        </div>
        <div class="notification-panel-body">
            @foreach ($notifications as $notification)
                <div class="notification-item">
                    <span class="notification-dot"></span>
                    <div>
                        <div class="notification-message">
                            <strong>{{ $notification['agent'] }}</strong> baru saja mengajukan <strong>{{ $notification['product'] }}</strong>
                        </div>
                        <div class="notification-date">{{ $notification['date'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="page-shell">
        <div class="top-actions">
            <button type="button" class="open-agent-choice-button" data-toggle="modal" data-target="#agentChoiceModal">
                Buka Modal Daftar Agen
            </button>
            <a href="{{ url('/penghapusan-agen') }}" class="open-form-page-button">Buka Form Penghapusan</a>
        </div>

        <div class="hero-grid">
            <div class="hero-card">
                <div class="hero-content">
                    <div class="hero-title">BRILink Mobile</div>
                    <div class="hero-text">
                        Lakukan pendaftaran agen sekarang juga hanya dengan menekan tombol di bawah ini
                    </div>
                    <a href="#" class="hero-button" data-toggle="modal" data-target="#agentRegistrationModal">Daftarkan Agen</a>
                </div>
                <div class="hero-art">
                    <img src="{{ asset('assets/icons/hand.png') }}" alt="BRILink Mobile">
                </div>
            </div>

            <div class="status-check-card">
                <div>
                    <div class="status-check-title">Cek Status Pengajuan</div>
                    <div class="status-check-text">
                        Cek Status Pengajuan yang sudah Anda ajukan sebelumnya di bawah ini.
                    </div>
                </div>
                <form class="status-check-form">
                    <input
                        type="text"
                        class="status-check-input"
                        placeholder="Masukkan Nomor HP/Nama"
                    >
                    <button type="button" class="status-check-button" data-toggle="modal" data-target="#submissionStatusModal">Cek</button>
                </form>
            </div>
        </div>

        <div class="summary-grid">
            @foreach ($summaryCards as $card)
                <div class="summary-card {{ $card['class'] }}">
                    <div>
                        <div class="summary-value">{{ $card['value'] }}</div>
                        <div class="summary-label">{{ $card['label'] }}</div>
                    </div>
                    <div class="summary-icon-wrap">
                        <img src="{{ asset($card['icon']) }}" alt="{{ $card['label'] }}">
                    </div>
                </div>
            @endforeach
        </div>

        <div class="stats-section">
            <div class="stats-header">
                <div class="stats-title">Statistik Pendaftaran Agen</div>
                <!-- <div class="stats-filter">
                    <span>18 Agus - 25 Agus 2021</span>
                    <span class="stats-filter-icon">🗓️</span>
                </div> -->
            </div>

            <div class="stats-chart">
                <div class="stats-y-axis">
                    <div class="stats-y-label">40</div>
                    <div class="stats-y-label">30</div>
                    <div class="stats-y-label">20</div>
                    <div class="stats-y-label">10</div>
                    <div class="stats-y-label">0</div>
                </div>
                <div class="stats-plot">
                    @foreach ($statistics as $stat)
                        <div class="stats-bar-group">
                            <div class="stats-bar" style="--value: {{ $stat['value'] }};"></div>
                            <div class="stats-x-label">{{ $stat['label'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="table-card">
            <div class="table-wrap">
                <table id="submission-table" class="table w-100">
                    <thead>
                        <tr>
                            <th><span class="sort-mark">Tanggal Pengajuan</span></th>
                            <th>Pemeriksa</th>
                            <th>Pemutus</th>
                            <th>Jumlah Agen</th>
                            <th>Status Pengajuan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($submissions as $submission)
                            <tr>
                                <td>{{ $submission['date'] }}</td>
                                <td>{{ $submission['reviewer'] }}</td>
                                <td>{{ $submission['decision'] }}</td>
                                <td>{{ $submission['agents'] }}</td>
                                <td>
                                    <span class="status-pill {{ $submission['status'] === 'Disetujui' ? 'approved' : 'rejected' }}">
                                        {{ $submission['status'] }}
                                    </span>
                                </td>
                                <td>
                                    <a href="#" class="btn-detail">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <div class="footer-length">
                    <span>Jumlah list per halaman</span>
                    <div class="length-options" id="length-options">
                        <button type="button" class="length-btn active" data-length="10">10</button>
                        <button type="button" class="length-btn" data-length="15">15</button>
                        <button type="button" class="length-btn" data-length="25">25</button>
                    </div>
                </div>

                <div class="footer-pagination">
                    <button type="button" class="page-nav" id="page-prev" aria-label="Sebelumnya">&lsaquo;</button>
                    <div class="page-box">
                        <span class="page-current" id="page-current">1</span>
                        <span class="page-total" id="page-total">of 1</span>
                    </div>
                    <button type="button" class="page-nav" id="page-next" aria-label="Berikutnya">&rsaquo;</button>
                </div>

                <div class="footer-total">
                    <span>Total Data</span>
                    <span class="total-badge" id="total-data">{{ count($submissions) }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade agent-choice-modal" id="agentChoiceModal" tabindex="-1" role="dialog" aria-labelledby="agentChoiceModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="agent-choice-header">
                        <h5 class="agent-choice-title" id="agentChoiceModalLabel">Daftar Agen BRILink Mobile</h5>
                        <button type="button" class="agent-choice-close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="agent-choice-grid">
                        <div class="agent-choice-card">
                            <div class="agent-choice-image">
                                <img src="{{ asset('assets/images/Brilink1.png') }}" alt="Agen BRILink Umum">
                            </div>
                            <div class="agent-choice-card-title">Agen BRILink Umum</div>
                            <div class="agent-choice-card-text">
                                Nasabah Bank BRI dan belum menjadi nasabah PNM
                            </div>
                            <button type="button" class="agent-choice-card-button" data-dismiss="modal">
                                Daftar Agen BRILink Umum
                            </button>
                        </div>

                        <div class="agent-choice-card">
                            <div class="agent-choice-image">
                                <img src="{{ asset('assets/images/Brilink2.png') }}" alt="Agen BRILink PNM">
                            </div>
                            <div class="agent-choice-card-title">Agen BRILink PNM</div>
                            <div class="agent-choice-card-text">
                                Nasabah PNM Mekaar yang diajukan dari PNM
                            </div>
                            <button type="button" class="agent-choice-card-button" data-dismiss="modal">
                                Daftar Agen BRILink Umum
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade agent-modal" id="agentRegistrationModal" tabindex="-1" role="dialog" aria-labelledby="agentRegistrationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <img src="{{ asset('assets/icons/informasi.png') }}" alt="Informasi" class="agent-modal-icon">
                    <h5 class="agent-modal-title" id="agentRegistrationModalLabel">Pendaftaran Sebelumnya Belum Selesai!</h5>
                    <p class="agent-modal-text">
                        Jika anda melakukan pendaftaran agen yang baru, maka <strong>data agen</strong> sebelumnya akan <strong>hilang!</strong>
                    </p>
                    <div class="agent-modal-actions">
                        <button type="button" class="agent-link-button" data-dismiss="modal">Buat Baru</button>
                        <button type="button" class="agent-primary-button" data-dismiss="modal">Lanjutkan Pendaftaran</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade status-modal" id="submissionStatusModal" tabindex="-1" role="dialog" aria-labelledby="submissionStatusModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="status-modal-title" id="submissionStatusModalLabel">Status Pengajuan</div>

                    <div class="status-modal-label">Nama Agen</div>
                    <div class="status-modal-value">Faiz Rafi Aditya Wibawa</div>

                    <div class="status-modal-label">NIK</div>
                    <div class="status-modal-value">33100825159990001</div>

                    <div class="status-timeline">
                        <div class="timeline-item complete">
                            <div class="timeline-title">Review Checker</div>
                            <div class="timeline-subtitle">Subtitle</div>
                        </div>
                        <div class="timeline-item complete">
                            <div class="timeline-title">Review Signer</div>
                            <div class="timeline-subtitle">Subtitle</div>
                        </div>
                        <div class="timeline-item pending">
                            <div class="timeline-title">Approve</div>
                            <div class="timeline-subtitle">Subtitle</div>
                        </div>
                    </div>

                    <div class="status-modal-actions">
                        <button type="button" class="status-modal-button" data-dismiss="modal">Kembali</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables/js/dataTables.bootstrap4.min.js') }}"></script>
    <script>
        $(function () {
            const notificationToggle = $('#notification-toggle');
            const notificationPanel = $('#notification-panel');

            notificationToggle.on('click', function (event) {
                event.stopPropagation();

                const willOpen = !notificationPanel.hasClass('is-open');
                notificationPanel.toggleClass('is-open', willOpen);
                notificationToggle.attr('aria-expanded', willOpen ? 'true' : 'false');
            });

            notificationPanel.on('click', function (event) {
                event.stopPropagation();
            });

            $(document).on('click', function () {
                notificationPanel.removeClass('is-open');
                notificationToggle.attr('aria-expanded', 'false');
            });

            const table = $('#submission-table').DataTable({
                paging: true,
                searching: false,
                info: false,
                lengthChange: false,
                pageLength: 10,
                ordering: true,
                order: [[0, 'desc']],
                columnDefs: [
                    { orderable: false, targets: [4, 5] }
                ],
                dom: 't'
            });

            function syncPagination() {
                const info = table.page.info();

                $('#page-current').text(info.page + 1);
                $('#page-total').text('of ' + info.pages);
                $('#total-data').text(info.recordsTotal);
                $('#page-prev').prop('disabled', info.page === 0);
                $('#page-next').prop('disabled', info.page >= info.pages - 1);
            }

            $('#length-options').on('click', '.length-btn', function () {
                const length = Number($(this).data('length'));

                $('.length-btn').removeClass('active');
                $(this).addClass('active');
                table.page.len(length).draw();
            });

            $('#page-prev').on('click', function () {
                table.page('previous').draw('page');
            });

            $('#page-next').on('click', function () {
                table.page('next').draw('page');
            });

            table.on('draw', syncPagination);
            syncPagination();
        });
    </script>
</body>
</html>
