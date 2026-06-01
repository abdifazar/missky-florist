<!DOCTYPE html>
<html>
<head>
    <title>Pembayaran</title>

    <script 
        src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('midtrans.clientKey') }}">
    </script>

</head>
<body>

<script type="text/javascript">

    window.snap.pay('{{ $snapToken }}', {

        onSuccess: function(result){

            alert("Pembayaran berhasil!");

            window.location.href = "{{ route('pelanggan.orders') }}";
        },

        onPending: function(result){

            alert("Menunggu pembayaran");

            window.location.href = "{{ route('pelanggan.orders') }}";
        },

        onError: function(result){

            alert("Pembayaran gagal");
        }

    });

</script>

</body>
</html>