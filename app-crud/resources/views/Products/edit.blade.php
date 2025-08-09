<div>
    <!-- I begin to speak only when I am certain what I will say is not better left unsaid. - Cato the Younger -->
    <h1>Edit Products</h1>

    @if($errors->any())
    <ul>
        @foreach($errors->all() as $error)
        <li>{{$error}}</li>
        @endforeach
    </ul>


    @endif
    <form action="{{ route('Products.update', ['product' => $product]) }}" method="post">
        @csrf
        @method('put')
        <label for="">Name</label>
        <br>
        <input type="text" name="name" placeholder="Enter your name" value="{{$product->name}}">
        <br>
        <label for="">Description</label>
        <br>
        <input type="text" name="description" placeholder="Enter description"  value="{{$product->description}}">
        <br>
        <label for="">Quantity</label>
        <br>
        <input type="number" name="qty"  value="{{$product->qty}}">
        <br>
        <label for="">Price</label>
        <br>
        <input type="number" name="price"  value="{{$product->price}}">

        <button type="submit">Edit</button>


    </form>
</div>