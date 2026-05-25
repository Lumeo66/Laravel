<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <a href="{{ route('products.create') }}" class="btn btn-primary mb-3">
        Add Product
    </a>

    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Price</th>
            <th>Action</th>
        </tr>

        @foreach($products as $product)
        <tr>
            <td>{{ $product->id }}</td>

            <td>
                @if($product->image)
                    <img src="/images/{{ $product->image }}" width="80">
                @endif
            </td>

            <td>{{ $product->name }}</td>
            <td>${{ $product->price }}</td>

            <td>
                <a href="{{ route('products.edit',$product->id) }}" class="btn btn-warning">
                    Edit
                </a>

                <form action="{{ route('products.destroy',$product->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @endforeach

    </table>

</div>

</body>
</html>
