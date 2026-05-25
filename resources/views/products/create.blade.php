<!DOCTYPE html>
<html>
<head>
    <title>Create Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">

        @csrf

        <input type="text" name="name" class="form-control mb-3" placeholder="Product Name">

        <input type="number" name="price" class="form-control mb-3" placeholder="Price">

        <input type="file" name="image" class="form-control mb-3">

        <button class="btn btn-success">
            Save
        </button>

    </form>

</div>

</body>
</html>
