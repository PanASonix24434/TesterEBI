<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Surat Tawaran Temuduga</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            line-height: 1.6;
        }
        .section-title {
            font-weight: bold;
            font-size: 0.9rem;
            color: #1070d5;
            border-bottom: 2px solid #1070d5;
            padding-bottom: 5px;
            margin-bottom: 2%;
        }
        .ml-4 { margin-left: 1.5rem; }
        .ml-5 { margin-left: 3rem; }
        .mb-4 { margin-bottom: 1.5rem; }
        .mb-0 { margin-bottom: 0; }
        .fw-bold { font-weight: bold; }
        .d-flex { display: flex; }
        .align-items-center { align-items: center; }
        .mx-1 { margin-left: 0.25rem; margin-right: 0.25rem; }
        .flex-grow-1 { flex: 1; }
    </style>
</head>
<body>

<h6 class="section-title">Tawaran Sesi Temuduga</h6>

<p class="mb-4 ml-4">
  
</p>

<p class="mb-4 ml-4">
   
</p>

<div class="ml-5">
    <div class="d-flex align-items-center mb-2">
        <p class="fw-bold mb-0" style="width: 100px;">Tarikh</p>
        <span class="fw-bold mx-1">:</span>
        <p class="fw-bold mb-0 flex-grow-1">{{ $interview->interview_date->format('d-m-Y') }}</p>
    </div>
    <div class="d-flex align-items-center mb-2">
        <p class="fw-bold mb-0" style="width: 100px;">Masa</p>
        <span class="fw-bold mx-1">:</span>
        <p class="fw-bold mb-0 flex-grow-1">{{ $interview->interview_date->format('h:i A') }}</p>
    </div>
</div>

</body>
</html>
