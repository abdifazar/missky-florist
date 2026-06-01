<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">

    <title>Laporan Missky Florist</title>

    <style>

        body{
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color:#333;
        }

        h1{
            text-align:center;
            margin-bottom:5px;
            color:#ec4899;
        }

        .subtitle{
            text-align:center;
            margin-bottom:25px;
            color:#777;
            font-size:12px;
        }

        table{
            width:100%;
            border-collapse: collapse;
        }

        th{
            background:#ec4899;
            color:white;
            padding:10px;
            font-size:12px;
        }

        td{
            border:1px solid #ddd;
            padding:8px;
            vertical-align: top;
        }

        tr:nth-child(even){
            background:#fafafa;
        }

        .text-center{
            text-align:center;
        }

        .text-right{
            text-align:right;
        }

        .badge{
            padding:4px 8px;
            border-radius:5px;
            font-size:11px;
            color:white;
        }

        .success{
            background:#22c55e;
        }

        .pending{
            background:#f59e0b;
        }

        .footer{
            margin-top:25px;
            text-align:right;
        }

        .total-box{
            display:inline-block;
            padding:12px 20px;
            background:#ec4899;
            color:white;
            border-radius:10px;
            font-size:16px;
            font-weight:bold;
        }

    </style>

</head>

<body>

    <h1>Laporan Penjualan Missky Florist</h1>

    <div class="subtitle">
        Data transaksi pelanggan yang sudah dibayar
    </div>

    <table>

        <thead>

            <tr>

                <th width="5%">No</th>
                <th width="15%">Customer</th>
                <th width="18%">Produk</th>
                <th width="15%">Kategori</th>
                <th width="8%">Qty</th>
                <th width="15%">Total</th>
                <th width="12%">Pembayaran</th>
                <th width="12%">Status</th>

            </tr>

        </thead>

        <tbody>

    @forelse($orders as $order)

    <tr>

        {{-- ID --}}
        <td>
            #{{ $order->id }}
        </td>


        {{-- CUSTOMER --}}
        <td>

            <strong>
                {{ $order->user->name ?? '-' }}
            </strong>

            <br>

            <small>
                {{ $order->phone }}
            </small>

        </td>


        {{-- PRODUK --}}
        <td>

            @foreach($order->items as $item)

                <div style="margin-bottom:10px;">

                    <strong>
                        {{ $item->product->name ?? '-' }}
                    </strong>

                    <br>

                    <small>
                        Qty : {{ $item->quantity }}
                    </small>

                </div>

            @endforeach

        </td>


        {{-- KATEGORI --}}
        <td>

            @foreach($order->items as $item)

                <div style="margin-bottom:10px;">

                    {{ $item->product->category->name ?? '-' }}

                </div>

            @endforeach

        </td>


        {{-- PEMBAYARAN --}}
        <td>

            <strong>
                {{ optional($order->payment)->payment_method ?? '-' }}
            </strong>

            <br>

            @if(optional($order->payment)->payment_status == 'paid')

                <span style="color:green;font-weight:bold;">
                    paid
                </span>

            @else

                <span style="color:orange;font-weight:bold;">
                    pending
                </span>

            @endif

        </td>


        {{-- STATUS --}}
        <td>

            @if($order->status == 'selesai')

                <span style="
                    background:#dcfce7;
                    color:#16a34a;
                    padding:4px 10px;
                    border-radius:20px;
                    font-size:11px;
                    font-weight:bold;
                ">
                    Selesai
                </span>

            @elseif($order->status == 'paid')

                <span style="
                    background:#dbeafe;
                    color:#2563eb;
                    padding:4px 10px;
                    border-radius:20px;
                    font-size:11px;
                    font-weight:bold;
                ">
                    Paid
                </span>

            @else

                <span style="
                    background:#fef3c7;
                    color:#d97706;
                    padding:4px 10px;
                    border-radius:20px;
                    font-size:11px;
                    font-weight:bold;
                ">
                    Pending
                </span>

            @endif

        </td>


        {{-- TOTAL --}}
        <td>

            <strong style="color:#ec4899;">

                Rp {{ number_format($order->total_price,0,',','.') }}

            </strong>

        </td>


        {{-- TANGGAL --}}
        <td>

            {{ $order->created_at->format('d M Y') }}

        </td>

    </tr>

    @empty

    <tr>

        <td colspan="8" align="center">

            Tidak ada data laporan

        </td>

    </tr>

    @endforelse

</tbody>

    </table>


    <div class="footer">

        <div class="total-box">

            Total Pendapatan :
            Rp {{ number_format($total,0,',','.') }}

        </div>

    </div>

</body>
</html>