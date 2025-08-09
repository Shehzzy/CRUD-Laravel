<div>
    <!-- I begin to speak only when I am certain what I will say is not better left unsaid. - Cato the Younger -->
    <h1>Create Products</h1>

    @if($errors->any())
    <ul>
        @foreach($errors->all() as $error)
        <li>{{$error}}</li>
        @endforeach
    </ul>


    @endif
    <form action="{{ route('Products.store') }}" method="post">
        @csrf
        @method('post')
        <label for="">Name</label>
        <br>
        <input type="text" name="name" placeholder="Enter your name">
        <br>
        <label for="">Description</label>
        <br>
        <input type="text" name="description" placeholder="Enter description">
        <br>
        <label for="">Quantity</label>
        <br>
        <input type="number" name="qty">
        <br>
        <label for="">Price</label>
        <br>
        <input type="number" name="price">

        <button type="submit">Save</button>


    </form>
</div>