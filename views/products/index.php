<h1>Create Products</h1>

<div>
    <a href="products/create" class="btn btn-primary">Create</a>
</div>


<form class="bb">
    <div class="input-group mb-3">
        <input type="text" class="form-control" placeholder="Search" name="search" value="<?= $Search ?>">
        <button class="btn btn-outline-simagesecondary" type="submit">Search</button>
    </div>
</form>

<table class="table">
    <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">Image</th>
            <th scope="col">Title</th>
            <th scope="col">Price</th>
            <th scope="col">description</th>
            <th scope="col">Create Date</th>
            <th scope="col">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($products as $i => $product): ?>
            <tr>
                <th scope="row"><?= $i + 1 ?></th>
                <td><img src="<?= $product['image'] ?>" alt=""></td>
                <td><?= $product['title'] ?></td>
                <td><?= $product['price'] ?></td>
                <td><?= $product['description'] ?></td>
                <td><?= $product['create_date'] ?></td>
                <td class="hh">
                    <a href="/products/update?id=<?= $product['id'] ?>" class="btn btn-success">Update</a>
                    <form action="/products/delete" method="post" class="bb">
                        <input type="hidden" name="id" value="<?= $product['id'] ?>">
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>