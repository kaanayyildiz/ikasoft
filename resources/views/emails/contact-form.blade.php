<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yeni Teklif Talebi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .content {
            background: #f9fafb;
            padding: 30px;
            border: 1px solid #e5e7eb;
            border-top: none;
        }
        .info-row {
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e5e7eb;
        }
        .info-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        .label {
            font-weight: bold;
            color: #4b5563;
            margin-bottom: 5px;
            display: block;
        }
        .value {
            color: #111827;
            font-size: 16px;
        }
        .message-box {
            background: white;
            padding: 20px;
            border-radius: 6px;
            border-left: 4px solid #2563eb;
            margin-top: 10px;
        }
        .footer {
            text-align: center;
            padding: 20px;
            color: #6b7280;
            font-size: 12px;
            border-top: 1px solid #e5e7eb;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1 style="margin: 0; font-size: 24px;">Yeni Teklif Talebi</h1>
        <p style="margin: 10px 0 0 0; opacity: 0.9;">ikasoft.com.tr</p>
    </div>
    
    <div class="content">
        <div class="info-row">
            <span class="label">Ad Soyad:</span>
            <span class="value">{{ $data['name'] }}</span>
        </div>
        
        <div class="info-row">
            <span class="label">E-posta Adresi:</span>
            <span class="value">{{ $data['email'] }}</span>
        </div>
        
        @if(!empty($data['company']))
        <div class="info-row">
            <span class="label">Firma Adı:</span>
            <span class="value">{{ $data['company'] }}</span>
        </div>
        @endif
        
        @if(!empty($data['budget']))
        <div class="info-row">
            <span class="label">Proje Bütçesi:</span>
            <span class="value">
                @if($data['budget'] == '50k-100k')
                    50.000₺ - 100.000₺
                @elseif($data['budget'] == '100k-250k')
                    100.000₺ - 250.000₺
                @elseif($data['budget'] == '250k+')
                    250.000₺ +
                @else
                    {{ $data['budget'] }}
                @endif
            </span>
        </div>
        @endif
        
        <div class="info-row">
            <span class="label">Proje Detayları:</span>
            <div class="message-box">
                <p style="margin: 0; white-space: pre-wrap;">{{ $data['message'] }}</p>
            </div>
        </div>
    </div>
    
    <div class="footer">
        <p>Bu e-posta ikasoft.com.tr web sitesindeki iletişim formu aracılığıyla gönderilmiştir.</p>
        <p style="margin-top: 10px;">Gönderim Zamanı: {{ now()->format('d.m.Y H:i') }}</p>
    </div>
</body>
</html>
