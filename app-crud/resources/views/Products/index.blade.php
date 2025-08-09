<div>
    <h1>Products</h1>


    <div>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>qty</th>
                <th>price</th>
                <th>created at</th>
                <th>updated at</th>
                <th>Actions</th>
                
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{$product->id}}</td>
                <td>{{$product->name}}</td>
                <td>{{$product->description}}</td>
                <td>{{$product->price}}</td>
                <td>{{$product->qty}}</td>
                <td>{{$product->created_at}}</td>
                <td>{{$product->updated_at}}</td>
                <td><a href="{{route('Products.edit', ['product' => $product])}}"></a></td>



            </tr>
            @endforeach
        </tbody>
    </table>

    </div>

    
</div>
