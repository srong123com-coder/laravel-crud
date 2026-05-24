<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Book</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Add New Book</h4>
                    </div>

                    <div class="card-body">

                        <form action="{{ route('book.store') }}" method="POST">
                            @csrf

                            <!-- Book Title -->
                            <div class="mb-3">
                                <label class="form-label">Book Title</label>
                                <input
                                    type="text"
                                    name="title"
                                    class="form-control"
                                    placeholder="Enter book title">
                            </div>

                            <!-- Author -->
                            <div class="mb-3">
                                <label class="form-label">Author</label>
                                <input
                                    type="text"
                                    name="author"
                                    class="form-control"
                                    placeholder="Enter author name">
                            </div>

                            <!-- Price -->
                            <div class="mb-3">
                                <label class="form-label">Price</label>
                                <input
                                    type="number"
                                    name="price"
                                    class="form-control"
                                    placeholder="Enter price">
                            </div>

                            <!-- Description -->
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea
                                    name="description"
                                    class="form-control"
                                    rows="4"
                                    placeholder="Enter book description"></textarea>
                            </div>

                            <!-- Buttons -->
                            <button type="submit" class="btn btn-success">
                                Save Book
                            </button>

                            <a href="{{ route('book.index') }}" class="btn btn-secondary">
                                Back
                            </a>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

</body>

</html>