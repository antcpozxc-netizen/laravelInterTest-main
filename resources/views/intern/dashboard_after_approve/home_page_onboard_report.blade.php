@extends('layouts.dashboard_before_approve.internLayout')

@php
use Illuminate\Support\Str;
use App\Models\Timesheet;

$fullName = $intern->first_name . ' ' . $intern->last_name;

$avatarUrl = $intern->avatar_url
? (Str::startsWith($intern->avatar_url, 'storage/')
? asset($intern->avatar_url)
: $intern->avatar_url)
: asset('assets/img/user_sample.png');
@endphp


@section('styles')
<style>
    body {
        background-color: #ffffff;
        font-family: Arial, sans-serif;
    }


    .notification-badge {
        font-size: 12px;
        width: 18px;
        height: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
    }

    .notification-menu {
        width: 300px;
        /* Adjust width as needed */
        padding: 10px;
        border-radius: 8px;
    }

    .notification-item {
        font-size: 14px;
    }

    .notification-item .btn-link {
        font-size: 10px;
        /* Adjust icon size */
        color: #6c757d;
        /* Adjust icon color */
        border: none;
    }

    .notification-item .btn-link:hover {
        color: #474BC2;
        /* Change color on hover */
    }


    .notification-item button {
        color: #000;
        border: 1px solid black;
        padding: 5px;
        font-size: 10px;
        border-radius: 4px;
    }

    .notification-item p {
        margin: 0;
        font-size: 14px;
        color: #000;
    }

    .notification-item small {
        font-size: 12px;
        color: #888;
    }



    .notification-item .dropdown-divider {
        margin: 8px 0;
    }


    .notification-item p::before {
        content: '•';
        font-size: 20px;
        color: green;
        margin-right: 8px;
        vertical-align: middle;
    }




    .profile-card {
        display: flex;
        align-items: center;
        background-color: #D1D1F0;
        padding: 10px;
        border-radius: 10px;
        gap: 15px;
    }

    .profile-photo {
        width: 50px;
        height: 50px;
        border-radius: 50%;
    }

    .text-container {
        display: flex;
        flex-direction: column;
        flex-grow: 1;
        justify-content: space-between;
    }

    .name {
        font-size: 16px;
        font-weight: bold;
        margin: 0;
    }

    .badge {
        width: fit-content;
        border-radius: 4px;
        background-color: #B1BBE7;
        color: black;
    }

    .custom-badge-status {
        /* width: fit-content; */
        display: inline-block;
        padding: 10px 12px;
        font-size: 0.75em;
        font-weight: 3;
        line-height: 1;
        text-align: center;
        white-space: nowrap;
        vertical-align: baseline;
        border-radius: 0.375rem;
        background-color: #B1BBE7;
        color: black;
    }

    .action-icon {
        background-color: white;
        font-size: 24px;
        cursor: pointer;
        border-radius: 4px;
        padding: 0 3px;
    }

    label {
        font-size: 20px !important;
    }

    .profile-upload-label {
        position: relative;
        display: inline-block;
        cursor: pointer;
    }

    .profile-upload-label:hover .profile-photo {
        opacity: 0.8;
    }

    .profile-card img {
        width: 60px;
        height: 60px;
        border-radius: 50%;
    }

    .content {
        padding: 20px;
    }

    .card {
        border: none;
        border-radius: 4px;
        background-color: #ffffff;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        /* padding: 20px; */
        padding-top: 30px;
        /* margin-bottom: 20px; */
    }

    .card#search-card .btn {
        padding: 6px 6px;
        font-size: 0.9rem;

    }

    /* .card .btn {
        background-color: #474BC2;
        color: #FFFFFF;
        font-weight: bold;
        border: none;
        border-radius: 4px;
        padding: 10px 20px;
        width: 150px;
        height: 50px;
    } */

    /* .card .btn:hover {
        background-color: #6C77D9;
    } */

    .my-board img {
        width: 80px;
        margin-bottom: 20px;
    }

    .my-board p {
        font-size: 16px;
        font-weight: bold;
        margin: 0;
    }

    .my-board small {
        color: #888;
    }

    .navbar {
        background-color: #FFFFFF;
        padding: 15px 20px;
        font-size: 16px;
        font-weight: bold;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .navbar .navbar-brand {
        font-size: 24px;
        color: #323438;
        font-weight: bold;
    }

    .navbar .nav-item {
        text-decoration: none;
        color: #323438;
        font-weight: bold;
        transition: color 0.3s;
    }



    .navbar .dropdown-toggle {
        font-size: 16px;
        color: #323438;
        font-weight: bold;
    }



    .navbar .bi-bell {
        color: #323438;
        transition: color 0.3s;
    }



    .navbar .profile-icon img {
        transition: opacity 0.3s;
    }

    .navbar .profile-icon img:hover {
        opacity: 0.8;
    }

    .navbar .nav-items {
        display: flex;
        align-items: center;
    }

    .navbar .nav-items .nav-item {
        margin-left: 20px;
    }

    .application-link {
        position: relative;
        padding: 20px;
    }

    .application-link::after {
        content: "";
        position: absolute;
        right: -10px;
        top: 50%;
        /* Center the border vertically */
        transform: translateY(-50%);
        height: 20px;
        /* Set the height of the border */
        width: 1px;
        /* Set the width of the border */
        background-color: #000;
        /* Border color */
    }


    .dropdown-header {
        color: #000;
    }


    .my-board-centered {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 300px;
        /* Adjust height if needed */
    }

    .board-card-updated {
        background-color: white !important;
        box-shadow: none !important;
    }

    .my-board-card {
        background-color: #f8f9fc;
        padding: 20px;
        border-radius: 4px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    /* .onboard-btn {
        background-color: #fff;
        color: #000;
        font-weight: bold;
        border: 1px solid #000;
        border-radius: 4px;
        padding: 8px 20px;
    } */


    /* .sub-card {
        background-color: #d1d1f0;
        border-radius: 10px;
        padding: 15px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        text-align: left;
        justify-content: space-between;

        height: 100%;

    } */

    .row {
        row-gap: 20px;
    }

    .col-6.col-md-3 {
        display: flex;
        flex-direction: column;
        justify-content: stretch;
    }

    .icon-circle {
        width: 50px;
        height: 50px;
        background-color: #b1bbe7;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0 auto 10px auto;
        font-size: 20px;
        color: #fff;
    }

    /* .sub-card h6 {
        font-weight: bold;
        margin-top: 15px;
        margin-bottom: 10px;
    }

    .sub-card p {
        font-size: 14px;
        margin-bottom: 5px;
    }

    .sub-card small {
        font-size: 12px;
        display: block;
        margin-top: auto;
    } */

    .indent-text {
        display: flex;
        align-items: center;
        text-indent: -10px;
        margin-left: 15px;
    }

    .bullet-point {
        margin-right: 1px;
        width: 6px;
        height: 6px;
        background-color: #000;
        border-radius: 50%;
        display: inline-block;

    }

    #datepicker_btn {
        width: 180px;
        height: 30px;
    }

    #filter-btn {
        width: 100px;
        height: 30px;
    }

    /* table {
        border-radius: 4px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    } */


    /* td#starttime span,
    td#endtime span {
        padding-right: 9px;
        padding-left: 9px;
        padding-top: 3px;
        padding-bottom: 3px;
        width: 40px;
        background-color: #474BC2;
        color: white;
        text-align: center;
        border-radius: 4px;
    }

    td#status span {
        padding-right: 9px;
        padding-left: 9px;
        padding-top: 3px;
        padding-bottom: 3px;
        width: 40px;
        background-color: #74DE6080;
        color: #359C22;
        text-align: center;
        border-radius: 4px;
    } */

    .submit-btn {
        width: 100px;
        height: 25px;
        font-size: 15px;
        display: flex;
        justify-content: center;
        align-items: center;
        border: 1px solid black;
        background-color: #fff;
        border-radius: 4px;
    }

    .options-box {
        display: none;
        position: absolute;
        background-color: #fff;
        border: 1px solid #ddd;
        border-radius: 5px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        padding: 10px;
        z-index: 10;
    }

    .options-box ul {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .options-box ul li {
        padding: 5px 10px;
        cursor: pointer;
        white-space: nowrap;
    }

    .options-box ul li:hover {
        background-color: #f0f0f0;
    }

    /* Style for time input */
    /* input[type="time"] {
  background-color: #474BC2;
  color: white;
  border: none;
  text-align: center;
  padding: 5px;
  border-radius: 4px;
  width: 80px;
} */

    /* Remove default clock icon in time input */
    input[type="time"]::-webkit-calendar-picker-indicator {
        display: none;
    }

    /* Dropdown styles for status */
    /* Remove default dropdown arrow */
    select.form-select {
        appearance: none;
        /* Standard */
        -webkit-appearance: none;
        /* Safari and Chrome */
        -moz-appearance: none;
        /* Firefox */
        background: none;
        border: none;
        width: 100%;
        font-size: 14px;
        text-align: center;
        outline: none;
        cursor: pointer;
    }

    /* Wrapper for custom status styling */
    .select-container {
        display: inline-block;
        width: 120px;
        padding: 5px;
        border-radius: 4px;
        text-align: center;
        font-size: 14px;
    }

    .select-container[data-value="Not Started"] {
        background-color: #FFB9B9;
        color: #980C0C;
    }

    .select-container[data-value="Pending"] {
        background-color: #FFF06878;
        color: #B2A211;
    }

    .select-container[data-value="Completed"] {
        background-color: #74DE6080;
        color: #359C22;
    }

    /* File upload styling */
    label.upload-files {
        display: flex;
        align-items: center;
        gap: 5px;
        cursor: pointer;
        color: #474BC2;
    }

    label.upload-files i {
        font-size: 1rem;
    }

    .status-button {
        border: none;
        border-radius: 4px;
        padding: 5px 15px;
        color: white;
        cursor: pointer;
        font-size: 14px;
    }

    .status-button.not-started {
        background-color: #ffb9b9;
        color: #980c0c;
    }

    .status-button.pending {
        background-color: #fff06878;
        color: #b2a211;
    }

    .status-button.completed {
        background-color: #74de6080;
        color: #359c22;
    }

    /* Ensure no other CSS rules override these styles */


    /* Ensure no other CSS rules override these styles */



    /* Dropdown Card for Status */
    .status-dropdown {
        position: absolute;
        display: none;
        background-color: #fff;
        border: 1px solid #ddd;
        border-radius: 5px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        padding: 10px;
        z-index: 10;
    }

    .status-dropdown button {
        margin: 5px 0;
        width: 100%;
        text-align: left;
        padding: 5px 10px;
        border-radius: 4px;
        font-size: 14px;
    }

    .status-dropdown button:hover {
        background-color: #f0f0f0;
    }

    /* Style for time input box */
    .time-input {
        background-color: #474BC2;
        color: white;
        border: none;
        text-align: center;
        padding: 3px 6px;
        /* ลด padding */
        border-radius: 4px;
        font-weight: 500;
        width: 55px;
        /* ลดความกว้าง */
        display: inline-block;
        font-size: 0.88rem;
        /* ลด font-size ลงนิดหน่อย */
    }

    /* Placeholder styling */
    .time-input::placeholder {
        color: white;
    }

    /* Success state */
    .time-input.success {
        background-color: #474BC2;
        color: white;
        border: none;
        text-align: center;
        padding: 5px;
        border-radius: 4px;
        width: 80px;
    }

    /* Error state */
    .time-input.error {
        background-color: #f8d7da;
        /* Light red */
        color: #721c24;
        /* Dark red text */
    }

    .file-upload-area {
        border: 2px dashed #d3d9ec;
        background-color: #f5f7fe;
        border-radius: 10px;
        padding: 40px 20px;
        cursor: pointer;
        transition: background-color 0.2s ease;
    }

    .file-upload-area:hover {
        background-color: #eef2fb;
    }

    .upload-label {
        display: flex;
        flex-direction: column;
        align-items: center;
        color: #5c5f6f;
        font-weight: 500;
    }

    .upload-icon {
        background-color: white;
        border-radius: 6px;
        padding: 8px;
        margin-bottom: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .upload-text {
        font-size: 15px;
    }


    /* .file-upload-area i {
        font-size: 20px;
        margin-right: 10px;
        color: #474BC2;
    } */

    .custom-checkbox {
        appearance: none;
        -webkit-appearance: none;
        background-color: #fff;
        border: 1px solid #e0e0e0;
        /* ขอบปกติ */
        border-radius: 4px;
        width: 16px;
        height: 16px;
        cursor: pointer;
        display: inline-block;
        position: relative;
        transition: all 0.2s ease;
        margin-left: 8px;
        margin-top: 3px;
    }

    .custom-checkbox:checked {
        border-color: #3D42D9;
        /* สีฟ้าเมื่อกด */
    }

    .custom-checkbox:checked::after {
        content: '';
        position: absolute;
        left: 5px;
        top: 1px;
        width: 5px;
        height: 10px;
        border: solid #3D42D9;
        border-width: 0 2px 2px 0;
        transform: rotate(45deg);
    }

    .per-page-select {
        width: 40px;
        height: 28px;
        padding: 2px 6px;
        border: 1px solid #bbb;
        border-radius: 6px;
        font-size: 16px;
        font-weight: 500;
        color: #222;
        background-color: #fff;

        appearance: none;
        -webkit-appearance: none;

        background-image: url("data:image/svg+xml,%3Csvg width='12' height='8' viewBox='0 0 12 8' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1 1L6 6L11 1' stroke='%23999' stroke-width='1.5'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 4px center;
        background-size: 10px 6px;
        line-height: 1.2;
    }


    .custom-pagination .page-item {
        margin: 0 4px;
    }

    /* ปรับ style ทั่วไปของ page link */
    .custom-pagination .page-link {
        border: 1px solid #ccc;
        border-radius: 6px;
        padding: 4px 10px;
        font-weight: 500;
        font-size: 14px;
        color: #222;
        background-color: white;
        transition: all 0.2s;
    }

    /* ปุ่ม active */
    .custom-pagination .page-item.active .page-link {
        background-color: #474BC2;
        color: white;
        border-color: #474BC2;
    }

    /* ปุ่ม disabled (เช่น Previous ที่กดไม่ได้) */
    .custom-pagination .page-item.disabled .page-link {
        color: #bbb;
        background-color: transparent;
        border-color: transparent;
        pointer-events: none;
    }

    /* ❌ ลบกรอบเฉพาะปุ่ม Previous/Next */
    .custom-pagination .page-item.previous .page-link,
    .custom-pagination .page-item.next .page-link {
        border: none !important;
        background-color: transparent;
        padding: 4px 10px;
        color: #222;
    }

    /* เพิ่ม hover */
    .custom-pagination .page-item.previous .page-link:hover,
    .custom-pagination .page-item.next .page-link:hover {
        color: #474BC2;
    }

    /* ✅ ทำให้ปุ่ม Previous/Next เป็นสีจางเมื่อ disabled */
    .custom-pagination .page-item.previous.disabled .page-link,
    .custom-pagination .page-item.next.disabled .page-link {
        color: #bbb !important;
        pointer-events: none;
    }

    .custom-submit-btn {
        background-color: #4c53d6;
        color: #fff;
        border: none;
        padding: 6px 20px;
        border-radius: 4px;
        font-size: 16px;
        cursor: pointer;
        margin-top: 32px;
    }

    .custom-submit-btn:hover {
        background-color: #3b44c1;
    }

    .custom-add-btn {
        background-color: #4c53d6;
        color: #fff;
        border: none;
        padding: 6px 20px;
        border-radius: 4px;
        font-size: 16px;
        cursor: pointer;
    }

    .custom-add-btn:hover {
        background-color: #3b44c1;
    }



    .nav-tabs .nav-link {
        color: #000000 !important;
        font-weight: 500;
        border: none;
        border-bottom: 3px solid transparent;
        background-color: transparent;
    }

    /* ถ้า tab ถูกเลือก (active) ให้มีขีดล่างสีม่วง */
    .nav-tabs .nav-link.active {
        border-bottom: 3px solid #4c53d6;
        color: #000000 !important;
    }

    /* Container background */
    .custom-tab-container {
        background-color: #f5f7fd;
        /* สีพื้นหลังเหมือนในภาพ */
        border-radius: 6px;
        padding: 10px;
    }

    /* Default tab style */
    .nav-pills .nav-link {
        border-radius: 6px;
        padding: 6px 16px;
        font-size: 14px;
        font-weight: 500;
        color: #6c757d;
        background-color: transparent;
        transition: all 0.2s ease-in-out;
    }

    /* Active tab style */
    .nav-pills .nav-link.active {
        background-color: #ffffff;
        color: #212529;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .file-card {
        display: flex;
        align-items: center;
        background-color: #f5f7fc;
        padding: 6px 12px;
        border-radius: 8px;
        max-width: 350px;
        gap: 12px;
        /* box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05); */
        /* แนะนำเพิ่ม */
    }

    .file-icon {
        width: 48px;
        height: 48px;
        background-color: #ffffff;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .file-info {
        display: flex;
        flex-direction: column;
    }

    .file-name {
        font-weight: 600;
        font-size: 16px;
    }

    .file-meta {
        font-size: 13px;
        color: #555;
        margin-top: 2px;
    }

    .table tfoot tr td {
        border-bottom: none !important;
        /* อาจจะลดถ้าเยอะไป */
    }

    .site-type-remote {
        padding: 3px 9px;
        background-color: #BE9DFE80;
        color: #8165B7;
        border: 1px solid #8165B7;
        text-align: center;
        border-radius: 4px;
        font-size: 14px;
        display: inline-block;
        width: fit-content;
    }

    .site-type-onsite {
        padding: 3px 9px;
        background-color: #FEC79D80;
        color: #C35C18;
        border: 1px solid #C35C18;
        text-align: center;
        border-radius: 4px;
        font-size: 14px;
        display: inline-block;
        width: fit-content;
    }

    .highlight-box {
        background-color: #fff;
        border-radius: 10px;
        padding: 10px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-weight: 500;
    }

    .day-box {
        background-color: #4f46e5;
        color: #fff;
        border-radius: 6px;
        padding: 4px 10px;
        font-size: 14px;
        font-weight: 500;
    }

    /* .form-control.custom-input {
        background-color: #4f46e5;
        color: white;
        border: none;
        border-radius: 8px;
        max-width: 80px;
        text-align: center;
        font-weight: 600;
    } */

    .form-control.custom-input::placeholder {
        color: #eee;
    }

    /* .form-control.custom-input:focus {
        background-color: #4f46e5;
        color: white;
        box-shadow: none;
    } */

    .table th,
    .table td {
        vertical-align: middle;
    }

    .summary-row {
        font-weight: bold;
        background-color: #f6f8fe;
    }

    .btn-primary {
        background-color: #4f46e5;
        border: none;
        border-radius: 8px;
        padding: 8px 32px;
    }

    .btn-primary:hover {
        background-color: #474BC2;
        border-color: #474BC2;
    }

    .btn-outline-secondary {
        border-radius: 8px;
    }

    .btn-light {
        border-radius: 8px;
    }

    .calendar-icon::before {
        content: "\1F4C5";
        font-size: 1.25rem;
    }

    /* ลบเส้นตาราง */
    .table-custom td,
    .table-custom th {
        border: none !important;
    }

    /* พื้นหลังของแถว */
    .table-custom tr {
        background-color: #f6f8fe;
        border-radius: 8px;
    }

    /* ปรับ input */
    .custom-input {
        background-color: #4f46e5;
        color: white;
        font-weight: 600;
        border: none;
        border-radius: 8px;
        width: 70px;
        text-align: center;
        padding: 6px;
    }

    .custom-input:focus {
        background-color: #4f46e5;
        color: white;
        box-shadow: none;
    }

    /* สำหรับ table summary แถวล่าง */
    /* สีพื้นหลังของแถว */

    /* กล่องเงิน WFO/WFH */
    .money-box {
        background-color: #474BC2;
        color: white;
        border-radius: 6px;
        padding: 4px 8px;
        font-weight: 600;
        display: inline-block;
        text-align: center;
        min-width: 55px;
        font-size: 0.95rem;
    }

    /* กล่องจำนวนวัน WFO/WFH */
    .num-of-day {
        background-color: #ffffff;
        color: #000;
        border-radius: 6px;
        padding: 4px 8px;
        font-weight: 600;
        display: inline-block;
        text-align: center;
        min-width: 35px;
        font-size: 0.95rem;
        margin-left: 8px;
    }

    .custom-table {
        border-collapse: separate !important;
        border-spacing: 0 8px;
        /* ✅ ระยะห่างระหว่างแถว: 8px ด้านล่าง */
        background-color: #fff;
    }

    /* ลบ border */
    .custom-table td,
    .custom-table th {
        border: none !important;
    }

    /* สีพื้นแถว (ยกเว้น summary-row) */
    .custom-table td {
        background-color: rgb(243, 244, 253) !important;
        /* border-radius: 8px; */
        overflow: hidden;
    }

    /* เฉพาะแถวธรรมดา */
    .custom-table tbody .money-month-lift {
        border-top-left-radius: 8px;
        border-bottom-left-radius: 8px;
    }

    .custom-table tbody .money-month-right {
        border-top-right-radius: 8px;
        border-bottom-right-radius: 8px;
    }

    /* แถว SUMMARY ใช้พื้นขาว */
    .summary-row td.summary {
        background-color: #ffffff !important;
        font-weight: 700;
    }


    .calendar-dropdown {
        position: absolute;
        top: 100%;
        left: 0;
        z-index: 10;
        width: 220px;
        border: 1px solid #ccc;
        max-height: 250px;
        overflow-y: auto;
    }

    .custom-badge {
        background-color: #b4bcea;
        /* สีฟ้าอ่อนใกล้เคียง */
        color: #333;
        /* สีตัวอักษร */
        padding: 4px 8px;
        margin: 4px;
        font-size: 1rem;
        font-weight: 500;
        border-radius: 4px;
        display: inline-block;
    }

    .custom-box {
        border: 1px solid #000;
        padding: 10px;
        border-radius: 4px;
        width: 100px;
        /* ✅ แคบลง */
        background-color: #fff;
    }

    .label {
        font-weight: 500;
        margin-bottom: 4px;
    }

    .amount-box {
        background-color: #b4bcea;
        color: #333;
        padding: 4px 12px;
        font-weight: bold;
        font-size: 1.1rem;
        border-radius: 4px;
        display: inline-block;
        margin-bottom: 4px;
    }

    .day-count {
        font-size: 0.9rem;
        color: #333;
    }

    .summary-wrapper {
        background-color: rgb(243, 244, 253);
        /* ฟ้าอ่อนมาก */
    }

    .summary-box {
        background-color: #fff;
        border-radius: 4px;
        padding: 10px 16px;
        min-width: 200px;
        max-width: 220px;
        flex: 1;
        display: flex;
        justify-content: space-between;
        align-items: center;
        /* box-shadow: 0 0 0 1px rgba(0, 0, 0, 0.05); */
        /* เพิ่มเงาอ่อน ๆ */
        font-size: 0.95rem;
    }

    .filter-btn-custom {
        background-color: #ffffff;
        border: 1px solid #bbb;
        border-radius: 4px;
        padding: 8px 16px;
        font-weight: 500;
        color: #333;
        display: flex;
        align-items: center;
        font-size: 1rem;
    }

    .filter-btn-custom i {
        font-size: 1.3rem;
    }

    .filter-btn-custom:hover {
        background-color: #f7f8fc;
        /* สีอ่อนลงเล็กน้อย */
        border: 1px solid #999;
        /* ✅ ให้ขอบยังคงอยู่ */
    }

    .btn-xs-custom {
        font-size: 0.75rem;
        /* ขนาดตัวอักษรเล็ก */
        padding: 4px 8px;
        /* ลด padding */
        line-height: 1.2;
        border-radius: 4px;
    }

    .custom-card-feedback {
        border: none;
        border-radius: 4px;
        background-color: rgb(243, 244, 253);
        /* box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); */
        /* padding: 20px; */
        padding-top: 30px;
        max-width: 500px;
        /* margin-bottom: 20px; */
    }

    .custom-hr {
        border: none;
        border-top: 2px solid #333;
        opacity: 0.6;
        margin-top: 0;
    }
</style>
</style>
@endsection

@section('content')
<!-- Navbar -->
@include('layouts.dashboard_before_approve.navbar')




<!-- Main Container -->
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        @include('layouts.dashboard_before_approve.sidebar')

        <div class="col-md-8 content" style="margin-left: 20px;">
            <div class="card">
                <h3 class="fw-bold ms-4">REPORT</h3>
                <!-- Tabs Navigation -->
                <ul class="nav nav-tabs" id="reportTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link ms-2" id="daily-report-tab" data-bs-toggle="tab" data-bs-target="#daily-report" type="button" role="tab" aria-controls="daily-report" aria-selected="true">Daily Report</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="allowance-report-tab" data-bs-toggle="tab" data-bs-target="#allowance-report" type="button" role="tab" aria-controls="allowance-report" aria-selected="false">Allowance Report</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="feedback-report-tab" data-bs-toggle="tab" data-bs-target="#feedback-report" type="button" role="tab" aria-controls="feedback-report" aria-selected="false">Feedback Report</button>
                    </li>

                    {{-- ✅ เพิ่ม Calculate Allowance ตรงนี้ --}}
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="Calculate-report-tab" data-bs-toggle="tab" data-bs-target="#Calculate-report" type="button" role="tab" aria-controls="Calculate-report" aria-selected="false">
                            Calculate Allowance
                        </button>
                    </li>
                </ul>

                <!-- Tabs Content -->
                <div class="tab-content" id="reportTabsContent">
                    <!-- Daily Report Tab -->
                    <div class="tab-pane fade show" id="daily-report" role="tabpanel" aria-labelledby="daily-report-tab">
                        <div>
                            <div style="display:flex; justify-content: space-between; align-items: center;">
                                <div class="d-flex align-items-center gap-3 flex-wrap mt-3">
                                    <h4 class="fw-bold ms-4">HISTORY</h4>

                                    <!-- Sub-tabs for Morning, Before Lunch, and Evening -->
                                    <ul class="nav nav-pills custom-tab-container mb-3" id="dailyReportTabs" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="morning-tab" data-bs-toggle="pill" data-bs-target="#morning" type="button" role="tab" aria-controls="morning" aria-selected="true">Morning</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="before-lunch-tab" data-bs-toggle="pill" data-bs-target="#before-lunch" type="button" role="tab" aria-controls="before-lunch" aria-selected="false">Before Lunch</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="evening-tab" data-bs-toggle="pill" data-bs-target="#evening" type="button" role="tab" aria-controls="evening" aria-selected="false">Evening</button>
                                        </li>
                                    </ul>

                                </div>

                                <!-- Add Report Button -->
                                <div class="d-flex justify-content-center me-4">
                                    <button class="custom-add-btn" id="addReportButton">Add Report</button>
                                </div>
                            </div>

                            <!-- Sub-tabs content -->
                            <div class="tab-content" id="dailyReportTabsContent">
                                <!-- Morning Tab Content -->
                                <div class="tab-pane fade show active" id="morning" role="tabpanel" aria-labelledby="morning-tab">
                                    <table class="table" id="morning-table">
                                        <thead>
                                            <tr>
                                                <th style="padding-left: 25px;">Title</th>
                                                <th>Note</th>
                                                <th>Date/Time</th>
                                                <th>Files</th>
                                                <th style="width:40px;"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($morningReports as $report)
                                            <tr data-id="{{ $report->id }}">
                                                <td style="padding-left: 25px;">{{ $report->title }}</td>
                                                <td>{!! nl2br(e($report->note ?: '-')) !!}</td>
                                                <td>{{ $report->created_at->format('j M Y, H:i:s') }}
                                                    <!-- <i class="bi bi-info-circle" title="Last updated: {{ $report->updated_at->format('j M Y, H:i') }}"></i> -->
                                                </td>
                                                <td>
                                                    @if($report->files->isNotEmpty())
                                                    @foreach($report->files as $file)
                                                    <div class="d-flex gap-2 mb-2">
                                                        <i class="bi bi-file-earmark" style="font-size: 18px; color: #000; padding-top: 5px;"></i>
                                                        <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank"
                                                            style="color: #000; text-decoration: none;">
                                                            {{ $file->file_name }}
                                                        </a>
                                                    </div>
                                                    @endforeach
                                                    @else
                                                    -
                                                    @endif
                                                </td>
                                                {{-- ✅ OPTIONS --}}
                                                <td style="position: relative;">
                                                    <button type="button" class="btn p-0 options-btn">
                                                        <i class="bi bi-three-dots-vertical"></i>
                                                    </button>

                                                    <div class="options-box shadow-sm bg-white rounded" style="display:none; position:absolute; top:100%; right:0; z-index:10; min-width: 120px; border:1px solid #ccc;">
                                                        <ul class="list-unstyled mb-0">
                                                            <li class="px-2 py-2 edit-option" style="cursor:pointer;">
                                                                <i class="bi bi-pen me-2"></i> Edit
                                                            </li>
                                                            <li class="px-2 py-2 cancel-option" style="cursor:pointer;">
                                                                <i class="bi bi-trash me-2"></i> Remove
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="6" class="text-center" style="padding-bottom: 0;">
                                                    <div class="pagination-container d-flex justify-content-between align-items-center">

                                                        <!-- ✅ Days per page -->
                                                        <div class="ms-3">
                                                            <span class="text-dark fw-medium">Days per page</span>
                                                            <select id="perPageSelect-morning" data-tab="morning" onchange="submitPerPage(this)" class="per-page-select ms-2">
                                                                <option value="6" {{ request('morning_per_page') == 6 ? 'selected' : '' }}>6</option>
                                                                <option value="10" {{ request('morning_per_page') == 10 ? 'selected' : '' }}>10</option>
                                                                <option value="20" {{ request('morning_per_page') == 20 ? 'selected' : '' }}>20</option>
                                                                <option value="all" {{ request('morning_per_page') === 'all' ? 'selected' : '' }}>All</option>
                                                            </select>

                                                        </div>

                                                        <!-- ✅ Pagination -->
                                                        <div>
                                                            <ul class="pagination custom-pagination justify-content-center mb-0">

                                                                {{-- Previous --}}
                                                                <li class="page-item previous {{ $morningPage <= 1 ? 'disabled' : '' }}">
                                                                    <a class="page-link" href="{{ $morningPage > 1 
                ? route('intern.report.index', [
                    'morning_page' => $morningPage - 1,
                    'before_lunch_page' => $beforeLunchPage,
                    'evening_page' => $eveningPage,
                    'morning_per_page' => request('morning_per_page')
                ]) 
                : '#' }}">
                                                                        <i class="bi bi-chevron-left"></i> <span>Previous</span>
                                                                    </a>
                                                                </li>

                                                                {{-- Page numbers --}}
                                                                @for ($i = 1; $i <= $morningTotalPages; $i++)
                                                                    @if ($i==1 || $i==$morningTotalPages || abs($i - $morningPage) <=1)
                                                                    <li class="page-item {{ $i == $morningPage ? 'active' : '' }}">
                                                                    <a class="page-link" href="{{ route('intern.report.index', [
                        'morning_page' => $i,
                        'before_lunch_page' => $beforeLunchPage,
                        'evening_page' => $eveningPage,
                        'morning_per_page' => request('morning_per_page')
                    ]) }}">{{ $i }}</a>
                                                                    </li>
                                                                    @elseif ($i == 2 && $morningPage > 3)
                                                                    <li class="page-item disabled"><span class="page-link">…</span></li>
                                                                    @elseif ($i == $morningTotalPages - 1 && $morningPage < $morningTotalPages - 2)
                                                                        <li class="page-item disabled"><span class="page-link">…</span></li>
                                                                        @endif
                                                                        @endfor

                                                                        {{-- Next --}}
                                                                        <li class="page-item next {{ $morningPage >= $morningTotalPages ? 'disabled' : '' }}">
                                                                            <a class="page-link" href="{{ $morningPage < $morningTotalPages 
                ? route('intern.report.index', [
                    'morning_page' => $morningPage + 1,
                    'before_lunch_page' => $beforeLunchPage,
                    'evening_page' => $eveningPage,
                    'morning_per_page' => request('morning_per_page')
                ])
                : '#' }}">
                                                                                <span>Next</span> <i class="bi bi-chevron-right"></i>
                                                                            </a>
                                                                        </li>

                                                            </ul>
                                                        </div>

                                                    </div>
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>

                                <!-- Before Lunch Tab Content -->
                                <div class="tab-pane fade" id="before-lunch" role="tabpanel" aria-labelledby="before-lunch-tab">
                                    <table class="table" id="before-lunch-table">
                                        <thead>
                                            <tr>
                                                <th style="padding-left: 25px;">Title</th>
                                                <th>Note</th>
                                                <th>Date/Time</th>
                                                <th>Files</th>
                                                <th style="width:40px;"></th> {{-- ✅ ปุ่ม options --}}
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($beforeLunchReports as $report)
                                            <tr data-id="{{ $report->id }}">
                                                <td style="padding-left: 25px;">{{ $report->title }}</td>
                                                <td>{!! nl2br(e($report->note ?: '-')) !!}</td>
                                                <td>{{ $report->created_at->format('j M Y, H:i:s') }}</td>
                                                <td>
                                                    @if($report->files->isNotEmpty())
                                                    @foreach($report->files as $file)
                                                    <div class="d-flex gap-2 mb-2">
                                                        <i class="bi bi-file-earmark" style="font-size: 18px; color: #000; padding-top: 5px;"></i>
                                                        <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank"
                                                            style="color: #000; text-decoration: none;">
                                                            {{ $file->file_name }}
                                                        </a>
                                                    </div>
                                                    @endforeach
                                                    @else
                                                    -
                                                    @endif
                                                </td>
                                                {{-- ✅ OPTIONS --}}
                                                <td style="position: relative;">
                                                    <button type="button" class="btn p-0 options-btn">
                                                        <i class="bi bi-three-dots-vertical"></i>
                                                    </button>

                                                    <div class="options-box shadow-sm bg-white rounded" style="display:none; position:absolute; top:100%; right:0; z-index:10; min-width: 120px; border:1px solid #ccc;">
                                                        <ul class="list-unstyled mb-0">
                                                            <li class="px-2 py-2 edit-option" style="cursor:pointer;">
                                                                <i class="bi bi-pen me-2"></i> Edit
                                                            </li>
                                                            <li class="px-2 py-2 cancel-option" style="cursor:pointer;">
                                                                <i class="bi bi-trash me-2"></i> Remove
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="6" class="text-center" style="padding-bottom: 0;">
                                                    <div class="pagination-container d-flex justify-content-between align-items-center">
                                                        <!-- Days per page -->
                                                        <div class="ms-3">
                                                            <span class="text-dark fw-medium">Days per page</span>
                                                            <select id="perPageSelect-before_lunch" data-tab="before_lunch" onchange="submitPerPage(this)" class="per-page-select ms-2">
                                                                <option value="6" {{ request('before_lunch_per_page') == 6 ? 'selected' : '' }}>6</option>
                                                                <option value="10" {{ request('before_lunch_per_page') == 10 ? 'selected' : '' }}>10</option>
                                                                <option value="20" {{ request('before_lunch_per_page') == 20 ? 'selected' : '' }}>20</option>
                                                                <option value="all" {{ request('before_lunch_per_page') === 'all' ? 'selected' : '' }}>All</option>
                                                            </select>
                                                        </div>

                                                        <!-- Pagination -->
                                                        <div>
                                                            <ul class="pagination custom-pagination justify-content-center mb-0">
                                                                {{-- Previous --}}
                                                                <li class="page-item previous {{ $beforeLunchPage <= 1 ? 'disabled' : '' }}">
                                                                    <a class="page-link" href="{{ $beforeLunchPage > 1 
                                ? route('intern.report.index', [
                                    'morning_page' => $morningPage,
                                    'before_lunch_page' => $beforeLunchPage - 1,
                                    'evening_page' => $eveningPage,
                                    'before_lunch_per_page' => request('before_lunch_per_page')
                                ])
                                : '#' }}">
                                                                        <i class="bi bi-chevron-left"></i> <span>Previous</span>
                                                                    </a>
                                                                </li>

                                                                {{-- Page numbers --}}
                                                                @for ($i = 1; $i <= $beforeLunchTotalPages; $i++)
                                                                    @if ($i==1 || $i==$beforeLunchTotalPages || abs($i - $beforeLunchPage) <=1)
                                                                    <li class="page-item {{ $i == $beforeLunchPage ? 'active' : '' }}">
                                                                    <a class="page-link" href="{{ route('intern.report.index', [
                                        'morning_page' => $morningPage,
                                        'before_lunch_page' => $i,
                                        'evening_page' => $eveningPage,
                                        'before_lunch_per_page' => request('before_lunch_per_page')
                                    ]) }}">{{ $i }}</a>
                                                                    </li>
                                                                    @elseif ($i == 2 && $beforeLunchPage > 3)
                                                                    <li class="page-item disabled"><span class="page-link">…</span></li>
                                                                    @elseif ($i == $beforeLunchTotalPages - 1 && $beforeLunchPage < $beforeLunchTotalPages - 2)
                                                                        <li class="page-item disabled"><span class="page-link">…</span></li>
                                                                        @endif
                                                                        @endfor

                                                                        {{-- Next --}}
                                                                        <li class="page-item next {{ $beforeLunchPage >= $beforeLunchTotalPages ? 'disabled' : '' }}">
                                                                            <a class="page-link" href="{{ $beforeLunchPage < $beforeLunchTotalPages 
                                ? route('intern.report.index', [
                                    'morning_page' => $morningPage,
                                    'before_lunch_page' => $beforeLunchPage + 1,
                                    'evening_page' => $eveningPage,
                                    'before_lunch_per_page' => request('before_lunch_per_page')
                                ])
                                : '#' }}">
                                                                                <span>Next</span> <i class="bi bi-chevron-right"></i>
                                                                            </a>
                                                                        </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tfoot>

                                    </table>
                                </div>


                                <!-- Evening Tab Content -->
                                <div class="tab-pane fade" id="evening" role="tabpanel" aria-labelledby="evening-tab">
                                    <table class="table" id="evening-table">
                                        <thead>
                                            <tr>
                                                <th style="padding-left: 25px;">Title</th>
                                                <th>Note</th>
                                                <th>Date/Time</th>
                                                <th>Files</th>
                                                <th style="width:40px;"></th> {{-- ✅ ปุ่ม Options --}}
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($eveningReports as $report)
                                            <tr data-id="{{ $report->id }}">
                                                <td style="padding-left: 25px;">{{ $report->title }}</td>
                                                <td>{!! nl2br(e($report->note ?: '-')) !!}</td>
                                                <td>{{ $report->created_at->format('j M Y, H:i:s') }}</td>
                                                <td>
                                                    @if($report->files->isNotEmpty())
                                                    @foreach($report->files as $file)
                                                    <div class="d-flex gap-2 mb-2">
                                                        <i class="bi bi-file-earmark" style="font-size: 18px; color: #000; padding-top: 5px;"></i>
                                                        <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank"
                                                            style="color: #000; text-decoration: none;">
                                                            {{ $file->file_name }}
                                                        </a>
                                                    </div>
                                                    @endforeach
                                                    @else
                                                    -
                                                    @endif
                                                </td>
                                                {{-- ✅ OPTIONS --}}
                                                <td style="position: relative;">
                                                    <button type="button" class="btn p-0 options-btn">
                                                        <i class="bi bi-three-dots-vertical"></i>
                                                    </button>

                                                    <div class="options-box shadow-sm bg-white rounded" style="display:none; position:absolute; top:100%; right:0; z-index:10; min-width: 120px; border:1px solid #ccc;">
                                                        <ul class="list-unstyled mb-0">
                                                            <li class="px-2 py-2 edit-option" style="cursor:pointer;">
                                                                <i class="bi bi-pen me-2"></i> Edit
                                                            </li>
                                                            <li class="px-2 py-2 cancel-option" style="cursor:pointer;">
                                                                <i class="bi bi-trash me-2"></i> Remove
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="6" class="text-center" style="padding-bottom: 0;">
                                                    <div class="pagination-container d-flex justify-content-between align-items-center">
                                                        <!-- Days per page -->
                                                        <div class="ms-3">
                                                            <span class="text-dark fw-medium">Days per page</span>
                                                            <select id="perPageSelect-evening" data-tab="evening" onchange="submitPerPage(this)" class="per-page-select ms-2">
                                                                <option value="6" {{ request('evening_per_page') == 6 ? 'selected' : '' }}>6</option>
                                                                <option value="10" {{ request('evening_per_page') == 10 ? 'selected' : '' }}>10</option>
                                                                <option value="20" {{ request('evening_per_page') == 20 ? 'selected' : '' }}>20</option>
                                                                <option value="all" {{ request('evening_per_page') === 'all' ? 'selected' : '' }}>All</option>
                                                            </select>

                                                        </div>

                                                        <!-- Pagination -->
                                                        <div>
                                                            <ul class="pagination custom-pagination justify-content-center mb-0">
                                                                {{-- Previous --}}
                                                                <li class="page-item previous {{ $eveningPage <= 1 ? 'disabled' : '' }}">
                                                                    <a class="page-link" href="{{ $eveningPage > 1 
                                ? route('intern.report.index', [
                                    'morning_page' => $morningPage,
                                    'before_lunch_page' => $beforeLunchPage,
                                    'evening_page' => $eveningPage - 1,
                                    'evening_per_page' => request('evening_per_page')
                                ])
                                : '#' }}">
                                                                        <i class="bi bi-chevron-left"></i> <span>Previous</span>
                                                                    </a>
                                                                </li>

                                                                {{-- Page numbers --}}
                                                                @for ($i = 1; $i <= $eveningTotalPages; $i++)
                                                                    @if ($i==1 || $i==$eveningTotalPages || abs($i - $eveningPage) <=1)
                                                                    <li class="page-item {{ $i == $eveningPage ? 'active' : '' }}">
                                                                    <a class="page-link" href="{{ route('intern.report.index', [
                                        'morning_page' => $morningPage,
                                        'before_lunch_page' => $beforeLunchPage,
                                        'evening_page' => $i,
                                        'evening_per_page' => request('evening_per_page')
                                    ]) }}">{{ $i }}</a>
                                                                    </li>
                                                                    @elseif ($i == 2 && $eveningPage > 3)
                                                                    <li class="page-item disabled"><span class="page-link">…</span></li>
                                                                    @elseif ($i == $eveningTotalPages - 1 && $eveningPage < $eveningTotalPages - 2)
                                                                        <li class="page-item disabled"><span class="page-link">…</span></li>
                                                                        @endif
                                                                        @endfor

                                                                        {{-- Next --}}
                                                                        <li class="page-item next {{ $eveningPage >= $eveningTotalPages ? 'disabled' : '' }}">
                                                                            <a class="page-link" href="{{ $eveningPage < $eveningTotalPages 
                                ? route('intern.report.index', [
                                    'morning_page' => $morningPage,
                                    'before_lunch_page' => $beforeLunchPage,
                                    'evening_page' => $eveningPage + 1,
                                    'evening_per_page' => request('evening_per_page')
                                ])
                                : '#' }}">
                                                                                <span>Next</span> <i class="bi bi-chevron-right"></i>
                                                                            </a>
                                                                        </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tfoot>

                                    </table>
                                </div>

                            </div>
                        </div>

                        <!-- Add Report Panel -->
                        <div id="addReportPanel" style="position: fixed; top: 0; right: -100%; height: 100%; width: 400px; background: #ffffff; box-shadow: -2px 0 5px rgba(0,0,0,0.2); transition: all 0.3s; z-index: 1050; overflow-y: auto;">
                            <div class="p-4">
                                <button class="btn-close float-end" id="closePanel"></button>
                                <h4 class="fw-bold">DAILY REPORT</h4>
                                <form id="addReportForm" action="{{ route('intern.daily_reports.store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="report_id" id="reportIdInput">
                                    <!-- ✅ Profile -->
                                    <div class="profile-card d-flex align-items-center mb-4"
                                        style="background-color: #f3f5fc; padding: 10px; border-radius: 10px; gap: 15px;">
                                        <img src="{{ $avatarUrl }}" alt="Profile"
                                            style="width: 50px; height: 50px; border-radius: 50%;">
                                        <div class="flex-grow-1">
                                            <p class="mb-0 fw-bold" style="font-size: 16px;">{{ $fullName }}</p>
                                            <small>{{ $positionTitle }}</small>
                                        </div>
                                        <span class="badge text-black" style="background-color:#B1BBE7; border-radius:4px;">Intern</span>
                                    </div>

                                    <div class="mb-3">
                                        <label for="title" class="form-label fw-bold">TITLE</label>
                                        <!-- แสดงหัวข้อ -->
                                        <p id="title" class="form-control" style="border: none;">Morning Report</p>
                                        <input type="hidden" name="title" id="titleInput" value="Morning Report">
                                    </div>
                                    <div class="mb-3">
                                        <label for="note" class="form-label fw-bold">NOTE</label>
                                        <textarea id="note" name="note" class="form-control" rows="4" required></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="file" class="form-label fw-bold">FILES</label>
                                        <div id="file-upload-area" class="file-upload-area text-center">
                                            <input type="file" id="file" name="files[]" multiple hidden>
                                            <div class="upload-label">
                                                <div class="upload-icon">
                                                    <i class="bi bi-upload" style="font-size: 20px;"></i>
                                                </div>
                                                <div class="upload-text">
                                                    Click to upload or drag and drop
                                                </div>
                                            </div>
                                            <p id="file-name" class="mt-2 text-muted" style="font-size: 14px;">No file selected</p>
                                        </div>

                                        <!-- ✅ รายการไฟล์เดิม -->
                                        <div id="existing-files" class="mt-3"></div>
                                    </div>


                                    <div class="d-flex justify-content-end">
                                        <button type="submit" class="custom-submit-btn">Submit</button>
                                    </div>
                                </form>
                                <form id="report-delete-form" method="POST" style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </div>
                    </div>


                    <!-- Allowance Report Tab -->
                    <div class="tab-pane fade" id="allowance-report" role="tabpanel" aria-labelledby="allowance-report-tab">
                        <div class="card">
                            <h4 class="fw-bold">December 2024</h4>
                            <div class="d-flex justify-content-between mb-3">
                                <div class="p-3 text-center" style="background-color: #eef3fb; border-radius: 4px;">
                                    <h5>On-site</h5>
                                    <p>6 Days</p>
                                </div>
                                <div class="p-3 text-center" style="background-color: #eef3fb; border-radius: 4px;">
                                    <h5>Work From Home</h5>
                                    <p>13 Days</p>
                                </div>
                                <div class="p-3 text-center" style="background-color: #eef3fb; border-radius: 4px;">
                                    <h5>Total Days</h5>
                                    <p>19 Days</p>
                                </div>
                            </div>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th>Time In</th>
                                        <th>Time Out</th>
                                        <th>Allowance</th>
                                        <th>Total Allowance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>12th Dec 2024</td>
                                        <td>Office</td>
                                        <td>8:30</td>
                                        <td>17:30</td>
                                        <td>150 BAHT</td>
                                        <td>150 BAHT</td>
                                    </tr>
                                    <tr>
                                        <td>18th Dec 2024</td>
                                        <td>Office</td>
                                        <td>8:30</td>
                                        <td>17:30</td>
                                        <td>150 BAHT</td>
                                        <td>300 BAHT</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>



                    <!-- Feedback Report Tab -->
                    <div class="tab-pane fade" id="feedback-report" role="tabpanel" aria-labelledby="feedback-report-tab">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="custom-card-feedback p-3" style="margin: 50px 0px 50px 50px;">
                                    <div class="px-2">
                                        <!-- Title + Badge -->
                                        <div class="d-flex justify-content-between align-items-center py-2">
                                            <h5 class="fw-bold text-uppercase mb-0">One Week Feedback</h5>
                                            <p class="custom-badge-status mt-1" style="font-weight:bold;">
                                                {{ $feedbackStatusWeek === 'done' ? 'Done' : 'In-progress' }}
                                            </p>
                                        </div>

                                        <!-- Line -->
                                        <hr class="custom-hr">
                                        <!-- One Week Feedback Form -->
                                        <form method="POST" action="{{ route('intern.feedback.save') }}">
                                            @csrf
                                            <input type="hidden" name="application_id" value="{{ $application->id }}">
                                            <input type="hidden" name="feedback_type" value="week_1">

                                            <div class="mb-3">
                                                <label class="form-label">What did you get from your internship in the past one week?</label>
                                                <textarea name="question_1" class="form-control" rows="3" required>{{ $weekFeedback->question_1 ?? '' }}</textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">In what areas have they developed their skills?</label>
                                                <textarea name="question_2" class="form-control" rows="3" required>{{ $weekFeedback->question_2 ?? '' }}</textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">To what extent the internship is as expected?</label>
                                                <textarea name="question_3" class="form-control" rows="3" required>{{ $weekFeedback->question_3 ?? '' }}</textarea>
                                            </div>
                                            <button type="submit" class="btn btn-primary">Submit</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="custom-card-feedback p-3" style="margin: 50px 50px 50px 0px">
                                    <div class="px-2">
                                        <!-- Title + Badge -->
                                        <div class="d-flex justify-content-between align-items-center py-2">
                                            <h5 class="fw-bold text-uppercase mb-0">One Month Feedback</h5>
                                            <p class="custom-badge-status mt-1" style="font-weight:bold;">
                                                {{ $feedbackStatusMonth === 'done' ? 'Done' : 'In-progress' }}
                                            </p>
                                        </div>

                                        <!-- Line -->
                                        <hr class="custom-hr">

                                        <!-- One Month Feedback Form -->
                                        <form method="POST" action="{{ route('intern.feedback.save') }}">
                                            @csrf
                                            <input type="hidden" name="application_id" value="{{ $application->id }}">
                                            <input type="hidden" name="feedback_type" value="month_1">

                                            <div class="mb-3">
                                                <label class="form-label">What did you get from your internship in the past one month?</label>
                                                <textarea name="question_1" class="form-control" rows="3" required>{{ $monthFeedback->question_1 ?? '' }}</textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">In what areas have they developed their skills?</label>
                                                <textarea name="question_2" class="form-control" rows="3" required>{{ $monthFeedback->question_2 ?? '' }}</textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">To what extent the internship is as expected?</label>
                                                <textarea name="question_3" class="form-control" rows="3" required>{{ $monthFeedback->question_3 ?? '' }}</textarea>
                                            </div>
                                            <button type="submit" class="btn btn-primary">Submit</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>



</div>
@endsection


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const menuItems = document.querySelectorAll('.menu-item');
        const panel = document.getElementById('addReportPanel');
        const openBtn = document.getElementById('addReportButton');
        const closeBtn = document.getElementById('closePanel');
        const form = document.getElementById("addReportForm");
        const fileUploadArea = document.getElementById("file-upload-area");
        const fileInput = document.getElementById("file");
        const fileNameDisplay = document.getElementById("file-name");
        const titleElement = document.getElementById("title");
        const hiddenTitleInput = document.getElementById("titleInput");

        // ✅ Remember active menu
        const activePage = localStorage.getItem('activeMenu');
        if (activePage) {
            menuItems.forEach(menu => {
                const href = new URL(menu.href, window.location.origin).pathname;
                if (href === activePage) {
                    menu.classList.add('active');
                    const icon = menu.querySelector('i');
                    if (icon) icon.style.color = 'white';
                }
            });
        }

        // ✅ เมื่อคลิกเมนู ให้จำไว้ใน localStorage
        // menuItems.forEach(item => {
        //     item.addEventListener('click', function() {
        //         menuItems.forEach(i => i.classList.remove('active')); // ลบ active เดิมก่อน
        //         this.classList.add('active');
        //         const icon = this.querySelector('i');
        //         if (icon) icon.style.color = 'white';

        //         const href = new URL(this.href, window.location.origin).pathname;
        //         localStorage.setItem('activeMenu', href);
        //     });
        // });

        // ✅ Restore main tab
        const lastTabId = localStorage.getItem("lastReportTab");
        setTimeout(() => {
            if (lastTabId) {
                const lastTabButton = document.getElementById(lastTabId);
                if (lastTabButton) {
                    new bootstrap.Tab(lastTabButton).show();
                }
            } else {
                const defaultTab = document.querySelector("#reportTabs .nav-link");
                if (defaultTab) {
                    new bootstrap.Tab(defaultTab).show();
                }
            }
        }, 100);

        // ✅ Save main tab
        document.querySelectorAll('#reportTabs .nav-link').forEach(tabBtn => {
            tabBtn.addEventListener('shown.bs.tab', function() {
                const tabId = this.getAttribute('id');
                localStorage.setItem('lastReportTab', tabId);
            });
        });

        // ✅ Restore sub-tab (only if in Daily tab)
        setTimeout(() => {
            const activeMainTab = document.querySelector('#daily-report');
            if (activeMainTab && activeMainTab.classList.contains('active')) {
                const lastDailySubTab = localStorage.getItem("lastDailySubTab");
                if (lastDailySubTab) {
                    const subTabBtn = document.getElementById(lastDailySubTab);
                    if (subTabBtn) {
                        new bootstrap.Tab(subTabBtn).show();
                    }
                }
            }
        }, 150); // delay มากกว่าหลักนิดเพื่อให้ main tab loaded

        // ✅ Save sub-tab
        document.querySelectorAll('#dailyReportTabs .nav-link').forEach(btn => {
            btn.addEventListener('shown.bs.tab', function() {
                const tabId = this.getAttribute('id');
                localStorage.setItem("lastDailySubTab", tabId);
            });
        });

        // ✅ Open panel and set report title
        if (openBtn && panel) {
            openBtn.addEventListener('click', () => {
                const activeMainTab = document.querySelector("#reportTabs .nav-link.active");
                if (!activeMainTab) return alert("No active tab found.");

                let reportTitle = activeMainTab.innerText.trim();

                // ✅ ถ้าเป็น Daily Report → เช็คชื่อ sub-tab ด้วย
                const isDaily = activeMainTab.getAttribute("data-bs-target") === "#daily-report";
                if (isDaily) {
                    const activeSubTab = document.querySelector("#dailyReportTabs .nav-link.active");
                    if (activeSubTab) {
                        reportTitle = activeSubTab.innerText.trim();
                    }
                }

                const finalTitle = reportTitle + " Report";

                // ✅ ตั้งหัวข้อ
                if (titleElement) titleElement.textContent = finalTitle;
                if (hiddenTitleInput) hiddenTitleInput.value = finalTitle;

                // ✅ เคลียร์ค่าฟอร์ม
                document.getElementById('reportIdInput').value = '';
                document.getElementById('note').value = '';
                document.getElementById('file').value = '';
                document.getElementById('file-name').textContent = 'No file selected';
                const existingFilesContainer = document.getElementById('existing-files');
                if (existingFilesContainer) existingFilesContainer.innerHTML = '';

                // ✅ เปิด panel
                localStorage.setItem("lastReportTab", activeMainTab.getAttribute("id"));
                panel.style.right = "0";
            });
        }


        // ✅ Close panel
        if (closeBtn && panel) {
            closeBtn.addEventListener('click', () => {
                panel.style.right = "-100%";
            });
        }

        // ✅ Drag & Drop for file upload
        if (fileUploadArea && fileInput && fileNameDisplay) {
            fileUploadArea.addEventListener("dragover", (e) => {
                e.preventDefault();
                fileUploadArea.classList.add("dragover");
            });

            fileUploadArea.addEventListener("dragleave", () => {
                fileUploadArea.classList.remove("dragover");
            });

            fileUploadArea.addEventListener("drop", (e) => {
                e.preventDefault();
                fileUploadArea.classList.remove("dragover");

                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    fileInput.files = files;
                    fileNameDisplay.textContent = `Selected file: ${files[0].name}`;
                }
            });

            fileUploadArea.addEventListener("click", () => {
                fileInput.click();
            });

            fileInput.addEventListener("change", () => {
                if (fileInput.files.length > 0) {
                    fileNameDisplay.textContent = `Selected file: ${fileInput.files[0].name}`;
                } else {
                    fileNameDisplay.textContent = "No file selected";
                }
            });
        }

        // ✅ Form submission
        if (form) {
            form.addEventListener("submit", () => {
                const activeMainTab = document.querySelector("#reportTabs .nav-link.active");
                if (activeMainTab) {
                    localStorage.setItem("lastReportTab", activeMainTab.getAttribute("id"));
                }

                const activeSubTab = document.querySelector("#dailyReportTabs .nav-link.active");
                if (activeSubTab) {
                    localStorage.setItem("lastDailySubTab", activeSubTab.getAttribute("id"));
                }

                panel.style.right = "-100%";
            });
        }
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // ✅ จัดการเมื่อกดปุ่ม 3 จุด
        document.querySelectorAll('.options-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const optionsBox = btn.nextElementSibling;

                // ปิดเมนูอื่น ๆ ก่อน
                document.querySelectorAll('.options-box').forEach(box => {
                    if (box !== optionsBox) {
                        box.style.display = 'none';
                    }
                });

                // toggle ตัวเอง
                optionsBox.style.display = optionsBox.style.display === 'block' ? 'none' : 'block';
            });
        });

        // ✅ จัดการเมื่อกด Edit
        document.querySelectorAll('.edit-option').forEach(item => {
            item.addEventListener('click', function() {
                const row = this.closest('tr');
                const reportId = row.dataset.id;
                const note = row.querySelector('td:nth-child(2)').innerText.trim();

                // เปิด panel
                const panel = document.getElementById('addReportPanel');
                if (panel) panel.style.right = "0";

                // ใส่ข้อมูลในฟอร์ม
                document.getElementById('reportIdInput').value = reportId;
                document.getElementById('note').value = note === '-' ? '' : note;

                // ตั้งชื่อ Title จาก Sub-tab
                const activeSubTab = document.querySelector("#dailyReportTabs .nav-link.active");
                const tabTitle = activeSubTab?.innerText.trim() || "Daily";
                const finalTitle = tabTitle + " Report";

                document.getElementById("title").textContent = finalTitle;
                document.getElementById("titleInput").value = finalTitle;

                fetch(`/intern/reports/${reportId}/files`)
                    .then(res => res.json())
                    .then(files => {
                        const container = document.getElementById('existing-files');
                        container.innerHTML = '';

                        if (!files.length) {
                            container.innerHTML = '<p class="text-muted">No existing files.</p>';
                            return;
                        }

                        files.forEach(file => {
                            const {
                                file_path,
                                original_file_name,
                                file_size_bytes
                            } = file;

                            const fileExt = original_file_name.split('.').pop().toLowerCase();
                            const iconClass = {
                                pdf: 'bi bi-file-earmark-pdf',
                                zip: 'bi bi-file-earmark-zip',
                                doc: 'bi bi-file-earmark-word',
                                docx: 'bi bi-file-earmark-word',
                                jpg: 'bi bi-file-earmark-image',
                                jpeg: 'bi bi-file-earmark-image',
                                png: 'bi bi-file-earmark-image'
                            } [fileExt] || 'bi bi-file-earmark';

                            // ✅ แปลงขนาดไฟล์ (เช็คก่อนว่าเป็นตัวเลข)
                            let fileSize = 'Unknown';
                            if (typeof file_size_bytes === 'number' && !isNaN(file_size_bytes)) {
                                fileSize = file_size_bytes < 1024 * 1024 ?
                                    Math.round(file_size_bytes / 1024) + ' KB' :
                                    (file_size_bytes / 1024 / 1024).toFixed(1) + ' MB';
                            }

                            const card = `
                <div class="file-card d-flex align-items-center gap-2 mb-2" style="background:#f5f7fd; padding:10px; border-radius:10px;">
                    <div class="file-icon bg-white p-2 rounded">
                        <i class="${iconClass}" style="font-size: 24px; color: #4c4a7a;"></i>
                    </div>
                    <div class="file-info flex-grow-1">
                        <div class="file-name fw-semibold">
                            <a href="/storage/${encodeURIComponent(file_path)}" target="_blank" style="text-decoration: none; color: inherit;">
                                ${original_file_name}
                            </a>
                        </div>
                        <div class="file-meta text-muted" style="font-size: 13px;">
                            ${fileExt.toUpperCase()} <span style="margin: 0 8px;">·</span> ${fileSize}
                        </div>
                    </div>
                </div>
            `;
                            container.innerHTML += card;
                        });
                    });


                // ปิด options box
                document.querySelectorAll('.options-box').forEach(box => box.style.display = 'none');
            });
        });

        // เมื่อกด remove
        document.querySelectorAll('.cancel-option').forEach(item => {
            item.addEventListener('click', () => {
                const row = item.closest('tr');
                const reportId = row.getAttribute('data-id');

                if (!reportId) return;

                if (confirm("Are you sure you want to delete this report?")) {
                    const form = document.getElementById('report-delete-form');
                    form.action = `/intern/reports/${reportId}`;
                    form.submit();
                }
            });
        });



        // ✅ ปิดเมนูเมื่อคลิกข้างนอก
        document.addEventListener('click', () => {
            document.querySelectorAll('.options-box').forEach(box => {
                box.style.display = 'none';
            });
        });

        // ✅ กันเมนูหายตอนคลิกข้างในเมนู
        document.querySelectorAll('.options-box').forEach(box => {
            box.addEventListener('click', (e) => {
                e.stopPropagation();
            });
        });
    });
</script>

<script>
    function submitPerPage(selectElement) {
        const perPage = selectElement.value;
        const tab = selectElement.dataset.tab;
        const url = new URL(window.location.href);

        // ✅ เปลี่ยนค่า per_page ของ tab ปัจจุบัน
        url.searchParams.set(`${tab}_per_page`, perPage);

        // ✅ รีเซ็ตหน้าทั้งหมดให้เป็นหน้า 1
        url.searchParams.set('morning_page', 1);
        url.searchParams.set('before_lunch_page', 1);
        url.searchParams.set('evening_page', 1);
        url.searchParams.set('office_page', 1);
        url.searchParams.set('wfh_page', 1);
        url.searchParams.set('all_page', 1);

        // ✅ ตั้งค่า active_tab
        let activeTab = tab;
        if (tab === 'wfh') activeTab = 'remote';
        else if (tab === 'office') activeTab = 'Office';
        else if (tab === 'all') activeTab = 'all';

        url.searchParams.set('active_tab', activeTab);

        // ✅ อย่าลบ query อื่น ๆ เช่น month
        window.location.href = url.toString();
    }
</script>

<script>
    function switchToCalculateTab() {
        // Bootstrap 5: switch tab
        const tabTrigger = document.querySelector('#Calculate-report-tab');
        const tab = new bootstrap.Tab(tabTrigger);
        tab.show();
    }
</script>

<!-- ✅ JavaScript สำหรับ Filter Dropdown -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const filterBtn = document.getElementById("filter-btn");
        const filterDropdown = document.getElementById("filter-dropdown");

        filterBtn?.addEventListener("click", (e) => {
            e.stopPropagation();
            const isVisible = filterDropdown.style.display === "block";
            filterDropdown.style.display = isVisible ? "none" : "block";
        });

        filterDropdown?.addEventListener("click", (e) => e.stopPropagation());
        document.addEventListener("click", () => {
            filterDropdown.style.display = "none";
        });

        document.querySelectorAll('input[name="sort"]').forEach(radio => {
            radio.addEventListener("change", function() {
                const type = this.dataset.sort;
                const direction = this.dataset.direction;

                const calendarForm = document.getElementById("calendarDropdown");

                let sortInput = calendarForm.querySelector('input[name="sort"]');
                if (!sortInput) {
                    sortInput = document.createElement('input');
                    sortInput.type = 'hidden';
                    sortInput.name = 'sort';
                    calendarForm.appendChild(sortInput);
                }
                sortInput.value = type;

                let directionInput = calendarForm.querySelector('input[name="direction"]');
                if (!directionInput) {
                    directionInput = document.createElement('input');
                    directionInput.type = 'hidden';
                    directionInput.name = 'direction';
                    calendarForm.appendChild(directionInput);
                }
                directionInput.value = direction;

                calendarForm.submit();
            });
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleBtn = document.getElementById('calendarToggleBtn');
        const dropdown = document.getElementById('calendarDropdown');

        if (toggleBtn && dropdown) {
            toggleBtn.addEventListener('click', function() {
                dropdown.classList.toggle('d-none');
            });

            // คลิกนอก dropdown → ซ่อน
            document.addEventListener('click', function(e) {
                if (!dropdown.contains(e.target) && !toggleBtn.contains(e.target)) {
                    dropdown.classList.add('d-none');
                }
            });
        }
    });
</script>