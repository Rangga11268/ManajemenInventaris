<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Barcode - {{ $product->nama_product }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f3f4f6;
        }

        .print-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 20px;
        }

        .header h1 {
            margin: 0 0 10px 0;
            color: #111827;
            font-size: 24px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }

        .barcode-card {
            border: 1px dashed #d1d5db;
            padding: 15px;
            text-align: center;
            border-radius: 6px;
        }

        .product-name {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #374151;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .barcode-wrapper {
            margin: 10px 0;
            display: flex;
            justify-content: center;
        }

        .sku-text {
            font-size: 12px;
            color: #6b7280;
            margin-top: 5px;
        }

        .price {
            font-size: 14px;
            font-weight: bold;
            color: #111827;
            margin-top: 5px;
        }

        .print-btn {
            display: block;
            width: 200px;
            margin: 0 auto 20px auto;
            padding: 10px 20px;
            background-color: #4f46e5;
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            border: none;
        }

        .print-btn:hover {
            background-color: #4338ca;
        }

        @media print {
            body {
                background-color: white;
                padding: 0;
            }

            .print-container {
                box-shadow: none;
                padding: 0;
                max-width: 100%;
            }

            .print-btn,
            .header {
                display: none;
            }

            .barcode-card {
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body>
    <div class="print-container">
        <button onclick="window.print()" class="print-btn">Cetak Sekarang</button>

        <div class="header">
            <h1>Label Barcode Produk</h1>
            <p>Produk: {{ $product->nama_product }} | SKU: {{ $product->sku }}</p>
        </div>

        <div class="grid">
            @for ($i = 0; $i < 12; $i++)
                <div class="barcode-card">
                    <div class="product-name">{{ $product->nama_product }}</div>
                    <div class="barcode-wrapper">
                        {!! DNS1D::getBarcodeHTML($product->sku, 'C128', 1.5, 40) !!}
                    </div>
                    <div class="sku-text">{{ $product->sku }}</div>
                    <div class="price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                </div>
            @endfor
        </div>

        <div class="header" style="margin-top: 40px;">
            <h1>Label QR Code Produk</h1>
        </div>

        <div class="grid">
            @for ($i = 0; $i < 12; $i++)
                <div class="barcode-card">
                    <div class="product-name">{{ $product->nama_product }}</div>
                    <div class="barcode-wrapper">
                        {!! DNS2D::getBarcodeHTML($product->sku, 'QRCODE', 3, 3) !!}
                    </div>
                    <div class="sku-text">{{ $product->sku }}</div>
                    <div class="price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                </div>
            @endfor
        </div>
    </div>
</body>

</html>
