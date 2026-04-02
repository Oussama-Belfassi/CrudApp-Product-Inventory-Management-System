<h1>update</h1>

<form action="" method="post" enctype="multipart/form-data">
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= $error ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <?php if ($products['image']): ?>
        <img src="/<?= $products['image'] ?>" alt="">
    <?php endif; ?>
    <div class="mb-3">
        <label>Image</label>
        <input type="file" class="form-control" placeholder="Image" name="image">
    </div>
    <div class="mb-3">
        <label>Title</label>
        <input type="text" class="form-control" placeholder="Title" name="title" value="<?= $products['title'] ?>">
    </div>
    <div class="mb-3">
        <label>description</label>
        <textarea class="form-control" rows="3" placeholder="Description" name="description"><?= $products['description'] ?></textarea>
    </div>
    <div class="mb-3">
        <label>Price</label>
        <input type="number" step=".01" class="form-control" placeholder="Price" name="price" value="<?= $products['price'] ?>">
    </div>
    <button class="btn btn-success">Update</button>
    <a href="/" class="btn btn-primary">Go back home</a>
</form>