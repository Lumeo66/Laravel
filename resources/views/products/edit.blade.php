<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <form action="{{ route('products.update',$product->id) }}" method="POST" enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <input type="text" name="name" value="{{ $product->name }}" class="form-control mb-3">

        <input type="number" name="price" value="{{ $product->price }}" class="form-control mb-3">

        <input type="file" name="image" class="form-control mb-3">

        <button class="btn btn-primary">
            Update
        </button>

    </form>

</div>

</body>
</html>
