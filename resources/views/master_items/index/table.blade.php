

<table id="table" class="table table-striped" style="width:100%">
    <a href="/master-items/export_excel" class="btn btn-success my-3" target="_blank">EXPORT EXCEL</a>
    <thead>
        <tr>
            <th>Kode</th>
            <th>Nama</th>
            <th>Jenis</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
            <th>Supplier</th>
            <th>View</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($dbmasterItems as $item)
            <tr>
                <td>{{$item->kode}}</td>
                <td>{{$item->nama}}</td>
                <td>{{$item->jenis}}</td>
                <td>{{$item->harga_beli}}</td>
                <td>{{$item->harga_beli*0.05+$item->harga_beli}}</td>
                <td>{{$item->supplier}}</td>
                <img src="{{asset('/storage/profilephotos/image_name.png')}}"  alt="">
            </tr>
        @endforeach
    </tbody>
</table>