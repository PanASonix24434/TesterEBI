<!DOCTYPE html>
<html>
<head>
    <style>
        @page {

        
        }
        body { 
            font-family: Arial; 
            font-size: 18px;
            margin-bottom: 20mm;
        }

        .content{
            font-size:18px;
            margin-left: 50px;
            margin-right:50px;
            margin-top:10px;
            width: 100%;
            text-align: justify;
            page-break-inside: avoid;
        }

        .rujukan{
            width: 300px; 
            font-size:18px;
            margin-right: auto;
        }

        hr{
            margin-bottom: 0px;
            margin-top : 0px;
        }

        .footer {
            position: fixed;
            bottom: 5mm;
            left: 0;
            right: 0;
            height: 10mm;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ccc;
        }

        .va-top{
            vertical-align: top;
        }

        .border-table{
            width:100%;
            border: 1px solid black; 
            border-collapse: collapse; 
            text-align: center;
            font-weight: bold;

        }

        .border-table td,
        .border-table th{
            border: 1px solid black; 

        }

        .ta-justify{
            text-align: justify;
        }

        .pl-20{
            padding-left: 20px;
        }

        .header{
            margin:0px !important;
            width: 100%;
        }
    </style>
</head>
<body>

    <div style="text-align: center;">
        <img height="70px" src="{{ public_path('images/jata - Copy.png') }}" style="margin-right: 30px;">
        <img height="70px" src="{{ public_path('images/dof-logo.png') }}" alt="" style="margin-left: 30px;">
    </div>

    <h3 style="text-align: center; margin-bottom:0;">LESEN MENGAMBIL {{$tajuk}}</h3>
    <p style="text-align: center; margin-top:0;">
        Dikeluarkan Di Bawah akta Perikanan 1985<br>
        Peraturan-Peraturan Perikanan (Pemuliharaan Dan Kultur Kerang 2002)<br>
        Peraturan 8(1)
    </p>



    <div class="content">
        <table style="width:100%; border-spacing: 10px 10px; border-collapse: separate;">
            <tr>
                <td style="width:30%">Nama Pemegang Lesen</td>
                <td style="text-align: left;">
                    <span style="display: inline-block; border-bottom: 1px solid #000; width:80%">{{ strtoupper($data->user->name) }}</span>
                </td>
            </tr>
            <tr>
                <td style="width:30%">No Kad Pengenalan</td>
                <td style="text-align: left;">
                    <span style="display: inline-block; border-bottom: 1px solid #000; width:80%">{{ strtoupper($data->user->username) }}</span>
                </td>
            </tr>   
            <tr>
                <td style="width:30%">Alamat</td>
                <td style="text-align: left;">
                    <div style="border-bottom: 1px solid #000; margin-top: 4px; min-height: 22px; width:80%;">
                        {{ strtoupper($data->user->address1 ?? '') }}
                    </div>
                    <div style="border-bottom: 1px solid #000; margin-top: 4px; min-height: 22px; width:80%;">
                        {{ strtoupper($data->user->address2 ?? '') }}
                    </div>
                    <div style="border-bottom: 1px solid #000; margin-top: 4px; min-height: 22px; width:80%;">
                        {{ strtoupper($data->user->address3 ?? '') }}
                    </div>
                </td>
            </tr>   
            <tr>
                <td style="width:30%">No Tetap Vesel</td>
                <td style="text-align: left;">
                    <span style="display: inline-block; border-bottom: 1px solid #000; width:80%">{{ strtoupper($data->vessel->vessel_no) }}</span>
                </td>
            </tr>   
            <tr>
                <td style="width:30%">Tempoh Sah Lesen</td>
                <td style="text-align: left;">
                    <span >Dari <u>{{$startdate ?? "___________"}}</u> Hingga <u>{{$enddate ?? "___________"}}</u></span>
                </td>
            </tr>   
            <tr>
                <td style="width:30%">Jenis Kerang Yang Diambil</td>
                <td style="text-align: left;">
                    <span style="display: inline-block; border-bottom: 1px solid #000; width:80%; min-height: 22px;">{{ strtoupper(str_replace('_', ' ', $data->shell_type)) }}</span>
                </td>
            </tr>   
            <tr>
                <td style="width:30%">Jenis Kawasan</td>
                <td style="text-align: left;">
                    <span style="display: inline-block; border-bottom: 1px solid #000; width:80%; min-height: 22px;">{{ strtoupper($data->hub?->name) }}</span>
                </td>
            </tr>   
            <tr>
                <td style="width:40%">Jenis Peralatan Mengambil Kerang</td>
                <td style="text-align: left;">
                    <span style="display: inline-block; border-bottom: 1px solid #000; width:80%; min-height: 22px;">{{ strtoupper($item) }}</span>
                </td>
            </tr>   
            <tr>
                <td style="width:30%; vertical-align: top;">Tapak Mengambil Kerang</td>
                <td style="text-align: left;">
                    <table style="width:100%;">
                        @php
    $locationsArray = json_decode($location, true) ?: [];
@endphp

@foreach ($locationsArray as $l)
    <tr>
        <td>Garis lintang   <u>{{ $l['latitude'] }}</u> U</td>
        <td>Garis Bujur     <u>{{ $l['longitude'] }}</u> T</td>
    </tr>
@endforeach
                    </table>
                </td>
            </tr>   
            <tr>
                <td style="width:30%">Kawasan Pendaratan Kerang</td>
                <td style="text-align: left;">
                    <span style="display: inline-block; border-bottom: 1px solid #000; width:80%;min-height:22px">{{ strtoupper($data->lokasi?->name ?? $data->kawasan_pendaratan)  }}</span>
                </td>
            </tr>   
            <tr>
                <td style="width:30%">Jumlah Fi (RM)</td>
                <td style="text-align: left;">
                    <span style="display: inline-block; border-bottom: 1px solid #000; width:80%; min-height:22px;">{{$jumlah}}</span>
                </td>
            </tr>   
            <tr>
                <td style="width:30%; padding-top: 50px;">Tarikh : <u>{{date('d/m/Y')}}</u></td>
                <td style="text-align: left; padding-top: 90px;">
                    <div style="text-align: center;">
                        ...............................................
                        <br>
                        Ketua Pengarah Perikanan
                        <br>
                        Malaysia
                    </div>
                </td>
            </tr>   
        </table>
    </div>

    
</body>
</html>
